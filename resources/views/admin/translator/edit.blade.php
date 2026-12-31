@extends('admin.app.dashboard')
@section('title')
    طبابوک | ویرایش {{ $translator->fullName }}
@endsection
@section('content')
    <style>
        :root {
            --metronic-primary: #4C6B62;
            --metronic-primary-dark: #3A554D;
            --metronic-primary-light: #95ADA2;
            --metronic-bg-content: #FBF6EF;
            --metronic-bg-form: #FFFFFF;
            --metronic-border: #E8E2D9;
            --metronic-text: #7B8495;
            --metronic-danger: #dc2626;

            --shadow-sm: 0 2px 8px rgba(76, 107, 98, 0.06);
            --shadow-md: 0 4px 20px rgba(76, 107, 98, 0.10);
        }

        .vafadar-form-card {
            background: var(--metronic-bg-form);
            border: 1px solid var(--metronic-border);
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .vafadar-form-card:hover {
            box-shadow: var(--shadow-md);
        }

        .vafadar-form-header {
            background: linear-gradient(135deg, #FBF6EF, #F1EAE0);
            border-bottom: 2px solid var(--metronic-border);
            padding: 18px 28px;
            border-radius: 20px 20px 0 0;
        }

        .vafadar-form-header h2 {
            color: #4C6B62;
            font-size: 20px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .vafadar-form-header .header-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #4C6B62, #3A554D);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            box-shadow: 0 4px 12px rgba(76, 107, 98, 0.22);
        }

        .vafadar-label {
            color: #4C6B62;
            font-size: 12px;
            font-weight: bold;
            display: block;
            margin-bottom: 7px;
            padding-right: 4px;
        }

        .vafadar-input {
            width: 100%;
            padding: 12px 16px;
            background: #FBF6EF;
            border: 1.5px solid var(--metronic-border);
            border-radius: 12px;
            color: #29251F;
            font-size: 13px;
            transition: all 0.3s ease;
            outline: none;
        }

        .vafadar-input::placeholder {
            color: #9A9CAE;
            font-size: 12px;
        }

        .vafadar-input:hover {
            border-color: var(--metronic-primary-light);
        }

        .vafadar-input:focus {
            border-color: var(--metronic-primary);
            box-shadow: 0 0 0 4px rgba(76, 107, 98, 0.09);
            background: #FFFFFF;
        }

        .vafadar-image-upload {
            min-height: 150px;
            border: 1.5px dashed #95ADA2;
            border-radius: 14px;
            background: #FBF6EF;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
        }

        .vafadar-image-upload:hover {
            border-color: #4C6B62;
            background: #F8F5EF;
        }

        .vafadar-image-upload img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            display: none;
        }

        .vafadar-upload-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 20px;
        }

        .vafadar-upload-icon {
            width: 42px;
            height: 42px;
            background: #E8E2D9;
            color: #4C6B62;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .vafadar-btn {
            padding: 12px 32px;
            background: linear-gradient(135deg, #4C6B62, #3A554D);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 16px rgba(76, 107, 98, 0.17);
        }

        .vafadar-btn:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #3A554D, #30483F);
            box-shadow: 0 8px 24px rgba(76, 107, 98, 0.25);
        }

        .vafadar-error {
            color: var(--metronic-danger);
            font-size: 12px;
            margin-top: 4px;
            display: block;
            padding-right: 4px;
        }

        @media (max-width: 768px) {
            .vafadar-form-grid {
                grid-template-columns: 1fr !important;
                gap: 16px !important;
            }

            .vafadar-form-header h2 {
                font-size: 17px;
            }

            .vafadar-btn {
                width: 100%;
                justify-content: center;
                font-size: 13px;
            }

            .vafadar-form-footer {
                flex-direction: column;
                align-items: stretch !important;
                gap: 12px !important;
            }
        }

        @media (max-width: 480px) {
            .vafadar-form-header {
                padding: 14px 16px;
            }

            .vafadar-form-body {
                padding: 16px !important;
            }

            .vafadar-input {
                padding: 10px 14px;
                font-size: 12px;
            }
        }
    </style>

    @if (session('success'))
        <div
            class="modal py-5 px-8 rounded-lg shadow-lg bg-slate-100 fixed top-10 right-10 z-5 flex justify-center items-center transition-all duration-300">
            <span class="font-bold text-sm text-slate-500"> {{ session('success') }} </span>
        </div>
    @endif

    <div class="w-full flex justify-center py-6">
        <div class="w-full max-w-4xl vafadar-form-card">

            <!-- هدر -->
            <div class="vafadar-form-header">
                <h2>
                    <span class="header-icon">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8z" />
                            <path d="M4 21v-2a8 8 0 0 1 16 0v2" />
                            <path d="M19 8h3m-1.5-1.5v3" />
                        </svg>
                    </span>
                    ایجاد مترجم جدید
                </h2>

            </div>

            <!-- فرم -->
            <form action="{{ route('translator.update', $translator->id) }}" method="POST" id="form"
                class="vafadar-form-body p-6" enctype="multipart/form-data">
                @csrf

                <div class="vafadar-form-grid grid grid-cols-2 gap-6">

                    <!-- نام مترجم -->
                    <div>
                        <label class="vafadar-label" for="fullName">نام مترجم <span class="text-red-500">*</span></label>
                        <input type="text" id="fullName" name="fullName" required
                            value="{{ old('fullName', $translator->fullName) }}" placeholder="نام مترجم را وارد کنید"
                            class="vafadar-input">

                        @error('fullName')
                            <span class="vafadar-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>

                        <label class="vafadar-label" for="image">
                            تصویر مترجم
                        </label>

                        <div class="relative">

                            {{-- محل نمایش تصویر --}}
                            <label for="image" id="imageUploadBox"
                                class="relative flex flex-col items-center justify-center w-full min-h-[190px] rounded-2xl border-2 border-dashed border-[#95ADA2] bg-[#FBF6EF] overflow-hidden cursor-pointer transition-all duration-300 hover:border-[#4C6B62] hover:bg-[#F8F5EF] group">

                                {{-- تصویر فعلی یا تصویر انتخاب‌شده --}}
                                <img id="imagePreview"
                                    src="{{ $translator->image ? asset('storage/' . $translator->image) : asset('assets/img/defaultPicture.jpg') }}"
                                    alt="{{ $translator->fullName }}"
                                    class="w-32 h-32 object-cover rounded-2xl border-4 border-white shadow-md transition-all duration-300">

                                {{-- لایه تغییر تصویر --}}
                                <div
                                    class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition-all duration-300 flex items-center justify-center">

                                    <div
                                        class="opacity-0 group-hover:opacity-100 transition-all duration-300 flex flex-col items-center gap-2">

                                        <div
                                            class="w-11 h-11 rounded-xl bg-white/90 flex items-center justify-center text-[#4C6B62]">

                                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.8">
                                                <path d="M12 16V4" />
                                                <path d="m7 9 5-5 5 5" />
                                                <path d="M5 14v5a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-5" />
                                            </svg>

                                        </div>

                                        <span class="text-white text-xs font-bold">
                                            تغییر تصویر
                                        </span>

                                    </div>

                                </div>

                            </label>

                            {{-- ورودی فایل --}}
                            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                                class="hidden">

                        </div>

                        {{-- توضیحات --}}
                        <div class="flex items-center justify-between gap-2 mt-3">

                            <div class="flex items-center gap-2">

                                <svg class="w-4 h-4 text-[#95ADA2]" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M12 16v-4" />
                                    <path d="M12 8h.01" />
                                </svg>

                                <span class="text-[11px] text-[#7B8495]">
                                    برای تغییر تصویر روی آن کلیک کنید.
                                </span>

                            </div>

                            <span class="text-[10px] text-[#9A9CAE]">
                                حداکثر ۲ مگابایت
                            </span>

                        </div>

                        {{-- خطای اعتبارسنجی --}}
                        @error('image')
                            <span class="vafadar-error">{{ $message }}</span>
                        @enderror

                        {{-- نام تصویر انتخاب‌شده --}}
                        <p id="imageFileName" class="hidden text-xs text-[#4C6B62] font-semibold mt-2">
                        </p>

                    </div>

                    <!-- درباره مترجم -->
                    <div class="col-span-2">
                        <label class="vafadar-label" for="editor">
                            درباره مترجم
                        </label>


                        <textarea name="bio" id="editor"
                            rows="5"placeholder="درباره مترجم، سوابق، فعالیت‌ها و آثار او بنویسید...">{!! old('bio', $translator->bio) !!}</textarea>

                        @error('bio')
                            <span class="vafadar-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <!-- فوتر -->
                <div class="vafadar-form-footer flex items-center justify-end mt-6 pt-6 border-t border-[#E8E2D9]">
                    <button type="submit" class="vafadar-btn">
                        <span>ثبت مترجم</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M5 13l4 4L19 7" />
                        </svg>
                    </button>

                </div>

            </form>
        </div>
    </div>

    <script>
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('imagePreview');
        const imageFileName = document.getElementById('imageFileName');

        let currentImageUrl = imagePreview.src;

        imageInput.addEventListener('change', function (event) {

            const file = event.target.files[0];

            if (!file) {
                return;
            }

            // بررسی نوع تصویر
            if (!file.type.startsWith('image/')) {

                alert('لطفاً یک فایل تصویری انتخاب کنید.');

                imageInput.value = '';

                return;
            }

            // بررسی حجم تصویر
            if (file.size > 2 * 1024 * 1024) {

                alert('حجم تصویر نباید بیشتر از ۲ مگابایت باشد.');

                imageInput.value = '';

                return;
            }

            // آزادسازی آدرس تصویر قبلی انتخاب‌شده
            if (imagePreview.dataset.objectUrl) {
                URL.revokeObjectURL(imagePreview.dataset.objectUrl);
            }

            // ایجاد پیش‌نمایش تصویر جدید
            const imageUrl = URL.createObjectURL(file);

            imagePreview.src = imageUrl;

            imagePreview.dataset.objectUrl = imageUrl;

            // نمایش نام فایل
            imageFileName.textContent = 'تصویر انتخاب‌شده: ' + file.name;

            imageFileName.classList.remove('hidden');

        });
    </script>
    <script src="{{ asset('js/writer.js') }}"></script>
@endsection
