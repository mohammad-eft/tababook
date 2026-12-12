@extends('admin.app.dashboard')
@section('title', 'طبابوک | لیست انتشارات')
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
        .vafadar-table-card {
            background: var(--metronic-form-bg);
            border: 1px solid var(--metronic-border);
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(76,107,98,0.04);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .vafadar-table-card:hover {
            box-shadow: 0 8px 40px rgba(76,107,98,0.08);
        }

        .dark .vafadar-table-card {
            background: var(--metronic-dark);
            border-color: var(--metronic-border);
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        /* ===== هدر جدول ===== */
        .vafadar-table-header {
            background: var(--metronic-content-bg);
            border-bottom: 2px solid var(--metronic-border);
        }

        .dark .vafadar-table-header {
            background: #34332F;
            border-bottom-color: var(--metronic-border);
        }

        .vafadar-table-header th {
            color: var(--metronic-text-dark);
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 16px 20px;
            text-align: right;
        }

        .dark .vafadar-table-header th {
            color: #C5C0B8;
        }

        /* ===== ردیف‌ها ===== */
        .vafadar-table-row {
            border-bottom: 1px solid var(--metronic-border);
            transition: all 0.3s ease;
        }

        .vafadar-table-row:last-child {
            border-bottom: none;
        }

        .vafadar-table-row:hover {
            background: #FBF9F5;
        }

        .dark .vafadar-table-row {
            border-bottom-color: var(--metronic-border);
        }

        .dark .vafadar-table-row:hover {
            background: #34332F;
        }

        .vafadar-table-row td {
            padding: 14px 16px;
            color: var(--metronic-dark);
            font-size: 14px;
            vertical-align: middle;
        }

        .dark .vafadar-table-row td {
            color: #F5F0E8;
        }

        /* ===== بج انتشارات ===== */
        .vafadar-publication-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: bold;
            background: #EAF0EC;
            color: #4C6B62;
            border: 1px solid #D6E2DB;
        }

        .dark .vafadar-publication-badge {
            background: #34483F;
            color: #C5D8CC;
            border-color: #526A5D;
        }

        .vafadar-thumb {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px solid var(--metronic-border);
            transition: all 0.3s ease;
        }

        .vafadar-thumb:hover {
            transform: scale(1.1);
            border-color: var(--metronic-primary-light);
            box-shadow: 0 4px 12px rgba(76,107,98,0.15);
        }

        .vafadar-thumb-placeholder {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--metronic-shadow);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            border: 2px solid var(--metronic-border);
        }

        /* ===== وضعیت ===== */
        .vafadar-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 14px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: bold;
        }

        .vafadar-status.active {
            background: #E5F0E9;
            color: #3F6B50;
        }

        .vafadar-status.inactive {
            background: #F1EAE0;
            color: #8B8175;
        }

        .dark .vafadar-status.active {
            background: #34483F;
            color: #B9D8C1;
        }

        .dark .vafadar-status.inactive {
            background: #46413A;
            color: #D0C6B9;
        }

        .vafadar-status .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            display: inline-block;
        }

        .vafadar-status.active .dot {
            background: #4C6B62;
            animation: pulse-dot 2s infinite;
        }

        .vafadar-status.inactive .dot {
            background: #B5A99A;
        }

        @keyframes pulse-dot {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.3;
                transform: scale(0.8);
            }
        }

        /* ===== دکمه‌های اکشن ===== */
        .vafadar-action-group {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .vafadar-action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 7px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: bold;
            transition: all 0.3s ease;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .vafadar-action-btn:hover {
            transform: translateY(-2px);
        }

        .vafadar-action-btn:active {
            transform: translateY(0) scale(0.95);
        }

        .vafadar-action-btn.view {
            color: #4C6B62;
            background: #EAF0EC;
            border-color: #D6E2DB;
        }

        .vafadar-action-btn.view:hover {
            background: #4C6B62;
            color: #fff;
            border-color: #4C6B62;
            box-shadow: 0 4px 16px rgba(76,107,98,0.2);
        }

        .vafadar-action-btn.edit {
            color: #fff;
            background: #4C6B62;
            border-color: #4C6B62;
        }

        .vafadar-action-btn.edit:hover {
            background: #3A554D;
            border-color: #3A554D;
            color: #fff;
            box-shadow: 0 4px 16px rgba(76,107,98,0.25);
        }

        .vafadar-action-btn.delete {
            color: #B65D65;
            background: #FFF0F0;
            border-color: #F2D6D8;
        }

        .vafadar-action-btn.delete:hover {
            background: #EA9CA1;
            border-color: #EA9CA1;
            color: #fff;
            box-shadow: 0 4px 16px rgba(234,156,161,0.25);
        }

        .dark .vafadar-action-btn.view {
            color: #C5D8CC;
            background: #34483F;
            border-color: #526A5D;
        }

        .dark .vafadar-action-btn.view:hover {
            background: #4C6B62;
            color: #fff;
        }

        .dark .vafadar-action-btn.edit {
            color: #fff;
            background: #4C6B62;
            border-color: #4C6B62;
        }

        .dark .vafadar-action-btn.edit:hover {
            background: #3A554D;
        }

        .dark .vafadar-action-btn.delete {
            color: #F0B5B9;
            background: #4B3537;
            border-color: #69464A;
        }

        .dark .vafadar-action-btn.delete:hover {
            background: #B65D65;
            color: #fff;
        }

        /* ===== شمارنده ===== */
        .vafadar-counter {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #EAF0EC;
            color: #4C6B62;
            font-size: 13px;
            font-weight: bold;
            padding: 6px 16px;
            border-radius: 50px;
            border: 1px solid #D6E2DB;
        }

        .dark .vafadar-counter {
            background: #34483F;
            color: #C5D8CC;
            border-color: #526A5D;
        }

        /* ===== سرچ ===== */
        .vafadar-search {
            background: #FBF6EF;
            border: 1px solid var(--metronic-border);
            border-radius: 12px;
            padding: 10px 16px 10px 44px;
            color: var(--metronic-dark);
            font-size: 14px;
            transition: all 0.3s ease;
            width: 100%;
            max-width: 300px;
            outline: none;
        }

        .vafadar-search::placeholder {
            color: var(--metronic-text-dark);
        }

        .vafadar-search:focus {
            border-color: #4C6B62;
            box-shadow: 0 0 0 4px rgba(76,107,98,0.09);
            background: #fff;
        }

        .dark .vafadar-search {
            background: #34332F;
            border-color: #514B43;
            color: #F5F0E8;
        }

        .dark .vafadar-search::placeholder {
            color: #AAA196;
        }

        .dark .vafadar-search:focus {
            border-color: #95ADA2;
            box-shadow: 0 0 0 4px rgba(149,173,162,0.12);
            background: #29251F;
        }

        .vafadar-search-wrap {
            position: relative;
        }

        .vafadar-search-wrap .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--metronic-text-dark);
        }

        .dark .vafadar-search-wrap .search-icon {
            color: #AAA196;
        }

        /* ===== اسکرول ===== */
        .vafadar-table-wrap {
            overflow-x: auto;
        }

        .vafadar-table-wrap::-webkit-scrollbar {
            height: 4px;
        }

        .vafadar-table-wrap::-webkit-scrollbar-track {
            background: transparent;
        }

        .vafadar-table-wrap::-webkit-scrollbar-thumb {
            background: #95ADA2;
            border-radius: 10px;
        }

        /* ===== خالی ===== */
        .vafadar-empty {
            padding: 60px 20px;
            text-align: center;
        }

        .vafadar-empty svg {
            width: 64px;
            height: 64px;
            stroke: #95ADA2;
            margin: 0 auto 16px;
        }

        .vafadar-empty h3 {
            color: var(--metronic-dark);
            font-size: 18px;
            font-weight: bold;
        }

        .dark .vafadar-empty h3 {
            color: #F5F0E8;
        }

        .vafadar-empty p {
            color: var(--metronic-text-dark);
            font-size: 14px;
            margin-top: 4px;
        }

        /* ===== دکمه اضافه کردن ===== */
        .vafadar-add-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #4C6B62;
            color: #fff;
            border-radius: 12px;
            font-weight: bold;
            font-size: 14px;
            transition: all 0.3s ease;
            text-decoration: none;
            border: none;
            box-shadow: 0 4px 16px rgba(76,107,98,0.15);
        }

        .vafadar-add-btn:hover {
            transform: translateY(-2px);
            background: #3A554D;
            box-shadow: 0 8px 24px rgba(76,107,98,0.25);
            color: #fff;
        }

        .vafadar-add-btn:active {
            transform: translateY(0) scale(0.97);
        }

        /* ===== ریسپانسیو ===== */
        @media (max-width: 768px) {
            .vafadar-table-row td {
                padding: 10px 12px;
                font-size: 13px;
            }

            .vafadar-table-header th {
                padding: 10px 12px;
                font-size: 10px;
            }

            .vafadar-action-btn {
                padding: 5px 10px;
                font-size: 11px;
            }

            .vafadar-action-btn span {
                display: none;
            }

            .vafadar-search {
                max-width: 100%;
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            .vafadar-table-row td {
                padding: 8px 8px;
                font-size: 12px;
            }

            .vafadar-table-header th {
                padding: 8px 8px;
                font-size: 9px;
            }

            .vafadar-action-btn {
                padding: 4px 7px;
                font-size: 10px;
            }

            .vafadar-counter {
                font-size: 11px;
                padding: 4px 10px;
            }
        }
    </style>

    <div class="w-full">

        <!-- ===== هدر لیست ===== -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-xl font-bold" style="color: var(--metronic-dark);">لیست انتشارات</h2>
                <p class="text-sm mt-1" style="color: var(--metronic-text-dark);">مدیریت انتشارات محصولات</p>
            </div>

            <div class="flex items-center gap-3 flex-wrap">
                <a href="{{ route('publication.create') }}" class="vafadar-add-btn">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    انتشارات جدید
                </a>
            </div>
        </div>

        <!-- ===== کارت جدول ===== -->
        <div class="vafadar-table-card">

            <!-- ===== نوار جستجو ===== -->
            <div class="p-4 border-b" style="border-color: var(--metronic-border);">
                <div class="vafadar-search-wrap">
                    <svg class="search-icon w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="M21 21l-4.35-4.35"/>
                    </svg>
                    <input type="text" id="searchBrand" placeholder="جستجوی انتشارات..." class="vafadar-search">
                </div>
            </div>

            <!-- ===== جدول ===== -->
            <div class="vafadar-table-wrap">
                <table class="w-full" id="brandTable">
                    <thead class="vafadar-table-header">
                    <tr>
                        <th style="width: 50px;">ردیف</th>
                        <th class="hidden md:table-cell">لوگو</th>
                        <th>عنوان</th>
                        <th class="hidden lg:table-cell">توضیحات</th>
{{--                        <th class="hidden sm:table-cell">نمایش در خانه</th>--}}
                        <th class="hidden sm:table-cell">وضعیت</th>
                        <th class="!text-center">عملیات</th>
                    </tr>
                    </thead>

                    <tbody id="brandTableBody">
                    @forelse($publications as $publication)
                        <tr class="vafadar-table-row" data-id="{{ $publication->id }}" data-title="{{ $publication->title }}" data-slug="{{ $publication->slug }}">
                            <td>
                                <span class="vafadar-publication-badge">{{ $publication->id }}</span>
                            </td>

                            <td class="hidden md:table-cell">
                                @if($publication->logo_path)
                                    <img class="vafadar-thumb sm:min-w-14 min-w-10 sm:min-h-14 min-h-10 sm:max-w-20 max-w-15 sm:max-h-20 max-h-15" src="{{ asset('storage/'.$publication->logo_path) }}" alt="{{ $publication->title }}">
                                @else
                                    <img class="vafadar-thumb sm:min-w-14 min-w-10 sm:min-h-14 min-h-10 sm:max-w-20 max-w-15 sm:max-h-20 max-h-15" src="{{ asset('assets/img/defaultPicture.jpg') }}" alt="{{ $publication->title }}">
                                @endif
                            </td>

                            <td>
                                <span class="font-bold" style="color: var(--metronic-dark);">{{ $publication->title }}</span>
                                <div class="text-xs lg:hidden" style="color: var(--metronic-text-dark);">{{ $publication->slug }}</div>
                            </td>

                            <td class="hidden lg:table-cell">
                                @if($publication->description)
                                    <span class="text-sm" style="color: var(--metronic-text-dark);">{{ Str::limit($publication->description, 30) }}</span>
                                @else
                                    <span class="text-xs" style="color: var(--metronic-text-dark);">—</span>
                                @endif
                            </td>

{{--                            <td class="hidden sm:table-cell text-center">--}}
{{--                            <span class="vafadar-status {{ $publication->show_in_home != 0 ? 'active' : 'inactive' }}">--}}
{{--                                <span class="dot"></span>--}}
{{--                                {{ $publication->show_in_home != 0 ? 'فعال' : 'غیرفعال' }}--}}
{{--                            </span>--}}
{{--                            </td>--}}

                            <td class="hidden sm:table-cell">
                            <span class="vafadar-status {{ $publication->is_active != 0 ? 'active' : 'inactive' }}">
                                <span class="dot"></span>
                                {{ $publication->is_active != 0 ? 'فعال' : 'غیرفعال' }}
                            </span>
                            </td>

                            <td>
                                <div class="vafadar-action-group justify-center">
                                    @can('access',['publication'])
                                        <a href="{{ route('publication.single',['publication'=>$publication->id]) }}" class="vafadar-action-btn view" title="مشاهده انتشارات">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>
                                            <span class="hidden sm:inline">مشاهده</span>
                                        </a>
                                    @endcan

                                    @can('access',['publication'])
                                        <a href="{{ route('publication.edit',['publication'=>$publication->id]) }}" class="vafadar-action-btn edit" title="ویرایش انتشارات">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                            </svg>
                                            <span class="hidden sm:inline">ویرایش</span>
                                        </a>
                                    @endcan

                                    @can('access',['publication'])
                                        <a href="{{ route('publication.delete',['publication'=>$publication->id]) }}" class="vafadar-action-btn delete" title="حذف انتشارات" onclick="return confirm('آیا از حذف انتشارات «{{ $publication->title }}» مطمئن هستید؟')">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M3 6h18"/>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                            </svg>
                                            <span class="hidden sm:inline">حذف</span>
                                        </a>
                                    @endcan
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="vafadar-empty">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                        <path d="M4 7h16M4 12h16M4 17h10"/>
                                        <rect x="2" y="3" width="20" height="18" rx="2"/>
                                    </svg>
                                    <h3>هیچ انتشاراتی یافت نشد</h3>
                                    <p>برای شروع، روی دکمه «انتشارات جدید» کلیک کنید</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- ===== فوتر جدول ===== -->
            <div class="vafadar-table-header px-4 py-3 border-t" style="border-color: var(--metronic-border);">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-xs" style="color: var(--metronic-text-dark);">
                <span>
                    تعداد کل:
                    <strong style="color: var(--metronic-dark);">{{ count($publications) }}</strong>
                    انتشارات
                </span>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchBrand');
            const table = document.getElementById('brandTable');
            const rows = table.querySelectorAll('tbody tr');

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const query = this.value.toLowerCase().trim();

                    rows.forEach(row => {
                        const title = row.getAttribute('data-title')?.toLowerCase() || '';
                        const slug = row.getAttribute('data-slug')?.toLowerCase() || '';
                        const id = row.getAttribute('data-id') || '';

                        const match = title.includes(query) || slug.includes(query) || id.includes(query);
                        row.style.display = match ? '' : 'none';
                    });
                });
            }
        });
    </script>

@endsection