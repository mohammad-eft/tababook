<?php

namespace App\Http\Controllers;

use App\classes\homeSetting;
use App\Models\attribute;
use App\Models\category;
use App\Models\package_attribute;
use App\Models\product;
use App\Models\product_attributes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use DB;

class CategoryController extends Controller
{
    private function applyDefaultFeature($product): void
    {
        $tree = $this->buildProductFeatureTree((int) $product->id);

        if (empty($tree)) {
            // محصول ساده
            $product->has_stock = (int) $product->count > 0;
            return;
        }

        // محصول متغیر: اگر حتی یکی از گزینه‌ها موجود باشد، «موجود» حساب می‌شود
        $product->has_stock = collect($this->collectLeaves($tree))
            ->contains(fn($leaf) => ($leaf['count'] ?? 0) > 0);

        $leaf = $this->resolveDefaultLeaf($tree);

        // اگر گزینه پیش‌فرض ناموجود بود، ارزان‌ترین گزینه موجود را بردار
        if (!$leaf || $leaf['count'] <= 0) {
            $leaf = $this->cheapestAvailableLeaf($tree) ?? $leaf;
        }

        if (!$leaf) {
            return;
        }

        $product->primary_price = $leaf['original_price'];
        $product->secondary_price = $leaf['special_price'];
        $product->count = $leaf['count'];
    }

    private function resolveDefaultLeaf(array $features): ?array
    {
        foreach ($features as $feature) {
            $default = collect($feature['values'] ?? [])
                ->first(fn($value) => !empty($value['is_default']));

            if (!$default) {
                continue;
            }

            $children = $default['children'] ?? [];

            if (empty($children)) {
                return $default;
            }

            $leaf = $this->resolveDefaultLeaf($children);

            if ($leaf) {
                return $leaf;
            }
        }

        return null;
    }

    private function collectLeaves(array $features): array
    {
        $leaves = [];

        foreach ($features as $feature) {
            foreach (collect($feature['values'] ?? []) as $value) {
                $children = $value['children'] ?? [];

                if (empty($children)) {
                    $leaves[] = $value;
                } else {
                    $leaves = array_merge($leaves, $this->collectLeaves($children));
                }
            }
        }

        return $leaves;
    }

    private function cheapestAvailableLeaf(array $features): ?array
    {
        $leaves = collect($this->collectLeaves($features))
            ->filter(fn($leaf) => ($leaf['count'] ?? 0) > 0);

        return $leaves
            ->sortBy(fn($leaf) => $leaf['special_price'] ?: $leaf['original_price'])
            ->first();
    }

    private function buildProductFeatureTree(int $productId): array
    {
        $features = DB::table('product_features')
            ->where('product_id', $productId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $values = DB::table('product_feature_values')
            ->whereIn(
                'product_feature_id',
                $features->pluck('id')
            )
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return $this->buildFeatureNodes(
            $features,
            $values,
            null
        );
    }

    private function buildFeatureNodes(
        $features,
        $values,
        ?int $parentValueId
    ): array {
        return $features
            ->where('parent_value_id', $parentValueId)
            ->values()
            ->map(function ($feature) use ($features, $values) {
                $featureValues = $values
                    ->where('product_feature_id', $feature->id)
                    ->values()
                    ->map(function ($value) use ($features, $values) {
                        return [
                            'id' => (int) $value->id,
                            'name' => $value->name,
                            'original_price' => $value->original_price,
                            'special_price' => $value->special_price,
                            'count' => (int) ($value->count ?? 0),
                            'is_default' => (bool) ($value->is_default ?? false),
                            'children' => $this->buildFeatureNodes(
                                $features,
                                $values,
                                (int) $value->id
                            ),
                        ];
                    });

                return [
                    'attribute_id' => (int) $feature->attribute_id,
                    'name' => $feature->name,
                    'type' => $feature->type,
                    'values' => $featureValues,
                ];
            })
            ->all();
    }

    // لیست دسته‌ها را به ترتیب درختی برمی‌گرداند
    private function categoryTree($excludeId = null)
    {
        $categories = category::where('title', '!=', 'بدون دسته بندی')->get();
        $tree = [];

        // از دسته‌های اصلی (والد = 0) و سطح 0 شروع کن
        $this->addChildren($categories, 0, 0, $excludeId, $tree);

        return $tree;
    }

    // فرزندهای یک دسته را به لیست اضافه می‌کند
    // علامت & یعنی تغییرات روی همان $tree اصلی انجام می‌شود
    private function addChildren($categories, $parentId, $level, $excludeId, &$tree)
    {
        foreach ($categories as $category) {
            // اگر فرزند این والد نیست، برو سراغ بعدی
            // (int) مقدار خالی را به 0 تبدیل می‌کند
            if ((int) $category->parent_id != $parentId) {
                continue;
            }

            // دسته‌ی در حال ویرایش (و فرزندانش) نمایش داده نشود
            if ($category->id == $excludeId) {
                continue;
            }

            $category->level = $level;
            $tree[] = $category;

            // همین تابع دوباره فرزندهای این دسته را پیدا می‌کند
            $this->addChildren($categories, $category->id, $level + 1, $excludeId, $tree);
        }
    }

    public function create()
    {
        $setting = homeSetting::document();

        return view('admin.category.create', [
            'categories' => $this->categoryTree(),
            'setting' => $setting
        ]);
    }

    public function store(Request $request)
    {
        $this->normalizeParent($request);
        $this->normalizeAttributes($request);
        $data = $request->validate($this->rules(), $this->messages());
        // array_unshift($data['attributes'], ['id' => null, 'key' => 'رنگ']);

        $imgPath = null;
        if ($request->hasFile('image')) {
            $name = $request->file('image')->getClientOriginalName();
            $fullName = time() . '_' . $name;
            $imgPath = $request->file('image')->storeAs('categoryImgs', $fullName, 'public');
        }
        // اگر فرم این مقدار را فرستاده بود، ذخیره کن
        $category = category::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'parent_id' => $data['parent_id'] ?? 0,  // ۰ = بدون والد (مثل قبل)
            'image' => $imgPath,
            'show_in_home' => isset($data['show_in_home']) ? 1 : 0,
        ]);

