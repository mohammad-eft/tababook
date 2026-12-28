{{-- پاپ‌آپ ایجاد دسته؛ بیرون از فرم محصول include شود --}}
{{-- استایل‌های سراسری صفحه محصول با !important هستند؛ این‌ها ظاهر صفحه ایجاد دسته را برمی‌گردانند --}}
<style>
    #new-cat-modal #new-cat-title,
    #new-cat-modal #new-cat-desc,
    #new-cat-modal #new-cat-image { background-color: #F9F9F9 !important; border: 0 !important; padding-block: 12px !important; }
    #new-cat-modal #new-cat-title:focus,
    #new-cat-modal #new-cat-desc:focus,
    #new-cat-modal #new-cat-image:focus { background-color: #f1f1f4 !important; }
    #new-cat-modal #new-cat-parent-search { background-color: #FBF6EF !important; border: 1px solid #E8E2D9 !important; padding-block: 12px !important; }
    #new-cat-modal #new-cat-parent-search:focus { border-color: #4C6B62 !important; }
    #new-cat-modal input[data-field="key"] { background-color: #fff !important; border: 1px solid #d1d5db !important; }
    #new-cat-modal input[data-field="key"]:focus { border-color: var(--primary-text-color) !important; }
</style>
<div id="new-cat-modal" class="hidden fixed inset-0 z-[150] bg-black/40 p-4 justify-center items-center">
    <div class="relative mx-auto w-full max-w-6xl rounded-2xl max-h-[calc(100vh-50px)] bg-[#f8f9fb] px-4 pb-10 overflow-y-auto">
        <button type="button" id="new-cat-close" class="absolute left-5 top-5 text-3xl text-[#425A8B] cursor-pointer">×</button>
        <h2 class="text-3xl text-center font-bold py-10 text-[#425A8B]">فرم ایجاد دسته بندی</h2>
        <div class="lg:w-2/3 w-full mx-auto border border-[#D5DFE4] rounded-[10px] text-[#425A8B] p-5 bg-white">
            <form id="new-cat-form" action="{{ route('category.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div id="new-cat-errors" class="hidden mb-4 rounded-lg bg-red-50 p-3 text-xs text-red-500"></div>
                <div class="w-full flex flex-col">
                    <label for="new-cat-title" class="mb-2 flex flex-row items-center">
                        <span>
                            عنوان دسته بندی:
                            <span class="text-rose-500">*</span>
                        </span>
                    </label>
                    <input type="text" class="outline-none pr-5 py-3 bg-[#F9F9F9] rounded-[12px] focus:bg-[#f1f1f4]"
                        name="title" id="new-cat-title" placeholder="نام دسته را وارد کنید"
                        required>
                </div>
                <div class="w-full flex flex-col mt-5">
                    <label for="new-cat-desc" class="mb-2">توضیحات دسته بندی:</label>
                    <input type="text" class="outline-none pr-5 py-3 bg-[#F9F9F9] rounded-[12px] focus:bg-[#f1f1f4]"
                        placeholder="توضیحات" name="description" id="new-cat-desc">
                </div>
                <div class="flex flex-col-reverse md:flex-row gap-5 md:gap-10 mt-5">
                    <div class="md:w-1/2 flex flex-col">
                        <label for="new-cat-parent-search" class="mb-2 text-sm font-bold text-[#4C6B62]">
                            دسته والد:
                        </label>

                        <div class="relative">
                            <div class="relative">
                                <input type="text" id="new-cat-parent-search" placeholder="جستجوی نام دسته..." autocomplete="off"
                                    class="w-full bg-[#FBF6EF] border border-[#E8E2D9] py-3 pr-11 pl-4 rounded-xl text-sm text-[#29251F] outline-none transition-all focus:border-[#4C6B62] focus:ring-4 focus:ring-[#4C6B62]/10">

                                <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-[#7B8495]" fill="none"
                                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="11" cy="11" r="7" />
                                    <path d="m16 16 4 4" />
                                </svg>
                            </div>

                            <div id="new-cat-parent-list"
                                class="hidden absolute top-full right-0 left-0 mt-2 bg-white border border-[#E8E2D9] rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto">
                            </div>
                        </div>

                        <input type="hidden" name="parent_id" id="new-cat-parent-id" value="0">

                        <div id="new-cat-parent-text" class="mt-2 text-xs text-[#4C6B62]">
                        </div>
                    </div>
                    <div class="md:w-1/2 flex flex-col">
                        <label for="new-cat-image" class="mb-2">تصویر دسته بندی:</label>
                        <input type="file" class="outline-none pr-5 py-3 bg-[#F9F9F9] rounded-[12px] focus:bg-[#f1f1f4]"
                            name="image" id="new-cat-image" accept="image/*">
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
                        <span class="text-xs text-gray-400 font-medium" id="new-cat-count">۰ مورد</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-2">
                        اینجا فقط «کلید» ویژگی را تعریف کنید (مثلاً رنگ، سایز). مقدار آن هنگام ایجاد محصول وارد می‌شود.
                    </p>

                    <!-- لیست ویژگی‌ها (خالی در ابتدا) -->
                    <div id="new-cat-attributes" class="mt-4 flex flex-col gap-3"></div>

                    <!-- دکمه افزودن -->
                    <button type="button" id="new-cat-add-attribute" aria-label="افزودن ویژگی جدید"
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
                    <template id="new-cat-row">
                        <div class="attribute-row flex items-center justify-center gap-3 animate-[fadeIn_0.2s_ease-out]">
                            <input type="hidden" data-field="id">
                            <input type="text" data-field="key" name="attributes[]" placeholder="مثلاً: رنگ، سایز، جنس"
                                class="w-10/12 px-3 py-2 rounded-lg border border-gray-300 bg-white
                       text-sm text-gray-800 placeholder:text-gray-400
                       focus:outline-none focus:ring-2 focus:ring-(--primary-text-color) focus:border-(--primary-text-color)
                       transition-shadow duration-150" />
                            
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
                    <button type="submit" id="new-cat-submit"
                        class="py-3 px-10 rounded-[10px] bg-[#1B84FF] hover:bg-[#056EE9] text-white cursor-pointer">
                        ثبت
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- قالب یک دسته در باکس دسته‌بندی (همان ظاهر Blade) --}}
<template id="new-cat-node">
    <div data-category-node>
        <div data-row class="flex items-center gap-2 rounded-lg px-2 py-2 hover:bg-[#f8f9fb] transition">
            <span data-space class="size-7 flex-none"></span>
            <label class="!mb-0 !flex min-w-0 cursor-pointer items-center gap-3">
                <input type="checkbox" name="category_ids[]" class="category-checkbox size-4 flex-none accent-[#4C6B62]">
                <span data-name class="min-w-0 flex-1 truncate text-xs font-medium text-[#87978F]"></span>
                <span class="category-check-indicator hidden text-xs font-bold text-[#4C6B62]">✓</span>
            </label>
        </div>
    </div>
