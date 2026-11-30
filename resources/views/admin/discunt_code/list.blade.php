@extends('admin.app.dashboard')


@section('title','لیست کد تخفیف ها')
@section('content')

<style>
    /* ===== پالت رنگی طبابوک ===== */
    :root {
        --tababook-primary: #4C6B62;
        --tababook-primary-dark: #3B554D;
        --tababook-primary-light: #95ADA2;
        --tababook-content-bg: #FBF6EF;
        --tababook-form-bg: #FFFFFF;
        --tababook-soft: #F5EFE6;
        --tababook-border: #E9E2D9;
        --tababook-border-soft: #F0EAE2;
        --tababook-text-dark: #344B43;
        --tababook-text-muted: #87978F;
        --tababook-accent: #EA9CA1;
        --tababook-accent-soft: #F5E8E6;
        --tababook-danger: #D96F7D;
        --tababook-danger-soft: #FBEAEC;
        --tababook-sage-soft: #EDF3EF;
        --tababook-sage-border: #D5E2D9;
    }

    /* ===== کارت اصلی ===== */
    .vafadar-table-card {
        background: var(--tababook-form-bg);
        border: 1px solid var(--tababook-border);
        border-radius: 20px;
        box-shadow: 0 5px 22px rgba(76,107,98,0.07);
        transition: all 0.3s ease;
        overflow: hidden;
    }
    .vafadar-table-card:hover {
        box-shadow: 0 8px 30px rgba(76,107,98,0.10);
    }
    .dark .vafadar-table-card {
        background: #2A3B34;
        border-color: var(--tababook-border);
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }
    .dark .vafadar-table-card:hover {
        box-shadow: 0 8px 40px rgba(0,0,0,0.4);
    }

    /* ===== هدر جدول ===== */
    .vafadar-table-header {
        background: var(--tababook-soft);
        border-bottom: 2px solid var(--tababook-border);
    }
    .dark .vafadar-table-header {
        background: rgba(255,255,255,0.04);
        border-bottom-color: var(--tababook-border);
    }

    .vafadar-table-header th {
        color: var(--tababook-text-muted);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 16px 20px;
        text-align: right;
        white-space: nowrap;
    }
    .dark .vafadar-table-header th {
        color: var(--tababook-primary-light);
    }

    /* ===== ردیف‌ها ===== */
    .vafadar-table-row {
        border-bottom: 1px solid var(--tababook-border-soft);
        transition: all 0.3s ease;
    }
    .vafadar-table-row:hover {
        background: var(--tababook-content-bg);
        transform: translateX(-4px);
    }
    .vafadar-table-row:last-child {
        border-bottom: none;
    }
    .dark .vafadar-table-row {
        border-bottom-color: rgba(255,255,255,0.06);
    }
    .dark .vafadar-table-row:hover {
        background: rgba(255,255,255,0.04);
    }

    .vafadar-table-row td {
        padding: 14px 16px;
        color: var(--tababook-text-dark);
        font-size: 14px;
        vertical-align: middle;
    }
    .dark .vafadar-table-row td {
        color: #E3EDE8;
    }

    /* ===== بج کد تخفیف ===== */
    .vafadar-code-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        background: var(--tababook-soft);
        color: var(--tababook-text-dark);
        border: 1px solid var(--tababook-border);
    }
    .dark .vafadar-code-badge {
        background: rgba(255,255,255,0.06);
        color: var(--tababook-primary-light);
        border-color: rgba(255,255,255,0.08);
    }

    /* ===== وضعیت ===== */
    .vafadar-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }
    .vafadar-status.active {
        background: var(--tababook-sage-soft);
        color: var(--tababook-primary);
        border: 1px solid var(--tababook-sage-border);
    }
    .vafadar-status.inactive {
        background: var(--tababook-soft);
        color: var(--tababook-text-muted);
        border: 1px solid var(--tababook-border);
    }
    .dark .vafadar-status.active {
        background: rgba(76, 107, 98, 0.25);
        color: #C8DBD1;
        border-color: rgba(149, 173, 162, 0.3);
    }
    .dark .vafadar-status.inactive {
        background: rgba(255,255,255,0.06);
        color: var(--tababook-primary-light);
        border-color: rgba(255,255,255,0.08);
    }

    .vafadar-status .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
    }
    .vafadar-status.active .dot {
        background: var(--tababook-primary);
        animation: pulse-dot 2s infinite;
    }
    .vafadar-status.inactive .dot {
        background: var(--tababook-text-muted);
    }
    .dark .vafadar-status.active .dot {
        background: #C8DBD1;
    }
    .dark .vafadar-status.inactive .dot {
        background: var(--tababook-primary-light);
    }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.3; transform: scale(0.8); }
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
        font-weight: 600;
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
        color: var(--tababook-primary);
        background: var(--tababook-sage-soft);
        border-color: var(--tababook-sage-border);
    }
    .vafadar-action-btn.view:hover {
        background: var(--tababook-primary);
        color: #fff;
        box-shadow: 0 4px 16px rgba(76, 107, 98, 0.25);
    }

    .vafadar-action-btn.edit {
        color: #fff;
        background: var(--tababook-primary);
        border-color: var(--tababook-primary);
    }
    .vafadar-action-btn.edit:hover {
        background: var(--tababook-primary-dark);
        border-color: var(--tababook-primary-dark);
        color: #fff;
        box-shadow: 0 4px 16px rgba(76, 107, 98, 0.25);
    }

    .vafadar-action-btn.delete {
        color: var(--tababook-danger);
        background: var(--tababook-danger-soft);
        border-color: #F2DCDD;
    }
    .vafadar-action-btn.delete:hover {
        background: var(--tababook-danger);
        border-color: var(--tababook-danger);
        color: #fff;
        box-shadow: 0 4px 16px rgba(217, 111, 125, 0.25);
    }

    .dark .vafadar-action-btn.view {
        color: #C8DBD1;
        background: rgba(76, 107, 98, 0.25);
        border-color: rgba(149, 173, 162, 0.3);
    }
    .dark .vafadar-action-btn.view:hover {
        background: var(--tababook-primary);
        color: #fff;
    }

    .dark .vafadar-action-btn.edit {
        color: #fff;
        background: var(--tababook-primary);
        border-color: var(--tababook-primary);
    }
    .dark .vafadar-action-btn.edit:hover {
        background: var(--tababook-primary-light);
        border-color: var(--tababook-primary-light);
        color: #fff;
    }

    .dark .vafadar-action-btn.delete {
        color: #F5B8BF;
        background: rgba(217, 111, 125, 0.15);
        border-color: rgba(217, 111, 125, 0.25);
    }
    .dark .vafadar-action-btn.delete:hover {
        background: var(--tababook-danger);
        border-color: var(--tababook-danger);
        color: #fff;
    }

    /* ===== شمارنده ===== */
    .vafadar-counter {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--tababook-soft);
        color: var(--tababook-text-muted);
        font-size: 13px;
        font-weight: 700;
        padding: 6px 16px;
        border-radius: 50px;
        border: 1px solid var(--tababook-border);
    }
    .dark .vafadar-counter {
        background: rgba(255,255,255,0.06);
        color: var(--tababook-primary-light);
        border-color: rgba(255,255,255,0.08);
    }

    /* ===== سرچ ===== */
    .vafadar-search {
        background: var(--tababook-content-bg);
        border: 1px solid var(--tababook-border);
        border-radius: 12px;
        padding: 10px 16px 10px 44px;
        color: var(--tababook-text-dark);
        font-size: 14px;
        transition: all 0.3s ease;
        width: 100%;
        max-width: 300px;
        outline: none;
    }
    .vafadar-search::placeholder {
        color: var(--tababook-text-muted);
    }
    .vafadar-search:focus {
        border-color: var(--tababook-primary-light);
        box-shadow: 0 0 0 4px rgba(76, 107, 98, 0.10);
        background: var(--tababook-form-bg);
    }
    .dark .vafadar-search {
        background: rgba(255,255,255,0.06);
        border-color: rgba(255,255,255,0.08);
        color: #E3EDE8;
    }
    .dark .vafadar-search::placeholder {
        color: var(--tababook-primary-light);
    }
    .dark .vafadar-search:focus {
        border-color: var(--tababook-primary-light);
        box-shadow: 0 0 0 4px rgba(76, 107, 98, 0.20);
        background: rgba(255,255,255,0.08);
    }

    .vafadar-search-wrap {
        position: relative;
    }
    .vafadar-search-wrap .search-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--tababook-text-muted);
    }
    .dark .vafadar-search-wrap .search-icon {
        color: var(--tababook-primary-light);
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
        background: var(--tababook-primary-light);
        border-radius: 10px;
    }
    .dark .vafadar-table-wrap::-webkit-scrollbar-thumb {
        background: var(--tababook-primary);
    }

    /* ===== خالی ===== */
    .vafadar-empty {
        padding: 60px 20px;
        text-align: center;
    }
    .vafadar-empty svg {
        width: 64px;
        height: 64px;
        fill: var(--tababook-border);
        stroke: var(--tababook-primary-light);
        margin: 0 auto 16px;
    }
    .dark .vafadar-empty svg {
        fill: rgba(255,255,255,0.04);
        stroke: var(--tababook-primary-light);
    }
    .vafadar-empty h3 {
        color: var(--tababook-text-dark);
        font-size: 18px;
        font-weight: 600;
    }
    .dark .vafadar-empty h3 {
        color: #E3EDE8;
    }
    .vafadar-empty p {
        color: var(--tababook-text-muted);
        font-size: 14px;
        margin-top: 4px;
    }

    /* ===== دکمه اضافه کردن ===== */
    .vafadar-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: var(--tababook-primary);
        color: #fff;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
        text-decoration: none;
        border: none;
        box-shadow: 0 5px 12px rgba(76, 107, 98, 0.18);
    }
    .vafadar-add-btn:hover {
        transform: translateY(-2px);
        background: var(--tababook-primary-dark);
        box-shadow: 0 8px 24px rgba(76, 107, 98, 0.25);
        color: #fff;
    }
    .vafadar-add-btn:active {
        transform: translateY(0) scale(0.97);
    }
    .dark .vafadar-add-btn {
        background: var(--tababook-primary);
    }
    .dark .vafadar-add-btn:hover {
        background: var(--tababook-primary-light);
        box-shadow: 0 8px 24px rgba(76, 107, 98, 0.35);
    }

    /* ===== متفرقه ===== */
    .vafadar-date-cell {
        display: flex;
        flex-direction: column;
        gap: 4px;
        font-size: 12px;
        color: var(--tababook-text-dark);
        line-height: 1.6;
    }
    .dark .vafadar-date-cell {
        color: #E3EDE8;
    }
    .vafadar-date-cell strong {
        color: var(--tababook-text-muted);
        font-weight: 700;
    }
    .vafadar-type-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        background: var(--tababook-sage-soft);
        color: var(--tababook-primary);
        border: 1px solid var(--tababook-sage-border);
    }
    .dark .vafadar-type-badge {
        background: rgba(76, 107, 98, 0.25);
        color: #C8DBD1;
        border-color: rgba(149, 173, 162, 0.3);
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
            <h2 class="text-xl font-bold" style="color: var(--tababook-text-dark);"> لیست کد تخفیف ها</h2>
            <p class="text-sm mt-1" style="color: var(--tababook-text-muted);">مدیریت کد تخفیف ها </p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <span class="vafadar-counter">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 10V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v3a2 2 0 0 1 0 4v3a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3a2 2 0 0 1 0-4z"/>
                    <path d="M13 5v2"/>
                    <path d="M13 17v2"/>
                    <path d="M13 11v2"/>
                </svg>
                {{ count($codes) }} کد تخفیف
            </span>
            <a href="{{route('discuntCode.create')}}" class="vafadar-add-btn">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                کد تخفیف جدید
            </a>
        </div>
    </div>

    <!-- ===== کارت جدول ===== -->
    <div class="vafadar-table-card">

        <!-- ===== نوار جستجو ===== -->
        <div class="p-4 border-b" style="border-color: var(--tababook-border-soft);">
            <div class="vafadar-search-wrap">
                <svg class="search-icon w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" id="searchBrand" placeholder="جستجوی کد تخفیف ها..." class="vafadar-search">
            </div>
        </div>

        <!-- ===== جدول ===== -->
        <div class="vafadar-table-wrap">
            <table class="w-full" id="brandTable">
                <thead class="vafadar-table-header">
                    <tr>
                        <th style="width: 50px;">ردیف</th>
                        <th>عنوان</th>
                        <th>کد تخفیف</th>
                        <th>نوع تخفیف</th>
                        <th>مقدار تخفیف</th>
                        <th>ارسال رایگان</th>
                        <th>بازه اعتبار</th>
                        <th>محدودیت استفاده</th>
                        <th>وضعیت</th>
                        <th class="text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody id="brandTableBody">
                    @forelse($codes as $code)
                    <tr class="vafadar-table-row"
                        data-id="{{ $code->id }}"
                        data-title="{{ $code->title }}"
                        data-code="{{ $code->code }}">

                        {{-- ردیف --}}
                        <td>
                            <span class="vafadar-code-badge">{{ $loop->iteration }}</span>
                        </td>

                        {{-- عنوان --}}
                        <td>
                            <span class="font-semibold" style="color: var(--tababook-text-dark);">
                                {{ $code->title }}
                            </span>
                        </td>

                        {{-- کد تخفیف --}}
                        <td>
                            <span class="vafadar-code-badge" style="direction: ltr;">
                                {{ $code->code }}
                            </span>
                        </td>

                        {{-- نوع تخفیف --}}
                        <td>
                            @if($code->discunt_type === 'percent')
                                <span class="vafadar-type-badge">درصدی</span>
                            @else
                                <span class="vafadar-type-badge">مبلغ ثابت</span>
                            @endif
                        </td>

                        {{-- مقدار تخفیف --}}
                        <td>
                            @if($code->discunt_type === 'percent')
                                <span class="font-semibold" style="color: var(--tababook-text-dark);">
                                    {{ $code->percent ?? $code->discunt_value }} %
                                </span>
                            @else
                                <span class="font-semibold" style="color: var(--tababook-text-dark);">
                                    {{ number_format((float) ($code->number ?? $code->discunt_value)) }} تومان
                                </span>
                            @endif
                        </td>

                        {{-- ارسال رایگان --}}
                        <td>
                            @if($code->free_shipping)
                                <span class="vafadar-status active">
                                    <span class="dot"></span>
                                    فعال
                                </span>
                            @else
                                <span class="vafadar-status inactive">
                                    <span class="dot"></span>
                                    ندارد
                                </span>
                            @endif
                        </td>

                        {{-- بازه اعتبار --}}
                        <td>
                            <div class="vafadar-date-cell">
                                <span>
                                    <strong>از:</strong>
                                    {{ $code->start_date ?: '—' }}
                                </span>
                                <span>
                                    <strong>تا:</strong>
                                    {{ $code->end_date ?: '—' }}
                                </span>
                            </div>
                        </td>

                        {{-- محدودیت استفاده --}}
                        <td>
                            <span class="vafadar-code-badge">
                                {{ $code->usage_limit ? number_format($code->usage_limit) : 'نامحدود' }}
                            </span>
                        </td>

                        {{-- وضعیت --}}
                        <td>
                            <span class="vafadar-status {{ $code->is_active != 0 ? 'active' : 'inactive' }}">
                                <span class="dot"></span>
                                {{ $code->is_active != 0 ? 'فعال' : 'غیرفعال' }}
                            </span>
                        </td>

                        {{-- عملیات --}}
                        <td>
                            <div class="vafadar-action-group">
                                <a href="{{ route('discuntCode.edit', ['discuntCode' => $code->id]) }}"
                                   class="vafadar-action-btn edit" title="ویرایش کد تخفیف">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                    <span class="hidden sm:inline">ویرایش</span>
                                </a>
                                <a href="{{ route('discuntCode.delete', ['discuntCode' => $code->id]) }}"
                                   class="vafadar-action-btn delete" title="حذف کد تخفیف"
                                   onclick="return confirm('آیا از حذف کد تخفیف «{{ $code->title }}» مطمئن هستید؟')">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M3 6h18"/>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    </svg>
                                    <span class="hidden sm:inline">حذف</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10">
                            <div class="vafadar-empty">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                    <path d="M4 7h16M4 12h16M4 17h10"/>
                                    <rect x="2" y="3" width="20" height="18" rx="2"/>
                                </svg>
                                <h3>هیچ کد تخفیفی یافت نشد</h3>
                                <p>برای شروع، روی دکمه «کد تخفیف جدید» کلیک کنید</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ===== فوتر جدول ===== -->
        <div class="vafadar-table-header px-4 py-3 border-t" style="border-color: var(--tababook-border-soft);">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-xs" style="color: var(--tababook-text-muted);">
                <span>تعداد کل: <strong style="color: var(--tababook-text-dark);">{{ count($codes) }}</strong> کد تخفیف</span>
                <span>آخرین بروزرسانی: <strong style="color: var(--tababook-text-dark);">{{ now()->format('Y/m/d H:i') }}</strong></span>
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
                    const code  = row.getAttribute('data-code')?.toLowerCase() || '';
                    const id    = row.getAttribute('data-id') || '';

                    const match = title.includes(query) || code.includes(query) || id.includes(query);
                    row.style.display = match ? '' : 'none';
                });
            });
        }
    });
</script>

@endsection