        $this->syncAttributes($category, $data['attributes'] ?? []);
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'دسته «' . $category->title . '» با موفقیت ایجاد شد.',
                'category' => [
                    'id' => $category->id,
                    'name' => $category->title,
                    'parent_id' => $category->parent_id,
                    'attributes' => $category->attributes()->get(['id', 'key']),
                ],
            ]);
        }

        return redirect()
            ->back()
            ->with('message', 'دسته «' . $category->title . '» با موفقیت ایجاد شد.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:categories,id',
        ])['ids'];

        foreach ($ids as $id) {
            $this->deleteCategory($id);
        }

        return back()->with('message', 'دسته‌بندی‌های انتخاب‌شده حذف شدند.');
    }

    public function adminIndex()
    {
        $categories = category::where('title', '!=', 'بدون دسته بندی')
            ->with(['children' => function ($query) {
                $query->where('title', '!=', 'بدون دسته بندی');
            }])
            ->get();

        $categoriesByParent = $categories->groupBy(function ($category) {
            return $category->parent_id ?? 0;
        });

        $buildTree = function ($parentId, $level = 0) use (&$buildTree, $categoriesByParent) {
            $result = collect();

            $items = $categoriesByParent->get($parentId, collect());

            foreach ($items as $category) {
                $category->level = $level;

                $result->push($category);

                $children = $buildTree($category->id, $level + 1);

                $result = $result->merge($children);
            }

            return $result;
        };

        $cats = $buildTree(0);

        $setting = homeSetting::document();

        return view('admin.category.index', [
            'categories' => $cats,
            'setting' => $setting
        ]);
    }

    public function showChildren($param)
    {
        $text = '<ul class="mr-5">';
        foreach ($param as $child) {
            $text .= '<li class="list-decimal list-inside"><span class="text-sm text-slate-500">' . e($child['title']) . '</span></li>';
            if (count($child['children']) > 0) {
                $text .= $this->showChildren($child['children']);
            }
        }
        $text .= '</ul>';
        return $text;
    }

    public function adminShow(Request $request)
    {
        $category = category::with(['parent', 'children', 'attributes'])->findOrFail($request->id);
        return response()->json([
            'title' => $category->title,
            'show_in_home' => $category->show_in_home,
            'description' => $category->description,
            'image' => $category->image ? asset('storage/' . $category->image) : null,
            'parent' => $category->parent ? ['title' => $category->parent->title] : null,
            'subCats' => $category->children->map(
                fn($c) => '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs bg-amber-50 text-amber-700 border border-amber-100">'
                    . e($c->title) . '</span>'
            )->implode(''),
            'attributes' => $category->attributes->pluck('key'),  // ← key
        ]);
    }

    public function edit(Request $request)
    {
        $cat = category::findOrFail($request->id);

        return response()->json([
            'cat' => $cat,
            'attributes' => $cat
                ->attributes()
                // ->where('key', '!=', 'رنگ')
                ->get(['id', 'key']),
            // لیست درختی برای انتخاب والد
            'cats' => $this->categoryTree($cat->id),
        ]);
    }

    public function update(Request $request)
    {
        $this->normalizeParent($request);
        $this->normalizeAttributes($request);

        $data = $request->validate($this->rules(), $this->messages());

        $category = category::findOrFail($request->input('cat_id'));

        // والد نباید خود دسته یا یکی از زیرمجموعه‌هایش باشد
        $parentId = $data['parent_id'] ?? null;
        $checked = [];

        while ($parentId && !in_array($parentId, $checked)) {
            if ($parentId == $category->id) {
                return back()->with('message', 'دسته والد انتخاب‌شده معتبر نیست.');
            }
            $checked[] = $parentId;
            $parentId = category::where('id', $parentId)->value('parent_id');
        }

        // تصویر
        $img_path = $category->image;
        if ($request->filled('removedImg') && $category->image) {
            Storage::disk('public')->delete($category->image);
            $img_path = null;
        }
        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $img_path = $request->file('image')->store('categoryImgs', 'public');
        }

        $category->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'parent_id' => $data['parent_id'] ?? 0,
            'image' => $img_path,
            'show_in_home' => $data['show_in_home'] ?? 0
        ]);

        $attributes = $data['attributes'] ?? [];

        // $colorId = $category->attributes()->where('key', 'رنگ')->value('id');

        // اگه کاربر خودش «رنگ» فرستاده، تکراری نشه
        // $attributes = array_values(array_filter(
        //     $attributes,
        //     fn($a) => trim((string) ($a['key'] ?? '')) !== 'رنگ'
        // ));

        // array_unshift($attributes, ['id' => $colorId, 'key' => 'رنگ']);

        $this->syncAttributes($category, $attributes);

        // اگر درخواست AJAX بود، به‌جای redirect، JSON برگردان

        return redirect()->back()->with('message', 'دسته‌بندی به‌روزرسانی شد.');
    }

    public function delete($id)
    {
        $name = $this->deleteCategory($id);

        if ($name === null) {
            return to_route('category.adminIndex')->with('message', 'این دسته بندی قابل حذف نیست.');
        }

        return to_route('category.adminIndex')->with('message', 'دسته بندی ' . $name . ' حذف شد.');
    }

    // یک دسته و وابستگی‌هایش را حذف می‌کند و نام آن را برمی‌گرداند
    private function deleteCategory($id)
    {
        $category = category::find($id);

        // دسته پیش‌فرض نباید حذف شود
        if (!$category || $category->title === 'بدون دسته بندی') {
            return null;
        }

        DB::transaction(function () use ($category) {
            // ۱) زیردسته‌ها یک سطح بالا می‌روند
            category::where('parent_id', $category->id)
                ->update(['parent_id' => $category->parent_id ?? 0]);

            // ۲) محصولی که بدون دسته می‌ماند، به «بدون دسته بندی» می‌رود
            $defaultId = category::where('title', 'بدون دسته بندی')->value('id');
            $productIds = DB::table('category_products')
                ->where('category_id', $category->id)
                ->pluck('product_id');

            DB::table('category_products')->where('category_id', $category->id)->delete();

            foreach ($productIds as $productId) {
                $hasCategory = DB::table('category_products')->where('product_id', $productId)->exists();

                if (!$hasCategory && $defaultId) {
                    DB::table('category_products')->insert([
                        'product_id' => $productId,
                        'category_id' => $defaultId,
                    ]);
                }
            }

            // ۳) حذف ویژگی‌های دسته (مقدارهای ثبت‌شده در محصولات می‌مانند)
            $attributeIds = $category->attributes()->pluck('id');
            package_attribute::whereIn('attribute_id', $attributeIds)->delete();
            attribute::whereIn('id', $attributeIds)->delete();

            // ۴) حذف ارتباط با کدهای تخفیف و خود دسته
            $category->discunt_code()->detach();
            $category->delete();
        });

        // تصویر بعد از حذف موفق پاک می‌شود
        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        return $category->title;
    }

    public function relatedProducts(category $category)
    {
        $categories = category::with('products')->has('products')->get();

        // with('media') برای جلوگیری از کوئری جداگانه به‌ازای هر محصول
        $products = $category->products()->with('media')->get();

        foreach ($products as $product) {
            $product['image'] = 'default.png';

            foreach ($product->media as $media) {
                if ($media['is_main']) {
                    $product['image'] = $media['media_path'];
                    break;
                }
            }

            // محصول متغیر: قیمت و موجودی از ویژگی پیش‌فرض
            $this->applyDefaultFeature($product);

            if ($product->secondary_price && $product->primary_price > 0) {
                $product->percent = intval(
                    ($product->primary_price - $product->secondary_price) / $product->primary_price * 100
                );
            }
        }

        $setting = homeSetting::document();

        return view('user.product.index', [
            'currentCat' => $category,
            'categories' => $categories,
            'products' => $products,
            'setting' => $setting
        ]);
    }

    public function index()
    {
        $products = product::all();

        $user = Auth::user();
        $cats = category::whereNot('title', 'بدون دسته بندی')->get();
        foreach ($cats as $cat) {
            if (!$cat->image) {
                $cat['image'] = 'default.png';
            } else {
                $cat['image'] = $cat->image;
            }
        }
        $setting = homeSetting::document();
        return view('user.category.index', [
            'products' => $products,
            'setting' => $setting,
            'categories' => $cats,
            'user' => $user
        ]);
    }

    private function normalizeParent(Request $request): void
    {
        if ($request->parent_id == 0) {
            $request->merge(['parent_id' => null]);
        }
    }

    private function normalizeAttributes(Request $request): void
    {
        $raw = $request->input('attributes', []);
        if (!is_array($raw)) {
            $raw = [];
        }

        $clean = [];
        foreach ($raw as $item) {
            if (is_string($item)) {
                $item = ['id' => null, 'key' => $item];
            }
            if (!is_array($item)) {
                continue;
            }

            $key = trim((string) ($item['key'] ?? ''));
            if ($key === '') {
                continue;
            }

            $id = $item['id'] ?? null;
            $clean[] = [
                'id' => ($id === '' || $id === null) ? null : $id,
                'key' => $key,
            ];
        }

        $request->merge(['attributes' => $clean]);
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'show_in_home' => ['nullable', 'integer'],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'image' => ['nullable', 'image', 'max:2048'],
            'attributes' => ['nullable', 'array'],
            'attributes.*.id' => ['nullable', 'integer'],
            'attributes.*.key' => ['nullable', 'string', 'max:255'],
            // 'attributes.*.type' => ['nullable', 'in:text,color'],
        ];
    }

    private function messages(): array
    {
        return [
            'title.required' => 'پر کردن این فیلد الزامی است.',
            'title.max' => 'عنوان نباید بیشتر از ۲۵۵ کاراکتر باشد.',
            'image.image' => 'فایل انتخاب‌شده باید تصویر باشد.',
            'image.max' => 'حجم فایل نباید بیشتر از ۲ مگابایت باشد.',
            'parent_id.exists' => 'دسته والد انتخاب‌شده معتبر نیست.',
            // 'attributes.*.type.in' => 'نوع ویژگی فقط می‌تواند متن یا رنگ باشد.',
        ];
    }

    /**
     * ویژگی‌های دسته رو با id سینک می‌کنه:
     *  - ردیف با id موجود  → آپدیت (id ثابت می‌مونه و مقدارهای ثبت‌شده توی محصول‌ها سالم می‌مونن)
     *  - ردیف بدون id      → ساخت
     *  - ردیف حذف‌شده      → حذف همراه با مقدارهای وابسته (چون cascade نداریم)
     */
    private function syncAttributes(category $category, array $items): void
    {
        DB::transaction(function () use ($category, $items) {
            // فقط محصولات همین دسته
            $productIds = DB::table('category_products')
                ->where('category_id', $category->id)
                ->pluck('product_id');

            // اسم‌های قبلی: [id => key]
            $oldKeys = $category->attributes()->pluck('key', 'id');

            $keepIds = [];  // ویژگی‌هایی که می‌مانند
            $usedKeys = [];  // برای جلوگیری از نام تکراری

            foreach ($items as $item) {
                $key = trim((string) ($item['key'] ?? ''));

                if ($key === '' || in_array($key, $usedKeys)) {
                    continue;
                }
                $usedKeys[] = $key;

                // اگر id داشت ویرایش کن، وگرنه بساز
                $attr = $category->attributes()->updateOrCreate(
                    ['id' => $item['id'] ?? null],
                    ['key' => $key]
                );
                $keepIds[] = $attr->id;

                // اگر اسم عوض شده، در محصولات هم عوض کن
                if (isset($oldKeys[$attr->id]) && $oldKeys[$attr->id] !== $key) {
                    product_attributes::whereIn('product_id', $productIds)
                        ->where('attribute_name', $oldKeys[$attr->id])
                        ->update(['attribute_name' => $key]);
                }
            }

            // ویژگی‌هایی که کاربر حذف کرده
            $removed = $category->attributes()->whereNotIn('id', $keepIds)->get();

            foreach ($removed as $attr) {
                // اگر همین اسم دوباره اضافه شده، مقدار محصولات بماند
                if (!in_array($attr->key, $usedKeys)) {
                    product_attributes::whereIn('product_id', $productIds)
                        ->where('attribute_name', $attr->key)
                        ->delete();
                }

                package_attribute::where('attribute_id', $attr->id)->delete();
                $attr->delete();
            }
        });
    }
}
