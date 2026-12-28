
@extends('admin.app.dashboard')
@section('title', 'طبابوک | سینگل انتشارات')
@section('content')

    <style>
        :root {
            --metronic-dark: #29251F;
            --metronic-content-bg: #FBF6EF;
            --metronic-form-bg: #FFFFFF;
            --metronic-shadow: #F1EAE0;
            --metronic-border: #E8E2D9;
            --metronic-text-dark: #7B8495;
            --metronic-text-hover: #3A554D;
            --metronic-blue: #4C6B62;
            --metronic-primary-light: #95ADA2;
            --metronic-pink: #EA9CA1;
        }

        /* ===== کارت اصلی ===== */
        .publication-container {
            background: var(--metronic-form-bg);
            border: 1px solid var(--metronic-border);
            border-radius: 24px;
            padding: 24px;
            box-shadow: 0 4px 20px rgba(76,107,98,0.04);
            transition: all 0.3s ease;
        }

        .publication-container:hover {
            box-shadow: 0 8px 40px rgba(76,107,98,0.08);
        }

        /* ===== آیتم‌های اطلاعات ===== */
        .publication-item {
            background: var(--metronic-content-bg);
            border: 1px solid var(--metronic-border);
            border-radius: 14px;
            padding: 16px 20px;
            transition: all 0.3s ease;
            min-width: 120px;
        }

        .publication-item:hover {
            border-color: var(--metronic-primary-light);
            box-shadow: 0 4px 12px rgba(76,107,98,0.08);
            transform: translateY(-2px);
        }

        .publication-item .label {
            color: var(--metronic-text-dark);
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 8px;
        }

        .publication-item .value {
            color: var(--metronic-dark);
            font-size: 15px;
            font-weight: bold;
            line-height: 1.8;
            word-break: break-word;
        }

        /* ===== تصویر لوگو ===== */
        .publication-item .value img {
            width: 90px;
            height: 90px;
            object-fit: contain;
            border-radius: 12px;
            border: 1px solid var(--metronic-border);
            background: #fff;
            padding: 6px;
        }

        /* ===== وضعیت ===== */
        .publication-item .status-active {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #4C6B62;
            background: #EAF0EC;
            border: 1px solid #D6E2DB;
            padding: 5px 13px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: bold;
        }

        .publication-item .status-active::before {
            content: '';
            width: 7px;
            height: 7px;
            background: #4C6B62;
            border-radius: 50%;
        }

        .publication-item .status-inactive {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #8B8175;
            background: #F1EAE0;
            border: 1px solid #E8E2D9;
            padding: 5px 13px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: bold;
        }

        .publication-item .status-inactive::before {
            content: '';
            width: 7px;
            height: 7px;
            background: #B5A99A;
            border-radius: 50%;
        }

        /* ===== دکمه‌ها ===== */
        .publication-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 20px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .publication-action-btn:hover {
            transform: translateY(-2px);
        }

        .publication-action-btn:active {
            transform: translateY(0) scale(0.97);
        }

        .publication-action-btn.view {
            background: #EAF0EC;
            color: #4C6B62;
            border-color: #D6E2DB;
        }

        .publication-action-btn.view:hover {
            background: #4C6B62;
            color: #fff;
            border-color: #4C6B62;
            box-shadow: 0 4px 16px rgba(76,107,98,0.2);
        }

        .publication-action-btn.edit {
            background: #4C6B62;
            color: #fff;
            border-color: #4C6B62;
            box-shadow: 0 4px 16px rgba(76,107,98,0.15);
        }

        .publication-action-btn.edit:hover {
            background: #3A554D;
            border-color: #3A554D;
            box-shadow: 0 8px 24px rgba(76,107,98,0.25);
        }

        .publication-action-btn.delete {
            background: #FFF0F0;
            color: #B65D65;
            border-color: #F2D6D8;
        }

        .publication-action-btn.delete:hover {
            background: #EA9CA1;
            color: #fff;
            border-color: #EA9CA1;
            box-shadow: 0 8px 24px rgba(234,156,161,0.25);
        }

        /* ===== بخش اطلاعات ===== */
        .publication-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .publication-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            padding-top: 20px;
            border-top: 2px solid var(--metronic-border);
        }

        /* ===== ریسپانسیو ===== */
        @media (max-width: 768px) {
            .publication-container {
                padding: 16px;
            }

            .publication-item {
                padding: 12px 16px;
                min-width: 100px;
            }

            .publication-item .value {
                font-size: 13px;
            }

            .publication-action-btn {
                padding: 8px 16px;
                font-size: 12px;
            }
        }

        @media (max-width: 480px) {
            .publication-container {
                padding: 12px;
                border-radius: 18px;
            }

            .publication-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .publication-item {
                padding: 10px 12px;
                min-width: 0;
            }

            .publication-item .value {
                font-size: 12px;
            }

            .publication-item .value img {
                width: 70px;
                height: 70px;
            }

            .publication-action-btn {
                padding: 8px 12px;
                font-size: 11px;
            }
        }

        /* ===== حالت تاریک ===== */
        .dark .publication-container {
            background: #29251F;
            border-color: #514B43;
        }

        .dark .publication-item {
            background: #34332F;
            border-color: #514B43;
        }

        .dark .publication-item .label {
            color: #AAA196;
        }

        .dark .publication-item .value {
            color: #F5F0E8;
        }

        .dark .publication-item .status-active {
            background: #34483F;
            color: #C5D8CC;
            border-color: #526A5D;
        }

        .dark .publication-item .status-active::before {
            background: #95ADA2;
        }

        .dark .publication-item .status-inactive {
            background: #46413A;
            color: #D0C6B9;
            border-color: #62594E;
        }

        .dark .publication-item .status-inactive::before {
            background: #B5A99A;
        }

        .dark .publication-item .value img {
            background: #fff;
            border-color: #514B43;
        }

        .dark .publication-actions {
            border-top-color: #514B43;
        }

        .dark .publication-action-btn.view {
            background: #34483F;
            color: #C5D8CC;
            border-color: #526A5D;
        }

        .dark .publication-action-btn.view:hover {
            background: #4C6B62;
            color: #fff;
        }

        .dark .publication-action-btn.edit {
            background: #4C6B62;
            color: #fff;
        }

        .dark .publication-action-btn.edit:hover {
            background: #3A554D;
        }

        .dark .publication-action-btn.delete {
            background: #4B3537;
            color: #F0B5B9;
            border-color: #69464A;
        }

        .dark .publication-action-btn.delete:hover {
            background: #B65D65;
            color: #fff;
        }
    </style>

    <div class="flex flex-col gap-4 py-6 px-4">
        <div class="publication-container">
            <div class="publication-grid">

                <div class="publication-item">
                    <span class="label">عنوان</span>
                    <span class="value">{{ $publication->title }}</span>
                </div>

                <div class="publication-item">
                    <span class="label">لوگو</span>
                    <span class="value">
                    <img src="{{ asset('storage/'.$publication->logo_path) }}" alt="{{ $publication->title }}">
                </span>
                </div>

                <div class="publication-item">
                    <span class="label">توضیحات</span>
                    <span class="value">{{ $publication->description }}</span>
                </div>

{{--                <div class="publication-item">--}}
{{--                    <span class="label">نمایش در خانه</span>--}}
{{--                    <span class="value">--}}
{{--                    @if($publication->show_in_home != 0)--}}
{{--                            <span class="status-active">فعال</span>--}}
{{--                        @else--}}
{{--                            <span class="status-inactive">غیرفعال</span>--}}
{{--                        @endif--}}
{{--                </span>--}}
{{--                </div>--}}

                <div class="publication-item">
                    <span class="label">وضعیت</span>
                    <span class="value">
                    @if($publication->is_active != 0)
                            <span class="status-active">فعال</span>
                        @else
                            <span class="status-inactive">غیرفعال</span>
                        @endif
                </span>
                </div>

            </div>

            <div class="publication-actions">
                <a href="{{ route('publication.edit',['publication'=>$publication->id]) }}" class="publication-action-btn edit">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    ویرایش
                </a>

                <a href="{{ route('publication.delete',['publication'=>$publication->id]) }}" class="publication-action-btn delete" onclick="return confirm('آیا از حذف انتشارات «{{ $publication->title }}» مطمئن هستید؟')">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 6h18"/>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                    </svg>
                    حذف
                </a>
            </div>
        </div>
    </div>

@endsection
