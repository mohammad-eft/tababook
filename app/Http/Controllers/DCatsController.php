<?php

namespace App\Http\Controllers;

use App\classes\homeSetting;
use App\Models\d_attribute;
use App\Models\d_cats;
use App\Models\product;
use App\Models\product_attributes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class DCatsController extends Controller
{
    // لیست دسته‌ها را به ترتیب درختی برمی‌گرداند
    private function categoryTree($excludeId = null)
    {
        $categories = d_cats::where('title', '!=', 'بدون دسته بندی')->get();
        $tree = [];

        $this->addChildren($categories, 0, 0, $excludeId, $tree);

        return $tree;
    }

    // فرزندهای یک دسته را به لیست اضافه می‌کند
    private function addChildren($categories, $parentId, $level, $excludeId, &$tree)
    {
        foreach ($categories as $category) {
            if ((int) $category->parent_id != $parentId) {
                continue;
            }

            if ($category->id == $excludeId) {
                continue;
            }

            $category->level = $level;
            $tree[] = $category;

            $this->addChildren(
                $categories,
                $category->id,
                $level + 1,
                $excludeId,
                $tree
            );
        }
    }

    public function create()
    {
        $setting = homeSetting::document();

        return view('admin.dCat.create', [
            'categories' => $this->categoryTree(),
            'setting' => $setting
        ]);
    }

    public function store(Request $request)
    {
        $this->normalizeParent($request);
        $this->normalizeAttributes($request);

        $data = $request->validate($this->rules(), $this->messages());

        $imgPath = null;

        if ($request->hasFile('image')) {
            $name = $request->file('image')->getClientOriginalName();
            $fullName = time() . '_' . $name;

            $imgPath = $request->file('image')->storeAs(
                'categoryImgs',
                $fullName,
                'public'
            );
        }

        $category = d_cats::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'parent_id' => $data['parent_id'] ?? 0,
            'image' => $imgPath,
        ]);

        $this->syncAttributes($category, $data['attributes'] ?? []);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'دسته «' . $category->title . '» با موفقیت ایجاد شد.',
                'category' => [
                    'id' => $category->id,
                    'name' => $category->title,
                    'parent_id' => $category->parent_id,
                    'attributes' => $category->d_attribute()->get(['id', 'key']),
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
            'ids.*' => 'exists:d_cats,id',
        ])['ids'];

        foreach ($ids as $id) {
            $this->deleteCategory($id);
        }

        return back()->with('message', 'دسته‌بندی‌های انتخاب‌شده حذف شدند.');
    }

    public function adminIndex()
    {
        $categories = d_cats::where('title', '!=', 'بدون دسته بندی')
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

        return view('admin.dCat.index', [
            'categories' => $cats,
            'setting' => $setting
        ]);
    }

    public function showChildren($param)
    {
        $text = '<ul class="mr-5">';

        foreach ($param as $child) {
            $text .= '<li class="list-decimal list-inside"><span class="text-sm text-slate-500">'
                . e($child['title'])
                . '</span></li>';

            if (count($child['children']) > 0) {
                $text .= $this->showChildren($child['children']);
            }
        }

        $text .= '</ul>';

        return $text;
    }

    public function adminShow($id)
    {
        $category = d_cats::with([
            'parent',
            'children',
            'd_attribute'
        ])->findOrFail($id);

        return response()->json([
            'title' => $category->title,
            'description' => $category->description,

            'image' => $category->image
                ? asset('storage/' . $category->image)
                : null,

            'parent' => $category->parent
                ? ['title' => $category->parent->title]
                : null,

            'subCats' => $category->children->map(
                fn($c) => '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs bg-amber-50 text-amber-700 border border-amber-100">'
                    . e($c->title)
                    . '</span>'
            )->implode(''),

            'attributes' => $category->d_attribute->pluck('key'),
        ]);
    }

    public function edit($id)
    {
        $cat = d_cats::findOrFail($id);

        return response()->json([
            'cat' => $cat,

            'attributes' => $cat->d_attribute()
                ->get(['id', 'key']),

            'cats' => $this->categoryTree($cat->id),
        ]);
    }

    public function update(Request $request, $id)
    {
        $this->normalizeParent($request);
        $this->normalizeAttributes($request);

        $data = $request->validate($this->rules(), $this->messages());

        $category = d_cats::findOrFail($id);

        // والد نباید خود دسته یا یکی از زیرمجموعه‌هایش باشد
        $parentId = $data['parent_id'] ?? null;
        $checked = [];

        while ($parentId && !in_array($parentId, $checked)) {
            if ($parentId == $category->id) {
                return back()->with(
                    'message',
                    'دسته والد انتخاب‌شده معتبر نیست.'
                );
            }

            $checked[] = $parentId;

            $parentId = d_cats::where('id', $parentId)
                ->value('parent_id');
        }

        // مدیریت تصویر
        $img_path = $category->image;

        if ($request->filled('removedImg') && $category->image) {
            Storage::disk('public')->delete($category->image);
            $img_path = null;
        }

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }

            $img_path = $request->file('image')->store(
                'categoryImgs',
                'public'
            );
        }

        $category->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'parent_id' => $data['parent_id'] ?? 0,
            'image' => $img_path,
        ]);

        $attributes = $data['attributes'] ?? [];

        $this->syncAttributes($category, $attributes);

        return redirect()
            ->back()
            ->with('message', 'دسته‌بندی به‌روزرسانی شد.');
    }

    public function delete($id)
    {
        $name = $this->deleteCategory($id);

        if ($name === null) {
            return to_route('dCat.index')
                ->with('message', 'این دسته بندی قابل حذف نیست.');
        }

        return to_route('dCat.index')
            ->with('message', 'دسته بندی ' . $name . ' حذف شد.');
    }

    // یک دسته و وابستگی‌هایش را حذف می‌کند
    private function deleteCategory($id)
    {
        $category = d_cats::find($id);

        if (!$category || $category->title === 'بدون دسته بندی') {
            return null;
        }

        DB::transaction(function () use ($category) {

            // زیردسته‌ها یک سطح بالا می‌روند
            d_cats::where('parent_id', $category->id)
                ->update([
                    'parent_id' => $category->parent_id ?? 0
                ]);

            // محصولات بدون دسته به دسته پیش‌فرض منتقل می‌شوند
            $defaultId = d_cats::where(
                'title',
                'بدون دسته بندی'
            )->value('id');

            $productIds = DB::table('category_products')
                ->where('category_id', $category->id)
                ->pluck('product_id');

            DB::table('category_products')
                ->where('category_id', $category->id)
                ->delete();

            foreach ($productIds as $productId) {
                $hasCategory = DB::table('category_products')
                    ->where('product_id', $productId)
                    ->exists();

                if (!$hasCategory && $defaultId) {
                    DB::table('category_products')->insert([
                        'product_id' => $productId,
                        'category_id' => $defaultId,
                    ]);
                }
            }

            // حذف ویژگی‌های مربوط به همین دسته
            $category->d_attribute()->delete();

            $category->delete();
        });

        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        return $category->title;
    }

    public function relatedProducts(d_cats $category)
    {
        $categories = d_cats::with('products')
            ->has('products')
            ->get();

        $products = $category->products()
            ->with('media')
            ->get();

        foreach ($products as $product) {
            $product['image'] = 'default.png';

            foreach ($product->media as $media) {
                if ($media['is_main']) {
                    $product['image'] = $media['media_path'];
                    break;
                }
            }

            if ($product->secondary_price && $product->primary_price > 0) {
                $product->percent = intval(
                    ($product->primary_price - $product->secondary_price)
                        / $product->primary_price * 100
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

        $cats = d_cats::whereNot(
            'title',
            'بدون دسته بندی'
        )->get();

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
            $request->merge([
                'parent_id' => null
            ]);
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
                $item = [
                    'id' => null,
                    'key' => $item
                ];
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

        $request->merge([
            'attributes' => $clean
        ]);
    }

    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'parent_id' => ['nullable', 'exists:d_cats,id'],
            'image' => ['nullable', 'image', 'max:2048'],
            'attributes' => ['nullable', 'array'],
            'attributes.*.id' => ['nullable', 'integer'],
            'attributes.*.key' => ['nullable', 'string', 'max:255'],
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
        ];
    }

    /**
     * ویژگی‌های دسته را با id همگام‌سازی می‌کند.
     */
    private function syncAttributes(d_cats $category, array $items): void
    {
        DB::transaction(function () use ($category, $items) {

            $productIds = DB::table('category_products')
                ->where('category_id', $category->id)
                ->pluck('product_id');

            $oldKeys = $category->d_attribute()
                ->pluck('key', 'id');

            $keepIds = [];
            $usedKeys = [];

            foreach ($items as $item) {
                $key = trim((string) ($item['key'] ?? ''));

                if ($key === '' || in_array($key, $usedKeys)) {
                    continue;
                }

                $usedKeys[] = $key;

                $attrId = $item['id'] ?? null;

                if ($attrId) {
                    $attr = $category->d_attribute()->where('id', $attrId)->first();
                } else {
                    $attr = null;
                }

                if ($attr) {
                    $attr->update([
                        'key' => $key
                    ]);
                } else {
                    $attr = $category->d_attribute()->create([
                        'key' => $key
                    ]);
                }

                $keepIds[] = $attr->id;

                if (
                    isset($oldKeys[$attr->id]) &&
                    $oldKeys[$attr->id] !== $key
                ) {
                    product_attributes::whereIn(
                        'product_id',
                        $productIds
                    )
                        ->where('attribute_name', $oldKeys[$attr->id])
                        ->update([
                            'attribute_name' => $key
                        ]);
                }
            }

            $removed = $category->d_attribute()
                ->whereNotIn('id', $keepIds)
                ->get();

            foreach ($removed as $attr) {

                if (!in_array($attr->key, $usedKeys)) {
                    product_attributes::whereIn(
                        'product_id',
                        $productIds
                    )
                        ->where('attribute_name', $attr->key)
                        ->delete();
                }

                $attr->delete();
            }
        });
    }
}
