<?php

namespace App\Http\Controllers;

use App\classes\homeSetting;
use App\Models\d_books;
use App\Models\d_book_media;
use App\Models\d_cats;
use App\Models\publication;
use App\Models\translator;
use App\Models\writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DBooksController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | توابع کمکی
    |--------------------------------------------------------------------------
    */

    private function buildCategoriesData($categories): array
    {
        $categoriesData = [];

        foreach ($categories as $category) {
            $categoriesData[$category->id] = [
                'id' => $category->id,
                'name' => $category->title,
                'parent_id' => $category->parent_id,
                'children' => [],
            ];
        }

        $tree = [];

        foreach ($categoriesData as $id => &$category) {
            if (!$category['parent_id']) {
                $tree[$id] = &$category;
            } else {
                $parentId = $category['parent_id'];

                if (isset($categoriesData[$parentId])) {
                    $categoriesData[$parentId]['children'][$id] = &$category;
                }
            }
        }

        unset($category);

        foreach ($tree as $id => $category) {
            if (trim($category['name']) === 'بدون دسته بندی') {
                unset($tree[$id]);
                $tree = [$id => $category] + $tree;
                break;
            }
        }

        return $tree;
    }

    private function bookRules(bool $isUpdate): array
    {
        return [
            'book_id' => $isUpdate
                ? ['required', 'integer', 'exists:d_books,id']
                : ['prohibited'],

            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'summary' => ['nullable', 'string'],

            'count' => ['nullable', 'integer', 'min:0'],
            'primary_price' => ['nullable', 'integer', 'min:0'],

            'publication_id' => [
                'nullable',
                'integer',
                'exists:publications,id',
            ],

            'writer_id' => [
                'nullable',
                'integer',
                'exists:writers,id',
            ],

            'translator_id' => [
                'nullable',
                'integer',
                'exists:translators,id',
            ],

            'barcode' => ['nullable', 'string', 'max:255'],

            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:d_cats,id',
            ],

            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'max:5120'],
            'mainImage' => ['nullable', 'image', 'max:5120'],
        ];
    }

    private function bookMessages(): array
    {
        return [
            'book_id.required' => 'شناسه کتاب برای ویرایش ارسال نشده است.',
            'book_id.exists' => 'کتاب موردنظر پیدا نشد.',

            'title.required' => 'وارد کردن نام کتاب الزامی است.',
            'title.string' => 'نام کتاب باید متن باشد.',
            'title.max' => 'نام کتاب نباید بیشتر از ۲۵۵ کاراکتر باشد.',

            'count.integer' => 'موجودی باید عدد صحیح باشد.',
            'count.min' => 'موجودی نمی‌تواند منفی باشد.',

            'primary_price.integer' => 'قیمت کتاب باید عدد صحیح باشد.',
            'primary_price.min' => 'قیمت کتاب نمی‌تواند منفی باشد.',

            'publication_id.exists' => 'انتشارات انتخاب‌شده معتبر نیست.',
            'writer_id.exists' => 'نویسنده انتخاب‌شده معتبر نیست.',
            'translator_id.exists' => 'مترجم انتخاب‌شده معتبر نیست.',

            'category_ids.*.exists' => 'یکی از دسته‌بندی‌های انتخاب‌شده معتبر نیست.',

            'mainImage.image' => 'تصویر اصلی باید یک فایل تصویری معتبر باشد.',
            'mainImage.max' => 'حجم تصویر اصلی نباید بیشتر از ۵ مگابایت باشد.',

            'gallery.*.image' => 'فایل‌های گالری باید تصویر معتبر باشند.',
            'gallery.*.max' => 'حجم هر تصویر گالری نباید بیشتر از ۵ مگابایت باشد.',
        ];
    }

    private function validateBookRequest(
        Request $request,
        bool $isUpdate
    ): array {
        return $request->validate(
            $this->bookRules($isUpdate),
            $this->bookMessages()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ذخیره تصاویر
    |--------------------------------------------------------------------------
    */

    private function storeMedia(
        int $bookId,
        $file,
        bool $isMain,
        array &$uploadedFiles
    ): void {
        $path = $file->store('dBookImgs', 'public');

        if (!$path) {
            throw new \RuntimeException('ذخیره تصویر با خطا مواجه شد.');
        }

        $uploadedFiles[] = $path;

        d_book_media::create([
            'd_book_id' => $bookId,
            'media_type' => $file->getClientOriginalExtension(),
            'media_path' => $path,
            'is_main' => $isMain ? 1 : 0,
        ]);
    }

    private function normalizeMediaPath(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        $path = urldecode($path);
        $urlPath = parse_url($path, PHP_URL_PATH);

        if ($urlPath) {
            $path = $urlPath;
        }

        $position = strpos($path, '/storage/');

        if ($position !== false) {
            return substr($path, $position + strlen('/storage/'));
        }

        return ltrim($path, '/');
    }

    /*
    |--------------------------------------------------------------------------
    | ساخت کتاب
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $categories = d_cats::all();

        return view('admin.d_book.create', [
            'categories' => $categories,
            'categoriesData' => $this->buildCategoriesData($categories),
            'setting' => homeSetting::document(),
            'publications' => publication::all(),
            'translators' => translator::all(),
            'writers' => writer::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateBookRequest($request, false);

        $uploadedFiles = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                &$uploadedFiles
            ) {
                $book = d_books::create([
                    'title' => $validated['title'],
                    'description' => $validated['description'] ?? null,
                    'summary' => $validated['summary'] ?? null,
                    'primary_price' => $validated['primary_price'] ?? 0,
                    'count' => $validated['count'] ?? 0,
                    'publication_id' => $validated['publication_id'] ?? null,
                    'writer_id' => $validated['writer_id'] ?? null,
                    'translator_id' => $validated['translator_id'] ?? null,
                    'barcode' => $validated['barcode'] ?? null,
                ]);

                // دسته‌بندی‌ها
                $book->categories()->sync(
                    $validated['category_ids'] ?? []
                );

                // تصویر اصلی
                if ($request->hasFile('mainImage')) {
                    $this->storeMedia(
                        $book->id,
                        $request->file('mainImage'),
                        true,
                        $uploadedFiles
                    );
                }

                // تصاویر گالری
                foreach ($request->file('gallery', []) as $image) {
                    $this->storeMedia(
                        $book->id,
                        $image,
                        false,
                        $uploadedFiles
                    );
                }
            });
        } catch (\Throwable $exception) {
            foreach ($uploadedFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        return to_route('dBook.index')
            ->with(
                'message',
                'کتاب ' . $validated['title'] . ' با موفقیت ایجاد شد.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | فهرست کتاب‌های مدیریت
    |--------------------------------------------------------------------------
    */

    public function adminIndex()
    {
        $books = d_books::with([
            'media' => function ($query) {
                $query->where('is_main', 1);
            },
            'categories',
            'publication',
            'writer',
            'translator',
        ])->get();

        foreach ($books as $book) {
            $mainMedia = $book->media->first();

            $book->mainImg = $mainMedia
                ? $mainMedia->media_path
                : 'default.jpg';
        }

        return view('admin.d_book.index', [
            'books' => $books,
            'categories' => d_cats::all(),
            'setting' => homeSetting::document(),
            'publications' => publication::all(),
            'writers' => writer::all(),
            'translators' => translator::all(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | دریافت اطلاعات کتاب برای ویرایش
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $book = d_books::with([
            'media',
            'categories',
            'publication',
            'writer',
            'translator',
        ])->findOrFail($id);

        $book->media->each(function ($media) {
            $media->url = asset('storage/' . $media->media_path);
        });

        $categories = d_cats::all();

        $categoriesData = $categories->keyBy('id')->map(
            fn($category) => [
                'id' => $category->id,
                'name' => $category->title,
                'parent_id' => $category->parent_id,
            ]
        );

        return response()->json([
            'book' => $book->toArray(),

            'cats' => $categories->map(fn($category) => [
                'id' => $category->id,
                'title' => $category->title,
            ])->values(),

            'catIds' => $book->categories->pluck('id')->values(),

            'categoriesData' => $categoriesData,

            'publications' => publication::all(),
            'writers' => writer::all(),
            'translators' => translator::all(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | به‌روزرسانی کتاب
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        $validated = $this->validateBookRequest($request, true);

        $book = d_books::findOrFail($validated['book_id']);

        $oldTitle = $book->title;

        $uploadedFiles = [];
        $filesToDelete = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $book,
                &$uploadedFiles,
                &$filesToDelete
            ) {
                // اطلاعات اصلی کتاب
                foreach ([
                    'title',
                    'description',
                    'summary',
                    'primary_price',
                    'count',
                    'publication_id',
                    'writer_id',
                    'translator_id',
                    'barcode',
                ] as $field) {
                    if (array_key_exists($field, $validated)) {
                        $book->{$field} = $validated[$field];
                    }
                }

                $book->save();

                // جایگزینی دسته‌بندی‌ها
                $book->categories()->sync(
                    $validated['category_ids'] ?? []
                );

                // حذف تصاویر گالری انتخاب‌شده
                $removed = $request->input('removedImgs', []);

                if (!is_array($removed)) {
                    $removed = [];
                }

                $removedGallery = $removed['gallery'] ?? [];

                if (is_array($removedGallery)) {
                    foreach ($removedGallery as $removedPath) {
                        $storedPath = $this->normalizeMediaPath(
                            is_string($removedPath) ? $removedPath : null
                        );

                        if (!$storedPath) {
                            continue;
                        }

                        $media = d_book_media::where('d_book_id', $book->id)
                            ->where('is_main', false)
                            ->where('media_path', $storedPath)
                            ->first();

                        if ($media) {
                            $filesToDelete[] = $media->media_path;
                            $media->delete();
                        }
                    }
                }

                // جایگزینی تصویر اصلی فقط در صورت آپلود تصویر جدید
                if ($request->hasFile('mainImage')) {
                    $oldMainImages = d_book_media::where(
                        'd_book_id',
                        $book->id
                    )
                        ->where('is_main', true)
                        ->get();

                    foreach ($oldMainImages as $oldImage) {
                        $filesToDelete[] = $oldImage->media_path;
                        $oldImage->delete();
                    }

                    $this->storeMedia(
                        $book->id,
                        $request->file('mainImage'),
                        true,
                        $uploadedFiles
                    );
                }

                // تصاویر جدید گالری
                foreach ($request->file('gallery', []) as $image) {
                    $this->storeMedia(
                        $book->id,
                        $image,
                        false,
                        $uploadedFiles
                    );
                }
            });
        } catch (\Throwable $exception) {
            foreach ($uploadedFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        // حذف فایل‌های قدیمی بعد از موفقیت تراکنش
        foreach (array_unique($filesToDelete) as $path) {
            Storage::disk('public')->delete($path);
        }

        return to_route('dBook.index')
            ->with(
                'message',
                'کتاب ' . $oldTitle . ' با موفقیت به‌روزرسانی شد.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | حذف کتاب
    |--------------------------------------------------------------------------
    */

    private function deleteBookData(
        d_books $book,
        array &$filesToDelete
    ): void {
        $book->loadMissing('media');

        foreach ($book->media as $media) {
            $filesToDelete[] = $media->media_path;
        }

        // حذف تصاویر
        $book->media()->delete();

        // حذف ارتباط دسته‌بندی‌ها
        $book->categories()->detach();

        // حذف خود کتاب
        $book->delete();
    }

    public function delete($id)
    {
        $book = d_books::find($id);

        if (!$book) {
            return to_route('dBook.index')
                ->with('message', 'چنین کتابی وجود ندارد.');
        }

        $filesToDelete = [];

        DB::transaction(function () use (
            $book,
            &$filesToDelete
        ) {
            $this->deleteBookData($book, $filesToDelete);
        });

        foreach (array_unique($filesToDelete) as $path) {
            Storage::disk('public')->delete($path);
        }

        return to_route('dBook.index')
            ->with('message', 'کتاب ' . $book->title . ' حذف شد.');
    }

    public function deleteAll(Request $request)
    {
        if (!$request->has('books')) {
            return redirect()->back()->with(
                'deleteAllMessage',
                'هیچ آیتمی برای حذف وجود ندارد'
            );
        }

        $validated = $request->validate([
            'books' => ['required', 'array', 'min:1'],
            'books.*' => [
                'required',
                'integer',
                'distinct',
                'exists:d_books,id',
            ],
        ]);

        $filesToDelete = [];

        DB::transaction(function () use (
            $validated,
            &$filesToDelete
        ) {
            $books = d_books::whereIn(
                'id',
                $validated['books']
            )->get();

            foreach ($books as $book) {
                $this->deleteBookData($book, $filesToDelete);
            }
        });

        foreach (array_unique($filesToDelete) as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()
            ->back()
            ->with(
                'deleteAllSuccess',
                'کتاب‌های انتخاب‌شده با موفقیت حذف شدند.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | نمایش کتاب
    |--------------------------------------------------------------------------
    */

    public function show(d_books $book)
    {
        $book->load([
            'categories',
            'media',
            'publication',
            'writer',
            'translator',
        ]);

        $category = $book->categories->first();

        $mainMedia = $book->media->firstWhere('is_main', true);

        $mainImage = $mainMedia
            ? asset('storage/' . $mainMedia->media_path)
            : asset('storage/default.png');

        $galleryMedia = $book->media->where('is_main', false);

        $book->setAttribute(
            'display_primary_price',
            $book->primary_price
        );

        // در مدل جدید قیمت دوم و محصول متغیر وجود ندارد.
        $book->setAttribute('display_secondary_price', null);
        $book->setAttribute('has_special_price', false);

        $discountPercent = 0;

        return view('user.d_book.single', [
            'book' => $book,
            'setting' => homeSetting::document(),
            'category' => $category,
            'mainImage' => $mainImage,
            'galleryMedia' => $galleryMedia,
            'discountPercent' => $discountPercent,

            // برای جلوگیری از وابستگی به منطق سبد خرید محصولات اصلی
            'cartQuantity' => 0,
            'hasSecondary' => false,
            'inCart' => false,
            'favoriteProductIds' => [],
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | صفحات عمومی کتاب‌ها
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $categories = d_cats::where(
            'title',
            '!=',
            'بدون دسته بندی'
        )->get();

        $books = d_books::with('media')->get();

        foreach ($books as $book) {
            $mainMedia = $book->media->firstWhere('is_main', true);

            $book->image = $mainMedia
                ? $mainMedia->media_path
                : 'default.jpg';

            $book->display_price = $book->primary_price ?? 0;
            $book->display_count = $book->count ?? 0;
            $book->display_secondary_price = null;
        }

        return view('user.d_book.index', [
            'categories' => $categories,
            'books' => $books,
            'cartCount' => 0,
            'setting' => homeSetting::document(),
        ]);
    }

    public function filter(Request $request)
    {
        if ($request->boolean('all')) {
            return to_route('d_book.index');
        }

        $validated = $request->validate([
            'selectedCats' => ['required', 'array'],
            'selectedCats.*' => [
                'required',
                'integer',
                'exists:d_cats,id',
            ],
        ]);

        $books = d_books::whereHas(
            'categories',
            function ($query) use ($validated) {
                $query->whereIn(
                    'd_cats.id',
                    $validated['selectedCats']
                );
            }
        )->with('media')->get();

        foreach ($books as $book) {
            $mainMedia = $book->media->firstWhere('is_main', true);

            $book->mainImg = $mainMedia
                ? $mainMedia->media_path
                : 'default.jpg';

            $book->display_price = $book->primary_price ?? 0;
            $book->display_count = $book->count ?? 0;
        }

        return view('user.d_book.index', [
            'categories' => d_cats::whereHas('books')->get(),
            'books' => $books,
            'catIds' => $validated['selectedCats'],
            'setting' => homeSetting::document(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | جست‌وجوی کتاب‌ها
    |--------------------------------------------------------------------------
    */

    public function search(Request $request)
    {
        $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
        ]);

        $books = d_books::where(
            'title',
            'like',
            '%' . $request->input('title', '') . '%'
        )
            ->with('media')
            ->get();

        return response()->json($books);
    }

    public function searchResult(Request $request)
    {
        $request->validate([
            'searchedValue' => ['nullable', 'string', 'max:255'],
        ]);

        $books = d_books::where(
            'title',
            'like',
            '%' . $request->input('searchedValue', '') . '%'
        )
            ->with('media')
            ->get();

        foreach ($books as $book) {
            $mainMedia = $book->media->firstWhere('is_main', true);

            $book->mainImg = $mainMedia
                ? $mainMedia->media_path
                : 'default.jpg';

            $book->display_price = $book->primary_price ?? 0;
            $book->display_count = $book->count ?? 0;
        }

        return view('user.d_book.index', [
            'categories' => d_cats::all(),
            'books' => $books,
            'setting' => homeSetting::document(),
        ]);
    }

    public function findBook(d_books $book)
    {
        $book->load([
            'media',
            'categories',
            'publication',
            'writer',
            'translator',
        ]);

        $mainMedia = $book->media->firstWhere('is_main', true);

        $book->mainImg = $mainMedia
            ? $mainMedia->media_path
            : 'default.jpg';

        $book->display_price = $book->primary_price ?? 0;
        $book->display_count = $book->count ?? 0;

        return response()->json($book);
    }

    /*
    |--------------------------------------------------------------------------
    | آپلود تصاویر ویرایشگر
    |--------------------------------------------------------------------------
    */

    public function uploadImage(Request $request)
    {
        $validated = $request->validate([
            'files' => ['required', 'array'],
            'files.*' => ['required', 'image', 'max:2048'],
        ]);

        $uploadedFiles = [];

        try {
            foreach ($validated['files'] as $file) {
                $path = $file->store('articles', 'public');

                if (!$path) {
                    throw new \RuntimeException(
                        'ذخیره تصویر با خطا مواجه شد.'
                    );
                }

                $uploadedFiles[] = [
                    'name' => $file->getClientOriginalName(),
                    'url' => asset('storage/' . $path),
                ];
            }
        } catch (\Throwable $exception) {
            foreach ($uploadedFiles as $uploadedFile) {
                $path = $this->normalizeMediaPath(
                    $uploadedFile['url']
                );

                if ($path) {
                    Storage::disk('public')->delete($path);
                }
            }

            throw $exception;
        }

        return response()->json([
            'success' => true,
            'data' => [
                'files' => $uploadedFiles,
            ],
        ]);
    }
}