</template>

{{-- دکمه باز و بسته کردن، برای والدی که قبلاً فرزند نداشته --}}
<template id="new-cat-toggle">
    <button type="button" data-category-toggle aria-expanded="false"
        class="flex size-7 flex-none items-center justify-center rounded-lg text-[#87978F] hover:bg-[#E8E3DA] rotate-90">
        <svg data-category-arrow class="size-3.5 transition-transform" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="m9 18 6-6-6-6" /></svg>
    </button>
</template>

<script>
    (function () {
        const get = id => document.getElementById(id);

        const modal = get('new-cat-modal');
        const form = get('new-cat-form');
        const tree = get('category-tree');
        const search = get('new-cat-parent-search');
        const list = get('new-cat-parent-list');

        // ---------- باز و بسته کردن پاپ‌آپ ----------
        get('open-category-modal').addEventListener('click', function () {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });

        get('new-cat-close').addEventListener('click', function () {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        });

        // ---------- لیست دسته والد (از روی باکس دسته‌بندی ساخته می‌شود) ----------
        function selectParent(id, name) {
            get('new-cat-parent-id').value = id;
            search.value = name;
            get('new-cat-parent-text').textContent = id == 0 ? 'دسته اصلی انتخاب شده است.' : 'دسته والد: ' + name;
            list.classList.add('hidden');
        }

        function addOption(id, name, level) {
            const option = document.createElement('div');
            option.className = 'px-4 py-3 text-sm cursor-pointer hover:bg-[#FBF6EF] transition';

            if (id == 0) {
                option.innerHTML = '<span class="block text-xs text-[#7B8495] mt-1">ایجاد دسته اصلی</span>';
            } else {
                option.className += ' border-t border-[#E8E2D9]/60' + (level > 0 ? ' bg-[#FBF6EF]/50' : '');
                option.style.paddingRight = (16 + level * 24) + 'px';
                option.innerHTML = level > 0
                    ? '<div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-[#95ADA2]"></span><span class="text-[#7B8495]"></span></div>'
                    : '<div class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-[#4C6B62]"></span><span class="text-[#29251F] font-bold"></span></div>';
                option.querySelector('span:last-child').textContent = name;
            }

            option.addEventListener('click', function () {
                selectParent(id, name);
            });
            list.appendChild(option);
        }

        // تعداد والدهای یک دسته
        function getLevel(node) {
            let level = 0;
            let parent = node.parentElement.closest('[data-category-node]');

            while (parent) {
                level++;
                parent = parent.parentElement.closest('[data-category-node]');
            }
            return level;
        }

        function showOptions(keyword) {
            list.innerHTML = '';
            addOption(0, '', 0);
            let found = 0;

            tree.querySelectorAll('[data-category-node]').forEach(function (node) {
                const checkbox = node.querySelector('.category-checkbox');
                const name = checkbox.nextElementSibling.textContent.trim();

                if (name === 'بدون دسته بندی') return;
                if (!name.toLowerCase().includes(keyword.trim().toLowerCase())) return;

                addOption(checkbox.value, name, getLevel(node));
                found++;
            });

            if (found === 0 && keyword.trim() !== '') {
                list.insertAdjacentHTML('beforeend', '<div class="px-4 py-5 text-center text-xs text-[#7B8495]">دسته‌ای با این نام پیدا نشد.</div>');
            }

            list.classList.remove('hidden');
        }

        search.addEventListener('focus', function () {
            showOptions('');
        });

        search.addEventListener('input', function () {
            get('new-cat-parent-id').value = 0;
            get('new-cat-parent-text').textContent = 'دسته اصلی انتخاب شده است.';
            showOptions(search.value);
        });

        search.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') event.preventDefault();
        });

        modal.addEventListener('click', function (event) {
            if (event.target !== search && !list.contains(event.target)) {
                list.classList.add('hidden');
            }
        });

        // ---------- ردیف‌های ویژگی ----------
        const rows = get('new-cat-attributes');

        function updateCount() {
            get('new-cat-count').textContent = rows.children.length.toLocaleString('fa-IR') + ' مورد';
        }

        get('new-cat-add-attribute').addEventListener('click', function () {
            const row = get('new-cat-row').content.firstElementChild.cloneNode(true);

            row.querySelector('.remove-attribute-btn').addEventListener('click', function () {
                row.remove();
                updateCount();
            });

            rows.appendChild(row);
            updateCount();
            row.querySelector('[data-field="key"]').focus();
        });

        // ---------- اضافه کردن دسته جدید به صفحه محصول ----------
        function addCategoryToPage(category) {
            // پاک کردن جست‌وجوی باکس دسته‌بندی
            const boxSearch = get('category-search');
            boxSearch.value = '';
            boxSearch.dispatchEvent(new Event('input'));

            const node = get('new-cat-node').content.firstElementChild.cloneNode(true);
            const checkbox = node.querySelector('.category-checkbox');

            node.dataset.categoryId = category.id;
            node.dataset.categoryTitle = category.name.toLowerCase();
            node.querySelector('[data-name]').textContent = category.name;
            checkbox.value = category.id;

            // پیدا کردن والد در درخت
            const parentNode = tree.querySelector('[data-category-node][data-category-id="' + category.parent_id + '"]');
            let container = tree;

            if (parentNode) {
                container = parentNode.querySelector(':scope > [data-category-children]');

                // والد هنوز فرزندی نداشته: جعبه فرزندان و دکمه را بساز
                if (!container) {
                    container = document.createElement('div');
                    container.setAttribute('data-category-children', '');
                    parentNode.appendChild(container);

                    const space = parentNode.querySelector(':scope > div > span.size-7');
                    space.replaceWith(get('new-cat-toggle').content.firstElementChild.cloneNode(true));
                }
            }

            container.appendChild(node);
            node.querySelector('[data-row]').style.paddingRight = (8 + getLevel(node) * 18) + 'px';

            // باز کردن همه والدها تا دسته جدید دیده شود
            let box = node.parentElement.closest('[data-category-children]');
            while (box) {
                box.classList.remove('hidden');
                box = box.parentElement.closest('[data-category-children]');
            }

            // اضافه به select مخفی (درخت محصول متغیر از آن استفاده می‌کند)
            get('category_ids').add(new Option(category.name, category.id));

            // ویژگی‌ها = ویژگی‌های خودش + ویژگی‌های والدها
            const parent = window.CATEGORIES[category.parent_id];
            const inherited = parent ? parent.attributes : [];
            const ownKeys = category.attributes.map(a => a.key);

            window.CATEGORIES[category.id] = {
                id: category.id,
                name: category.name,
                parent_id: category.parent_id,
                attributes: category.attributes.concat(inherited.filter(a => !ownKeys.includes(a.key)))
            };

            // انتخاب خودکار دسته جدید
            checkbox.checked = true;
            checkbox.dispatchEvent(new Event('change', { bubbles: true }));
        }

        // ---------- ارسال با AJAX ----------
        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const button = get('new-cat-submit');
            const errors = get('new-cat-errors');
            button.disabled = true;
            errors.classList.add('hidden');

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: new FormData(form)
                });
                const data = await response.json();

                if (!response.ok) {
                    // خطاهای اعتبارسنجی لاراول
                    errors.textContent = data.errors ? Object.values(data.errors).flat().join(' - ') : 'ذخیره انجام نشد.';
                    errors.classList.remove('hidden');
                    return;
                }

                addCategoryToPage(data.category);

                form.reset();
                rows.innerHTML = '';
                updateCount();
                selectParent(0, '');
                modal.classList.add('hidden');
                showMessage(data.message);
            } catch (error) {
                console.error(error);
                errors.textContent = 'خطا در ارتباط با سرور. قبل از ثبت دوباره، صفحه را رفرش و لیست را بررسی کنید.';
                errors.classList.remove('hidden');
            } finally {
                button.disabled = false;
            }
        });
    })();
</script>