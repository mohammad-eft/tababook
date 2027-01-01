{{-- ═══════════════ پاپ‌آپ ایجاد زیردسته ═══════════════ --}}
<div id="subCatPopup" class="fixed inset-0 z-50 invisible opacity-0 transition-all duration-300">
    <div class="size-full relative flex items-center justify-center p-4">
        <div class="absolute inset-0 pf-modal-backdrop" data-sub-close></div>

        <div class="relative w-full max-w-lg pf-modal max-h-[90vh] overflow-hidden flex flex-col">
            <div class="flex items-center justify-between gap-3 px-6 py-4 pf-modal-header pf-modal-gradient-accent shrink-0">
                <div>
                    <h3 class="font-bold text-base">ایجاد زیردسته</h3>
                    <p class="text-xs text-white/80 mt-0.5">
                        دسته والد: <span id="subCatParentName">{{ old('parent_name') }}</span>
                    </p>
                </div>

                <button type="button" data-sub-close class="pf-modal-close" aria-label="بستن">✕</button>
            </div>

            <div class="pf-modal-content p-6 overflow-y-auto">
                <form action="{{ route('dCat.store') }}" method="post" enctype="multipart/form-data"
                    class="flex flex-col gap-4">

                    @csrf

                    <input type="hidden" name="parent_id" id="subCatParentId"
                        value="{{ old('from_sub') ? old('parent_id') : '' }}">

                    <input type="hidden" name="from_sub" value="1">

                    <input type="hidden" name="parent_name" id="subCatParentInput"
                        value="{{ old('parent_name') }}">

                    @if ($errors->any() && old('from_sub'))
                        <div class="text-xs text-red-500">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <label class="text-sm">
                        عنوان زیردسته:
                        <input type="text" name="title" id="subCatTitle"
                            class="pf-input w-full mt-1" required
                            value="{{ old('from_sub') ? old('title') : '' }}">
                    </label>

                    <label class="text-sm">
                        توضیحات:
                        <textarea name="description" id="subCatDesc"
                            class="pf-input w-full mt-1">{{ old('from_sub') ? old('description') : '' }}</textarea>
                    </label>

                    <label class="text-sm">
                        تصویر:
                        <input type="file" name="image" id="subCatImage"
                            accept="image/*" class="pf-input w-full mt-1">
                    </label>
                    <div>
                        <p class="text-sm mb-2">ویژگی‌ها:</p>

                        <div id="subCatAttributes" class="flex flex-col gap-2">
                            @if (old('from_sub'))
                                @foreach (old('attributes', []) as $index => $attribute)
                                    <div class="flex items-center gap-2 attribute-row">
                                        <input type="text"
                                            name="attributes[{{ $index }}][key]"
                                            class="pf-input w-full"
                                            placeholder="مثلاً: رنگ، سایز"
                                            value="{{ $attribute['key'] ?? '' }}">

                                        <button type="button"
                                            class="remove-attribute pf-btn-ghost text-red-500 shrink-0"
                                            title="حذف ویژگی">
                                            ✕
                                        </button>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <button type="button" id="subCatAddAttribute" class="pf-btn-ghost mt-2">
                            + افزودن ویژگی
                        </button>
                    </div>

                    <button type="submit" class="pf-btn-primary">
                        ثبت زیردسته
                    </button>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        const popup = document.getElementById('subCatPopup');
        const attributesBox = document.getElementById('subCatAttributes');

        let attributeIndex = {{ count(old('attributes', [])) }};

        function openSubPopup() {
            popup.classList.remove('invisible', 'opacity-0');
        }

        function closeSubPopup() {
            popup.classList.add('invisible', 'opacity-0');
        }

        document.addEventListener('click', function(event) {
            const button = event.target.closest('[data-action="add-sub"]');

            if (!button) return;

            document.getElementById('subCatParentId').value = button.dataset.id;
            document.getElementById('subCatParentInput').value = button.dataset.title;
            document.getElementById('subCatParentName').textContent = button.dataset.title;

            document.getElementById('subCatTitle').value = '';
            document.getElementById('subCatDesc').value = '';
            document.getElementById('subCatImage').value = '';

            attributesBox.innerHTML = '';
            attributeIndex = 0;

            openSubPopup();
        });

   
        document.getElementById('subCatAddAttribute').addEventListener('click', function() {
            const row = document.createElement('div');
            row.className = 'flex items-center gap-2 attribute-row';

            const input = document.createElement('input');
            input.type = 'text';
            input.name = `attributes[${attributeIndex}][key]`;
            input.className = 'pf-input w-full';
            input.placeholder = 'مثلاً: رنگ، سایز';

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.className = 'pf-btn-ghost text-red-500 shrink-0';
            removeButton.textContent = '✕';
            removeButton.title = 'حذف ویژگی';

            row.appendChild(input);
            row.appendChild(removeButton);

            attributesBox.appendChild(row);

            attributeIndex++;
            input.focus();
        });

        // حذف ویژگی
        attributesBox.addEventListener('click', function(event) {
            const button = event.target.closest('.attribute-row button');

            if (!button) return;

            button.closest('.attribute-row').remove();
        });

        // بستن پاپ‌آپ
        for (const element of popup.querySelectorAll('[data-sub-close]')) {
            element.addEventListener('click', closeSubPopup);
        }

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeSubPopup();
            }
        });

        @if ($errors->any() && old('from_sub'))
            openSubPopup();
        @endif
    })();
</script>