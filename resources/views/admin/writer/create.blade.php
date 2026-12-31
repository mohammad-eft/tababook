
@extends('admin.app.dashboard')
@section('title', 'طبابوک | ایجاد نویسنده')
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
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.5">
                            <path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/>
                            <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                            <path d="M19 8h3m-1.5-1.5v3"/>
                        </svg>
                    </span>
                    ایجاد نویسنده جدید
                </h2>
              
            </div>

            <!-- فرم -->
            <form action="{{ route('writer.store') }}" method="POST"
                  id="form" class="vafadar-form-body p-6"
                  enctype="multipart/form-data">
                @csrf

                <div class="vafadar-form-grid grid grid-cols-2 gap-6">

                    <!-- نام نویسنده -->
                    <div>
                        <label class="vafadar-label" for="fullName">نام نویسنده <span class="text-red-500">*</span></label>
                        <input
                            type="text"
                            id="fullName"
                            name="fullName"
                            required
                            value="{{ old('fullName') }}"
                            placeholder="نام نویسنده را وارد کنید"
                            class="vafadar-input">

                        @error('fullName')
                            <span class="vafadar-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- تصویر نویسنده -->
                    <div>
                        <label class="vafadar-label" for="image">
                            تصویر نویسنده
                        </label>

                        <label for="image" class="vafadar-image-upload">
                            <div class="vafadar-upload-content" id="uploadContent">
                                <span class="vafadar-upload-icon">
                                    <svg class="w-6 h-6" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor"
                                         stroke-width="1.8">
                                        <rect x="3" y="3" width="18" height="18" rx="3"/>
                                        <circle cx="8.5" cy="8.5" r="1.5"/>
                                        <path d="m21 15-5-5L5 21"/>
                                    </svg>
                                </span>
                                <span class="text-sm font-bold text-[#4C6B62]">
                                    انتخاب تصویر نویسنده
                                </span>
                                <span class="text-xs text-[#7B8495]">
                                    برای بارگذاری تصویر کلیک کنید
                                </span>
                            </div>

                            <img id="imagePreview" alt="پیش‌نمایش تصویر نویسنده">
                        </label>

                        <input
                            type="file"
                            id="image"
                            name="image"
                            accept="image/*"
                            class="hidden">

                        @error('image')
                            <span class="vafadar-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- درباره نویسنده -->
                    <div class="col-span-2">
                        <label class="vafadar-label" for="editor">
                            درباره نویسنده
                        </label>

                        
                        <textarea name="bio" id="editor" rows="5"placeholder="درباره نویسنده، سوابق، فعالیت‌ها و آثار او بنویسید...">{!! old('bio') !!}</textarea>

                        @error('bio')
                            <span class="vafadar-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <!-- فوتر -->
                <div class="vafadar-form-footer flex items-center justify-end mt-6 pt-6 border-t border-[#E8E2D9]">
                    <button type="submit" class="vafadar-btn">
                        <span>ثبت نویسنده</span>
                        <svg class="w-4 h-4" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2.5">
                            <path d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>

                </div>

            </form>
        </div>
    </div>

    <script>
        document.getElementById('image').addEventListener('change', function(event) {
            const file = event.target.files[0];

            if (file) {
                const preview = document.getElementById('imagePreview');
                const content = document.getElementById('uploadContent');

                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
                content.style.display = 'none';
            }
        });
    </script>
    <script src="{{ asset('js/writer.js') }}"></script>
@endsection

