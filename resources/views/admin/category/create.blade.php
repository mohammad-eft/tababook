@extends('admin.app.dashboard')
@section('title', 'طبابوک | ایجاد دسته')
@section('content')
    @if (session('message'))
        <div
            class="modal py-5 px-8 rounded-lg shadow-lg bg-slate-100 fixed top-10 right-10 z-5 flex justify-center items-center transition-all duration-300">
            <span class="font-bold text-sm text-slate-500"> {{ session('message') }} </span>
        </div>
    @endif
    <div class="w-full h-full pb-10">
        <h2 class="text-3xl text-center font-bold py-10 text-[#425A8B]">فرم ایجاد دسته بندی</h2>
        <div class="lg:w-2/3 w-full mx-auto border border-[#D5DFE4] rounded-[10px] text-[#425A8B] p-5 bg-white">
            <form action="{{ route('category.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="w-full flex flex-col">
                    <label for="catTitle" class="mb-2 flex flex-row items-center">
                        <span>
                            عنوان دسته بندی:
                            <span class="text-rose-500">*</span>
                        </span>
                    </label>
                    <input type="text" class="outline-none pr-5 py-3 bg-[#F9F9F9] rounded-[12px] focus:bg-[#f1f1f4]"
                        name="title" id="catTitle" placeholder="نام دسته را وارد کنید" value="{{ old('title') }}"
                        required>
                    @error('title')
                        <span class="text-xs text-red-500">{{ $message }}</span>
                    @enderror
                </div>
                <div class="w-full flex flex-col mt-5">
                    <label for="cat_desc" class="mb-2">توضیحات دسته بندی:</label>
                    <input type="text" class="outline-none pr-5 py-3 bg-[#F9F9F9] rounded-[12px] focus:bg-[#f1f1f4]"
                        placeholder="توضیحات" name="description" id="cat_desc" value="{{ old('description') }}">
                </div>
                <div class="flex flex-col-reverse md:flex-row gap-5 md:gap-10 mt-5">
                    <div class="md:w-1/2 flex flex-col">
                        <label for="parentSearch" class="mb-2 text-sm font-bold text-[#4C6B62]">
                            دسته والد:
                        </label>

                        <div class="relative">
                            <div class="relative">
                                <input type="text" id="parentSearch" placeholder="جستجوی نام دسته..." autocomplete="off"
                                    class="w-full bg-[#FBF6EF] border border-[#E8E2D9] py-3 pr-11 pl-4 rounded-xl text-sm text-[#29251F] outline-none transition-all focus:border-[#4C6B62] focus:ring-4 focus:ring-[#4C6B62]/10">

                                <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-[#7B8495]" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="m16 16 4 4" />
                                </svg>
                            </div>

                            <div id="parentDropdown"
                                class="hidden absolute top-full right-0 left-0 mt-2 bg-white border border-[#E8E2D9] rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto">

                                <div class="parent-option px-4 py-3 text-sm cursor-pointer hover:bg-[#FBF6EF] transition"
                                    data-value="0" data-title="">
                                    <span class="font-bold text-[#4C6B62]"></span>
                                    <span class="block text-xs text-[#7B8495] mt-1">ایجاد دسته اصلی</span>
                                </div>

                                @foreach ($categories as $category)
                                    <div class="parent-option px-4 py-3 text-sm cursor-pointer hover:bg-[#FBF6EF] transition border-t border-[#E8E2D9]/60
        {{ $category->level > 0 ? 'bg-[#FBF6EF]/50' : '' }}"
                                        style="padding-right: {{ 16 + $category->level * 24 }}px;"
                                        data-value="{{ $category->id }}" data-title="{{ $category->title }}">

                                        <div class="flex items-center gap-2">

                                            @if ($category->level > 0)
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#95ADA2]"></span>

                                                <span class="text-[#7B8495]">
                                                    {{ $category->title }}
                                                </span>
                                            @else
                                                <span class="w-2 h-2 rounded-full bg-[#4C6B62]"></span>

                                                <span class="text-[#29251F] font-bold">
                                                    {{ $category->title }}
                                                </span>
                                            @endif

                                        </div>

                                    </div>
                                @endforeach

                                <div id="parentEmpty" class="hidden px-4 py-5 text-center text-xs text-[#7B8495]">
                                    دسته‌ای با این نام پیدا نشد.
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="parent_id" id="parent_id" value="{{ old('parent_id', 0) }}">

                        <div id="selectedParent" class="mt-2 text-xs text-[#4C6B62]">
                        </div>

                        @error('parent_id')
                            <span class="text-xs text-red-500 mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="md:w-1/2 flex flex-col">
                        <label for="image" class="mb-2">تصویر دسته بندی:</label>
                        <input type="file" class="outline-none pr-5 py-3 bg-[#F9F9F9] rounded-[12px] focus:bg-[#f1f1f4]"
                            name="image" id="image">
                        @error('image')
                            <span class="text-xs text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="w-full border border-gray-300 rounded-xl p-3 lg:p-5 bg-white shadow-sm mt-5">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-(--primary-text-color) flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 fill-(--primary-text-color)"
                                viewBox="0 0 512 512">
                                <path
                                    d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z" />
                            </svg>
                            ویژگی‌ها
                        </h3>
                        <span class="text-xs text-gray-400 font-medium" id="attributes-count">۰ مورد</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-2">
                        اینجا فقط «کلید» ویژگی را تعریف کنید (مثلاً رنگ، سایز). مقدار آن هنگام ایجاد محصول وارد می‌شود.
                    </p>

                    <!-- لیست ویژگی‌ها (خالی در ابتدا) -->
                    <div id="attributes-list" class="mt-4 flex flex-col gap-3"></div>

                    <!-- دکمه افزودن -->
                    <button type="button" id="add-attribute-btn" aria-label="افزودن ویژگی جدید"
                        class="group mt-4 w-full flex flex-row items-center justify-center gap-3 py-4 rounded-xl
               border-2 border-dashed border-gray-300
               hover:border-(--primary-text-color) hover:bg-(--primary-text-color)/5
               active:scale-[0.99]
               transition-all duration-200 ease-out
               cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-(--primary-text-color) focus-visible:ring-offset-2">
                        <span
                            class="flex items-center justify-center w-8 h-8 rounded-full
                     bg-(--primary-text-color)/10 group-hover:bg-(--primary-text-color)/15
                     transition-colors duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 fill-(--primary-text-color)"
                                viewBox="0 0 448 512">
                                <path
                                    d="M248 72c0-13.3-10.7-24-24-24s-24 10.7-24 24V232H40c-13.3 0-24 10.7-24 24s10.7 24 24 24H200V440c0 13.3 10.7 24 24 24s24-10.7 24-24V280H408c13.3 0 24-10.7 24-24s-10.7-24-24-24H248V72z" />
                            </svg>
                        </span>
                        <span class="text-sm font-bold text-(--primary-text-color)">افزودن ویژگی</span>
                    </button>

                    <!-- تمپلیت ردیف ویژگی (مخفی): کلید + نوع مقدار -->
                    <template id="attribute-row-template">
                        <div class="attribute-row flex items-center justify-center gap-3 animate-[fadeIn_0.2s_ease-out]">
                            <input type="hidden" data-field="id">
                            <input type="text" data-field="key" placeholder="مثلاً: رنگ، سایز، جنس"
                                class="w-10/12 px-3 py-2 rounded-lg border border-gray-300 bg-white
                       text-sm text-gray-800 placeholder:text-gray-400
                       focus:outline-none focus:ring-2 focus:ring-(--primary-text-color) focus:border-(--primary-text-color)
                       transition-shadow duration-150" />
                            {{-- <select data-field="type"
                                class="w-3/12 px-3 py-2 rounded-lg border border-gray-300 bg-white text-sm text-gray-800
                       focus:outline-none focus:ring-2 focus:ring-(--primary-text-color)">
                                <option value="text">متن</option>
                                <option value="color">رنگ</option>
                            </select> --}}
                            <button type="button"
                                class="remove-attribute-btn flex items-center gap-1.5 px-3 py-2 rounded-lg
                       text-sm font-medium text-red-600 bg-red-50
                       hover:bg-red-100 active:scale-[0.97]
                       transition-all duration-150 cursor-pointer"
                                aria-label="حذف ویژگی">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 fill-current" viewBox="0 0 448 512">
                                    <path
                                        d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                                </svg>
                                حذف
                            </button>
                        </div>
                    </template>
                </div>
                <div class="mt-5 text-center">
                    <button type="submit"
                        class="py-3 px-10 rounded-[10px] bg-[#1B84FF] hover:bg-[#056EE9] text-white cursor-pointer">
                        ثبت
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        window.OLD_ATTRS = @json(old('attributes', []));
    </script>
    <script src="{{ asset('js/createCategory.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('parentSearch'); // کادر جستجو
            const dropdown = document.getElementById('parentDropdown'); // لیست دسته‌ها
            const hiddenInput = document.getElementById('parent_id'); // مقداری که ارسال می‌شود
            const selectedParent = document.getElementById('selectedParent'); // متن زیر کادر
            const emptyMessage = document.getElementById('parentEmpty'); // پیام «پیدا نشد»
            const options = document.querySelectorAll('.parent-option'); // همه گزینه‌ها

            // ۱) انتخاب یک دسته: مقدار جدید جای قبلی می‌نشیند
            function selectParent(option) {
                const value = option.getAttribute('data-value');
                const title = option.getAttribute('data-title');

                hiddenInput.value = value;
                searchInput.value = title;

                if (value == 0) {
                    selectedParent.textContent = 'دسته اصلی انتخاب شده است.';
                } else {
                    selectedParent.textContent = 'دسته والد انتخاب‌شده: ' + title;
                }

                dropdown.classList.add('hidden');
            }

            // ۲) نمایش گزینه‌هایی که متن جستجو را دارند
            // اگر متن خالی باشد، همه نمایش داده می‌شوند
            function filterOptions(text) {
                const keyword = text.trim().toLowerCase();
                let found = 0;

                for (const option of options) {
                    const title = option.getAttribute('data-title').toLowerCase();
                    const isRoot = option.getAttribute('data-value') == 0;

                    // گزینه «دسته اصلی» همیشه نمایش داده می‌شود
                    if (isRoot || title.includes(keyword)) {
                        option.classList.remove('hidden');
                    } else {
                        option.classList.add('hidden');
                    }

                    if (!isRoot && title.includes(keyword)) {
                        found = found + 1;
                    }
                }

                if (found == 0 && keyword != '') {
                    emptyMessage.classList.remove('hidden');
                } else {
                    emptyMessage.classList.add('hidden');
                }
            }

            // ۳) باز کردن لیست با همه دسته‌ها
            function openList() {
                dropdown.classList.remove('hidden');
                filterOptions(''); // متن خالی می‌فرستیم تا همه دیده شوند
                searchInput.select(); // متن قبلی انتخاب می‌شود تا با تایپ پاک شود
            }

            searchInput.addEventListener('focus', openList);
            searchInput.addEventListener('click', openList);

            // ۴) هنگام تایپ، انتخاب قبلی پاک می‌شود و جستجو انجام می‌شود
            searchInput.addEventListener('input', function() {
                hiddenInput.value = 0;
                selectedParent.textContent = 'دسته اصلی انتخاب شده است.';
                dropdown.classList.remove('hidden');
                filterOptions(searchInput.value);
            });

            // زدن Enter فرم را ارسال نکند
            searchInput.addEventListener('keydown', function(event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                }
            });

            // ۵) کلیک روی هر گزینه
            for (const option of options) {
                option.addEventListener('click', function() {
                    selectParent(option);
                });

                // اگر فرم خطا داشت، دسته انتخاب‌شده قبلی را برگردان
                if (option.getAttribute('data-value') === hiddenInput.value) {
                    selectParent(option);
                }
            }

            // ۶) کلیک بیرون از لیست، آن را می‌بندد
            document.addEventListener('click', function(event) {
                const clickedSearch = event.target.closest('#parentSearch');
                const clickedList = event.target.closest('#parentDropdown');

                if (!clickedSearch && !clickedList) {
                    dropdown.classList.add('hidden');
                }
            });
        });
    </script>

@endsection