@extends('admin.app.dashboard')

@section('title', 'طبابوک | مدیریت کتاب‌های اجاره')

@section('content')
<div class="w-full pb-6" dir="rtl">
    @if(session('message'))
        <div class="mb-4 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ session('message') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-col gap-4 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-slate-800">مدیریت کتاب‌های اجاره</h2>
                <p class="mt-1 text-xs text-slate-500">مشاهده و مدیریت کتاب‌های ثبت‌شده در طبابوک</p>
            </div>
            <div class="flex items-center gap-2 rounded-xl bg-blue-50 px-3 py-2">
                <span class="text-xs text-blue-700">تعداد کتاب‌ها</span>
                <span class="rounded-lg bg-white px-2 py-1 text-sm font-bold text-blue-700">{{ $books->count() }}</span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] border-collapse text-right">
                <thead class="bg-slate-100">
                    <tr class="text-xs font-bold text-slate-600">
                        <th class="px-4 py-4 text-center">ردیف</th>
                        <th class="px-4 py-4">عنوان کتاب</th>
                        <th class="px-4 py-4 text-center">تصویر</th>
                        <th class="px-4 py-4">خلاصه</th>
                        <th class="px-4 py-4">قیمت (تومان)</th>
                        <th class="px-4 py-4">دسته‌بندی‌ها</th>
                        <th class="px-4 py-4 text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($books as $product)
                        @php
                            $mainMedia = $product->media->firstWhere('is_main', 1);
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4 text-center text-xs text-slate-500">{{ $loop->iteration }}</td>
                            <td class="px-4 py-4">
                                <span class="block max-w-xs truncate text-sm font-bold text-slate-800">{{ $product->title }}</span>
                                <span class="mt-1 block text-[11px] text-slate-400">شناسه: {{ $product->id }}</span>
                            </td>
                            <td class="px-4 py-4 text-center">
                                @if($mainMedia)
                                    <img src="{{ asset('storage/' . $mainMedia->media_path) }}" alt="{{ $product->title }}"
                                         class="mx-auto h-16 w-12 rounded-lg border border-slate-200 object-cover">
                                @else
                                    <span class="text-xs text-slate-400">بدون تصویر</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <p class="ellipsis-2 max-w-xs text-xs leading-6 text-slate-500">
                                    {{ $product->summary ?: 'خلاصه‌ای ثبت نشده است.' }}
                                </p>
                            </td>
                            <td class="px-4 py-4 text-xs text-slate-600">
                                @if($product->primary_price !== null && $product->primary_price !== '')
                                    <span class="font-bold tabular-nums">{{ number_format((float)$product->primary_price) }}</span>
                                @else
                                    <span class="text-slate-400">استعلام قیمت</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    @forelse($product->categories as $category)
                                        <span class="rounded-lg bg-blue-50 px-2 py-1 text-[11px] text-blue-700">
                                            {{ $category->title }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-slate-400">بدون دسته‌بندی</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <button type="button" onclick="editBook({{ $product->id }})"
                                        class="rounded-lg bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700 hover:bg-emerald-100">
                                        ویرایش
                                    </button>
                                    <button type="button"
                                        data-title="{{ $product->title }}"
                                        data-action="{{ route('dBook.delete', $product->id) }}"
                                        onclick="deleteBook(this.dataset.title, this.dataset.action)"
                                        class="rounded-lg bg-rose-50 px-3 py-2 text-xs font-bold text-rose-600 hover:bg-rose-100">
                                        حذف
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <p class="text-sm font-bold text-slate-700">هنوز کتابی ثبت نشده است</p>
                                <p class="mt-1 text-xs text-slate-400">بعد از افزودن کتاب، فهرست آن در این قسمت نمایش داده می‌شود.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="deleteBookPopup" class="fixed inset-0 z-[9999] invisible opacity-0 transition-all">
    <div class="absolute inset-0 bg-black/40" onclick="closeDeleteBook()"></div>

    <div class="absolute left-1/2 top-1/2 w-11/12 max-w-md -translate-x-1/2 -translate-y-1/2 rounded-2xl bg-white p-6 shadow-xl">
        <h3 class="font-bold text-slate-800">حذف کتاب</h3>

        <p class="mt-3 text-sm text-slate-600">
            آیا از حذف کتاب
            <strong id="deleteBookTitle"></strong>
            اطمینان دارید؟
        </p>

        <form id="deleteBookForm" method="POST" action="" class="mt-6 flex justify-end gap-3">
            @csrf

            <button type="button" onclick="closeDeleteBook()"
                class="rounded-lg bg-slate-100 px-4 py-2 text-sm">
                انصراف
            </button>

            <button type="submit"
                class="rounded-lg bg-rose-600 px-4 py-2 text-sm text-white">
                بله، حذف شود
            </button>
        </form>
    </div>
</div>
{{-- پاپ‌آپ ویرایش کتاب --}}
<div id="editBookPopup" class="fixed inset-0 z-[9998] invisible opacity-0 transition-all" aria-hidden="true">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeEditBook()"></div>
    <div class="relative z-10 flex h-full items-start justify-center overflow-y-auto p-3 sm:p-6">
        <div class="relative my-3 w-full max-w-4xl rounded-2xl bg-[#FBF6EF] p-5 shadow-2xl sm:p-7">
            <button type="button" onclick="closeEditBook()" class="absolute left-4 top-4 text-2xl text-slate-500">×</button>
            <h2 class="text-xl font-bold text-[#344B43]">ویرایش کتاب</h2>
            <p class="mb-5 mt-1 text-xs text-slate-500">اطلاعات کتاب را اصلاح و ذخیره کنید.</p>

            <form id="editBookForm" action="" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <input type="hidden" name="book_id" id="edit_book_id">
                <div id="removed-book-images"></div>

                <section class="rounded-xl border border-[#E9E2D9] bg-white p-4 sm:p-5">
                    <h3 class="mb-4 font-bold text-[#344B43]">اطلاعات اصلی</h3>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="edit_title" class="mb-2 block text-sm font-bold text-slate-700">عنوان کتاب *</label>
                            <input id="edit_title" name="title" type="text" required class="w-full rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm">
                        </div>
                        <div>
                            <label for="edit_barcode" class="mb-2 block text-sm font-bold text-slate-700">بارکد</label>
                            <input id="edit_barcode" name="barcode" type="text" class="w-full rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm">
                        </div>
                        <div>
                            <label for="edit_publication_id" class="mb-2 block text-sm font-bold text-slate-700">انتشارات</label>
                            <select id="edit_publication_id" name="publication_id" class="w-full rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm">
                                <option value="">انتخاب انتشارات</option>
                                @foreach($publications as $publication)
                                    <option value="{{ $publication->id }}">{{ $publication->title }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="edit_writer_id" class="mb-2 block text-sm font-bold text-slate-700">نویسنده</label>
                            <select id="edit_writer_id" name="writer_id" class="w-full rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm">
                                <option value="">انتخاب نویسنده</option>
                                @foreach($writers as $writer)
                                    <option value="{{ $writer->id }}">{{ $writer->fullName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="edit_translator_id" class="mb-2 block text-sm font-bold text-slate-700">مترجم</label>
                            <select id="edit_translator_id" name="translator_id" class="w-full rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm">
                                <option value="">انتخاب مترجم</option>
                                @foreach($translators as $translator)
                                    <option value="{{ $translator->id }}">{{ $translator->fullName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="edit_count" class="mb-2 block text-sm font-bold text-slate-700">موجودی</label>
                            <input id="edit_count" name="count" type="number" min="0" class="w-full rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm">
                        </div>
                        <div>
                            <label for="edit_primary_price" class="mb-2 block text-sm font-bold text-slate-700">قیمت (تومان)</label>
                            <input id="edit_primary_price" name="primary_price" type="number" min="0" step="1" class="w-full rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="edit_summary" class="mb-2 block text-sm font-bold text-slate-700">خلاصه کتاب</label>
                            <textarea id="edit_summary" name="summary" rows="3" class="w-full rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm"></textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="edit_description" class="mb-2 block text-sm font-bold text-slate-700">توضیحات کامل</label>
                            <textarea id="edit_description" name="description" rows="6" class="w-full rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm"></textarea>
                        </div>
                    </div>
                </section>

                <section class="rounded-xl border border-[#E9E2D9] bg-white p-4 sm:p-5">
                    <h3 class="mb-2 font-bold text-[#344B43]">دسته‌بندی‌ها</h3>
                    <p class="mb-3 text-xs text-slate-500">می‌توانید یک کتاب را در چند دسته‌بندی قرار دهید.</p>
                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($categories as $category)
                            <label class="flex cursor-pointer items-center gap-2 rounded-lg bg-slate-50 p-3 text-sm text-slate-700">
                                <input type="checkbox" name="category_ids[]" value="{{ $category->id }}" class="edit-book-category accent-emerald-700">
                                {{ $category->title }}
                            </label>
                        @endforeach
                    </div>
                </section>

                <section class="rounded-xl border border-[#E9E2D9] bg-white p-4 sm:p-5">
                    <h3 class="mb-4 font-bold text-[#344B43]">تصاویر کتاب</h3>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">تصویر اصلی جدید</label>
                            <input type="file" name="mainImage" accept="image/*" class="w-full text-xs">
                            <div id="editBookMainImage" class="mt-3 flex flex-wrap gap-3"></div>
                        </div>
                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">تصاویر گالری جدید</label>
                            <input type="file" name="gallery[]" accept="image/*" multiple class="w-full text-xs">
                            <div id="editBookGallery" class="mt-3 flex flex-wrap gap-3"></div>
                        </div>
                    </div>
                </section>

                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeEditBook()" class="rounded-xl bg-slate-200 px-5 py-3 text-sm font-bold text-slate-700">انصراف</button>
                    <button type="submit" class="rounded-xl bg-[#4C6B62] px-6 py-3 text-sm font-bold text-white hover:bg-[#3B554D]">ذخیره تغییرات</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const editBookPopup = document.getElementById('editBookPopup');
    const editBookForm = document.getElementById('editBookForm');

    async function editBook(id) {
        editBookForm.reset();
        editBookForm.action = `{{ url('dBook/update') }}/${id}`;
        document.getElementById('edit_book_id').value = id;
        document.getElementById('removed-book-images').innerHTML = '';
        document.getElementById('editBookMainImage').innerHTML = '';
        document.getElementById('editBookGallery').innerHTML = '';
        document.querySelectorAll('.edit-book-category').forEach(input => input.checked = false);

        editBookPopup.classList.remove('invisible', 'opacity-0');
        editBookPopup.setAttribute('aria-hidden', 'false');

        try {
            const response = await fetch(`{{ url('dBook/edit') }}/${id}`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!response.ok) throw new Error('Request failed');
            const data = await response.json();
            const book = data.book || data.product || data;

            document.getElementById('edit_book_id').value = book.id ?? id;
            document.getElementById('edit_title').value = book.title ?? '';
            document.getElementById('edit_barcode').value = book.barcode ?? '';
            document.getElementById('edit_publication_id').value = book.publication_id ?? '';
            document.getElementById('edit_writer_id').value = book.writer_id ?? book.writer?.id ?? '';
            document.getElementById('edit_translator_id').value = book.translator_id ?? book.translator?.id ?? '';
            document.getElementById('edit_count').value = book.count ?? 0;
            document.getElementById('edit_primary_price').value = book.primary_price ?? '';
            document.getElementById('edit_summary').value = book.summary ?? '';
            document.getElementById('edit_description').value = book.description ?? '';

            const selectedIds = data.catIds || data.categoryIds || (book.categories || []).map(category => category.id);
            selectedIds.forEach(categoryId => {
                const checkbox = document.querySelector(`.edit-book-category[value="${categoryId}"]`);
                if (checkbox) checkbox.checked = true;
            });

            (book.media || []).forEach(media => {
                const wrapper = document.createElement('div');
                wrapper.className = 'relative';
                const image = document.createElement('img');
                image.src = media.url || `{{ asset('storage') }}/${String(media.media_path).replace(/^\/+/, '')}`;
                image.className = 'h-20 w-20 rounded-lg border border-slate-200 object-cover';
                image.alt = 'تصویر کتاب';

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.textContent = '×';
                remove.className = 'absolute -left-2 -top-2 flex size-6 items-center justify-center rounded-full bg-rose-600 text-white';
                remove.addEventListener('click', () => removeBookImage(wrapper, media.media_path, Number(media.is_main) === 1));

                wrapper.append(image, remove);
                document.getElementById(Number(media.is_main) === 1 ? 'editBookMainImage' : 'editBookGallery').appendChild(wrapper);
            });
        } catch (error) {
            console.error(error);
            alert('دریافت اطلاعات کتاب برای ویرایش با خطا مواجه شد.');
            closeEditBook();
        }
    }

    function removeBookImage(wrapper, path, isMain) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = isMain ? 'removedImgs[mainImg]' : 'removedImgs[gallery][]';
        input.value = path;
        document.getElementById('removed-book-images').appendChild(input);
        wrapper.remove();
    }

    function closeEditBook() {
        editBookPopup.classList.add('invisible', 'opacity-0');
        editBookPopup.setAttribute('aria-hidden', 'true');
    }

    function deleteBook(title, actionUrl) {
        document.getElementById('deleteBookTitle').textContent = title;

        document.getElementById('deleteBookForm').action = actionUrl;

        document.getElementById('deleteBookPopup')
            .classList.remove('invisible', 'opacity-0');
    }

    function closeDeleteBook() {
        document.getElementById('deleteBookPopup').classList.add('invisible', 'opacity-0');
    }

    setTimeout(() => {
        document.getElementById('deleteAllMessage')?.classList.add('invisible', 'opacity-0');
        document.getElementById('deleteAllSuccess')?.classList.add('invisible', 'opacity-0');
    }, 3500);
</script>
@endsection
