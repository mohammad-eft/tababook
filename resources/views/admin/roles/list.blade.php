@extends('admin.app.dashboard')
@section('title', 'طبابوک | لیست نقش ها')
@section('content')
<style>
    /* ===== پالت رنگی طبابوک ===== */
    :root {
        --tababook-dark: #2B3E37;
        --tababook-content-bg: #FFFFFF;
        --tababook-form-bg: #FFFFFF;
        --tababook-shadow: #F5EFE6;
        --tababook-border: #E9E2D9;
        --tababook-border-soft: #F0EAE2;
        --tababook-text-dark: #87978F;
        --tababook-text-strong: #344B43;
        --tababook-text-hover: #F5EFE6;
        --tababook-blue: #4C6B62;
        --tababook-primary-dark: #3B554D;
        --tababook-primary-light: #95ADA2;
        --tababook-danger: #D96F7D;
        --tababook-danger-soft: #FBEAEC;
        --tababook-sage-soft: #EDF3EF;
        --tababook-sage-border: #D5E2D9;
    }

    /* ===== کارت اصلی ===== */
    .vafadar-table-card {
        background: var(--tababook-content-bg);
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
        background: var(--tababook-dark);
        border-color: var(--tababook-border);
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }
    .dark .vafadar-table-card:hover {
        box-shadow: 0 8px 40px rgba(0,0,0,0.4);
    }

    /* ===== هدر جدول ===== */
    .vafadar-table-header {
        background: var(--tababook-shadow);
        border-bottom: 2px solid var(--tababook-border);
    }
    .dark .vafadar-table-header {
        background: rgba(255,255,255,0.04);
        border-bottom-color: var(--tababook-border);
    }

    .vafadar-table-header th {
        color: var(--tababook-text-dark);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 16px 20px;
        text-align: right;
    }
    .dark .vafadar-table-header th {
        color: #C8DBD1;
    }

    /* ===== ردیف‌ها ===== */
    .vafadar-table-row {
        border-bottom: 1px solid var(--tababook-border);
        transition: all 0.3s ease;
    }
    .vafadar-table-row:hover {
        background: var(--tababook-shadow);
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
        padding: 14px 20px;
        color: var(--tababook-dark);
        font-size: 14px;
        vertical-align: middle;
    }
    .dark .vafadar-table-row td {
        color: #E3EDE8;
    }

    /* ===== نشان نقش ===== */
    .vafadar-role-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 14px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        background: var(--tababook-shadow);
        color: var(--tababook-dark);
        border: 1px solid var(--tababook-border);
    }
    .dark .vafadar-role-badge {
        background: rgba(255,255,255,0.06);
        color: #C8DBD1;
        border-color: rgba(255,255,255,0.08);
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

    .vafadar-action-btn.users {
        color: var(--tababook-blue);
        background: #EDF3EF;
        border-color: #D5E2D9;
    }
    .vafadar-action-btn.users:hover {
        background: var(--tababook-blue);
        color: #fff;
        box-shadow: 0 4px 16px rgba(76, 107, 98, 0.25);
    }

    .vafadar-action-btn.permissions {
        color: var(--tababook-blue);
        background: #EDF3EF;
        border-color: #D5E2D9;
    }
    .vafadar-action-btn.permissions:hover {
        background: var(--tababook-blue);
        color: #fff;
        box-shadow: 0 4px 16px rgba(76, 107, 98, 0.25);
    }

    .vafadar-action-btn.edit {
        color: #fff;
        background: var(--tababook-blue);
        border-color: var(--tababook-blue);
    }
    .vafadar-action-btn.edit:hover {
        background: var(--tababook-primary-dark);
        border-color: var(--tababook-primary-dark);
        color: #fff;
        box-shadow: 0 4px 16px rgba(76, 107, 98, 0.25);
    }

    .vafadar-action-btn.delete {
        color: var(--tababook-danger);
        background: #FBEAEC;
        border-color: #F2DCDD;
    }
    .vafadar-action-btn.delete:hover {
        background: var(--tababook-danger);
        border-color: var(--tababook-danger);
        color: #fff;
        box-shadow: 0 4px 16px rgba(217, 111, 125, 0.25);
    }

    .dark .vafadar-action-btn.users {
        color: #C8DBD1;
        background: rgba(76, 107, 98, 0.25);
        border-color: rgba(149, 173, 162, 0.3);
    }
    .dark .vafadar-action-btn.users:hover {
        background: var(--tababook-blue);
        color: #fff;
    }

    .dark .vafadar-action-btn.permissions {
        color: #C8DBD1;
        background: rgba(76, 107, 98, 0.25);
        border-color: rgba(149, 173, 162, 0.3);
    }
    .dark .vafadar-action-btn.permissions:hover {
        background: var(--tababook-blue);
        color: #fff;
    }

    .dark .vafadar-action-btn.edit {
        color: #fff;
        background: var(--tababook-blue);
        border-color: var(--tababook-blue);
    }
    .dark .vafadar-action-btn.edit:hover {
        background: #95ADA2;
        color: #fff;
    }

    .dark .vafadar-action-btn.delete {
        color: #F5B8BF;
        background: rgba(217, 111, 125, 0.15);
        border-color: rgba(217, 111, 125, 0.25);
    }
    .dark .vafadar-action-btn.delete:hover {
        background: var(--tababook-danger);
        color: #fff;
    }

    /* ===== شمارنده ===== */
    .vafadar-counter {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--tababook-shadow);
        color: var(--tababook-dark);
        font-size: 13px;
        font-weight: 700;
        padding: 6px 16px;
        border-radius: 50px;
        border: 1px solid var(--tababook-border);
    }
    .dark .vafadar-counter {
        background: rgba(255,255,255,0.06);
        color: #C8DBD1;
        border-color: rgba(255,255,255,0.08);
    }

    /* ===== سرچ ===== */
    .vafadar-search {
        background: var(--tababook-shadow);
        border: 1px solid var(--tababook-border);
        border-radius: 12px;
        padding: 10px 16px 10px 44px;
        color: var(--tababook-dark);
        font-size: 14px;
        transition: all 0.3s ease;
        width: 100%;
        max-width: 300px;
        outline: none;
    }
    .vafadar-search::placeholder {
        color: var(--tababook-text-dark);
    }
    .vafadar-search:focus {
        border-color: #95ADA2;
        box-shadow: 0 0 0 4px rgba(76, 107, 98, 0.10);
        background: var(--tababook-form-bg);
    }
    .dark .vafadar-search {
        background: rgba(255,255,255,0.06);
        border-color: rgba(255,255,255,0.08);
        color: #E3EDE8;
    }
    .dark .vafadar-search::placeholder {
        color: #C8DBD1;
    }
    .dark .vafadar-search:focus {
        border-color: #95ADA2;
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
        color: var(--tababook-text-dark);
    }
    .dark .vafadar-search-wrap .search-icon {
        color: #C8DBD1;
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
    .dark .vafadar-table-wrap::-webkit-scrollbar-thumb {
        background: var(--tababook-blue);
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
        stroke: #95ADA2;
        margin: 0 auto 16px;
    }
    .dark .vafadar-empty svg {
        fill: rgba(255,255,255,0.04);
        stroke: #95ADA2;
    }
    .vafadar-empty h3 {
        color: var(--tababook-dark);
        font-size: 18px;
        font-weight: 600;
    }
    .dark .vafadar-empty h3 {
        color: #E3EDE8;
    }
    .vafadar-empty p {
        color: var(--tababook-text-dark);
        font-size: 14px;
        margin-top: 4px;
    }

    /* ===== دکمه اضافه کردن ===== */
    .vafadar-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: var(--tababook-blue);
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
        background: var(--tababook-blue);
    }
    .dark .vafadar-add-btn:hover {
        background: #95ADA2;
        box-shadow: 0 8px 24px rgba(76, 107, 98, 0.35);
    }

    /* ============================================================
       🎨 استایل مودال‌های JS (طبابوک)
    ============================================================ */

    /* Overlay پس‌زمینه (برای مودال‌ها) */
    .tb-js-overlay {
        position: fixed;
        inset: 0;
        background: rgba(43, 62, 55, 0.45);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        animation: tbFadeIn .25s ease;
    }

    @keyframes tbFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* کارت مودال */
    .tb-js-modal {
        position: relative;
        background: var(--tababook-content-bg);
        border: 1px solid var(--tababook-border);
        border-radius: 20px;
        width: 100%;
        max-width: 560px;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: 0 25px 70px rgba(43, 62, 55, 0.25);
        animation: tbSlideUp .3s cubic-bezier(.34,1.56,.64,1);
    }

    .tb-js-modal.tb-js-modal-wide {
        max-width: 720px;
    }

    @keyframes tbSlideUp {
        from {
            opacity: 0;
            transform: translateY(24px) scale(.96);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* هدر مودال */
    .tb-js-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--tababook-border);
        background: var(--tababook-shadow);
        flex-shrink: 0;
    }

    .tb-js-header h3 {
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--tababook-text-strong);
        font-size: 15px;
        font-weight: 800;
        margin: 0;
    }

    .tb-js-header h3 svg {
        width: 20px;
        height: 20px;
        fill: var(--tababook-blue);
        flex-shrink: 0;
    }

    .tb-js-header .tb-js-subtitle {
        display: block;
        margin-top: 3px;
        color: var(--tababook-text-dark);
        font-size: 11px;
        font-weight: 500;
    }

    /* دکمه بستن */
    .tb-js-close {
        width: 34px;
        height: 34px;
        flex-shrink: 0;
        border-radius: 10px;
        border: 1px solid var(--tababook-border);
        background: var(--tababook-content-bg);
        color: var(--tababook-text-dark);
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all .2s ease;
    }

    .tb-js-close:hover {
        background: var(--tababook-danger-soft);
        border-color: #F2DCDD;
        color: var(--tababook-danger);
        transform: rotate(90deg);
    }

    /* بدنه */
    .tb-js-body {
        padding: 18px 20px;
        overflow-y: auto;
        flex: 1;
        min-height: 0;
    }

    .tb-js-body::-webkit-scrollbar {
        width: 5px;
    }
    .tb-js-body::-webkit-scrollbar-thumb {
        background: var(--tababook-sage-border);
        border-radius: 10px;
    }

    /* گروه فرم در مودال JS */
    .tb-js-field {
        margin-bottom: 14px;
    }

    .tb-js-field:last-child {
        margin-bottom: 0;
    }

    .tb-js-field label {
        display: block;
        margin-bottom: 6px;
        color: var(--tababook-text-strong);
        font-size: 12px;
        font-weight: 700;
        padding-right: 2px;
    }

    .tb-js-field input[type="text"] {
        width: 100%;
        padding: 11px 14px;
        background: var(--tababook-shadow);
        border: 1.5px solid var(--tababook-border);
        border-radius: 11px;
        color: var(--tababook-text-strong);
        font-size: 13px;
        font-weight: 500;
        outline: none;
        transition: all .2s ease;
    }

    .tb-js-field input[type="text"]:focus {
        border-color: var(--tababook-blue);
        background: var(--tababook-form-bg);
        box-shadow: 0 0 0 4px rgba(76,107,98,.08);
    }

    /* بخش دسترسی‌ها */
    .tb-js-perm-box {
        border: 1.5px solid var(--tababook-border);
        background: var(--tababook-shadow);
        border-radius: 12px;
        padding: 10px;
        max-height: 200px;
        overflow-y: auto;
    }

    .tb-js-perm-box::-webkit-scrollbar {
        width: 5px;
    }
    .tb-js-perm-box::-webkit-scrollbar-thumb {
        background: var(--tababook-sage-border);
        border-radius: 10px;
    }

    .tb-js-perm-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
        padding-bottom: 8px;
        border-bottom: 1px dashed var(--tababook-border);
    }

    .tb-js-perm-title span:first-child {
        color: var(--tababook-text-strong);
        font-size: 12px;
        font-weight: 800;
    }

    .tb-js-perm-title .tb-js-perm-count {
        display: inline-flex;
        align-items: center;
        padding: 3px 10px;
        border-radius: 50px;
        background: var(--tababook-sage-soft);
        color: var(--tababook-blue);
        border: 1px solid var(--tababook-sage-border);
        font-size: 10px;
        font-weight: 800;
    }

    .tb-js-perm-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 8px;
    }

    .tb-js-perm-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 10px;
        background: var(--tababook-content-bg);
        border: 1px solid var(--tababook-border);
        border-radius: 9px;
        cursor: pointer;
        transition: all .18s ease;
        user-select: none;
    }

    .tb-js-perm-item:hover {
        border-color: var(--tababook-primary-light);
        background: var(--tababook-sage-soft);
    }

    .tb-js-perm-item input[type="checkbox"] {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
        accent-color: var(--tababook-blue);
        cursor: pointer;
        margin: 0;
    }

    .tb-js-perm-item span {
        color: var(--tababook-text-strong);
        font-size: 11px;
        font-weight: 600;
        line-height: 1.6;
        flex: 1;
    }

    /* فوتر */
    .tb-js-footer {
        padding: 14px 20px;
        background: var(--tababook-shadow);
        border-top: 1px solid var(--tababook-border);
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-shrink: 0;
    }

    .tb-js-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 20px;
        border-radius: 11px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all .2s ease;
        border: none;
        text-decoration: none;
    }

    .tb-js-btn-secondary {
        background: var(--tababook-content-bg);
        color: var(--tababook-text-strong);
        border: 1.5px solid var(--tababook-border);
    }

    .tb-js-btn-secondary:hover {
        background: var(--tababook-shadow);
        border-color: var(--tababook-primary-light);
    }

    .tb-js-btn-primary {
        background: var(--tababook-blue);
        color: #fff;
        box-shadow: 0 5px 12px rgba(76,107,98,.18);
    }

    .tb-js-btn-primary:hover {
        background: var(--tababook-primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(76,107,98,.25);
    }

    .tb-js-btn-primary:active {
        transform: translateY(0) scale(.97);
    }

    /* جدول داخل مودال JS */
    .tb-js-table-wrap {
        border: 1px solid var(--tababook-border);
        border-radius: 12px;
        overflow: hidden;
    }

    .tb-js-table {
        width: 100%;
        border-collapse: collapse;
    }

    .tb-js-table thead {
        background: var(--tababook-shadow);
    }

    .tb-js-table thead th {
        padding: 11px 14px;
        color: var(--tababook-text-dark);
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .4px;
        text-align: right;
        border-bottom: 1.5px solid var(--tababook-border);
    }

    .tb-js-table tbody tr {
        border-bottom: 1px solid var(--tababook-border-soft);
        transition: background .15s ease;
    }

    .tb-js-table tbody tr:hover {
        background: var(--tababook-shadow);
    }

    .tb-js-table tbody tr:last-child {
        border-bottom: none;
    }

    .tb-js-table tbody td {
        padding: 11px 14px;
        color: var(--tababook-text-strong);
        font-size: 12px;
        font-weight: 500;
    }

    .tb-js-table tbody td.tb-center {
        text-align: center;
    }

    .tb-js-empty {
        padding: 30px 15px;
        text-align: center;
        color: var(--tababook-text-dark);
        font-size: 12px;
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
        .tb-js-modal {
            max-height: 95vh;
        }
        .tb-js-header {
            padding: 12px 14px;
        }
        .tb-js-body {
            padding: 14px;
        }
        .tb-js-footer {
            padding: 12px 14px;
        }
        .tb-js-perm-grid {
            grid-template-columns: 1fr;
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
        .tb-js-footer {
            flex-direction: column-reverse;
        }
        .tb-js-footer .tb-js-btn {
            width: 100%;
        }
    }
</style>

<div class="w-full" id="table">

    <!-- ===== هدر لیست ===== -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold" style="color: var(--tababook-dark);"> لیست نقش‌ها</h2>
            <p class="text-sm mt-1" style="color: var(--tababook-text-dark);">مدیریت نقش‌های کاربری و دسترسی‌ها</p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <span class="vafadar-counter">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                </svg>
                {{ count($roles) }} نقش
            </span>
            <a href="{{route('role.create')}}" class="vafadar-add-btn">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                نقش جدید
            </a>
        </div>
    </div>

    <!-- ===== کارت جدول ===== -->
    <div class="vafadar-table-card">

        <!-- ===== نوار جستجو ===== -->
        <div class="p-4 border-b" style="border-color: var(--tababook-border);">
            <div class="vafadar-search-wrap">
                <svg class="search-icon w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="M21 21l-4.35-4.35"/>
                </svg>
                <input type="text" id="searchRole" placeholder="جستجوی نقش‌ها..." class="vafadar-search">
            </div>
        </div>

        <!-- ===== جدول ===== -->
        <div class="vafadar-table-wrap">
            <table class="w-full" id="roleTable">
                <thead class="vafadar-table-header">
                    <tr>
                        <th style="width: 60px;">ردیف</th>
                        <th>عنوان فارسی</th>
                        <th class="hidden sm:table-cell">عنوان انگلیسی</th>
                        <th class="text-center">عملیات</th>
                    </tr>
                </thead>
                <tbody id="roleTableBody">
                    @forelse($roles as $role)
                    <tr class="vafadar-table-row" data-id="{{$role->id}}" data-fa="{{$role->fa_title}}" data-ea="{{$role->en_title}}">
                        <td>
                            <span class="vafadar-role-badge">{{$role->id}}</span>
                        </td>
                        <td>
                            <span class="font-semibold" style="color: var(--tababook-dark);">{{$role->fa_title}}</span>
                        </td>
                        <td class="hidden sm:table-cell">
                            <code class="text-sm px-2 py-1 rounded" style="background: var(--tababook-shadow); color: var(--tababook-text-dark);">{{$role->en_title}}</code>
                        </td>
                        <td>
                            <div class="vafadar-action-group justify-center">
                                <div onclick="showUsers({{$role->id}})" class="vafadar-action-btn users" title="مشاهده کاربران">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                        <circle cx="9" cy="7" r="4"/>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                    </svg>
                                    <span class="hidden sm:inline">کاربران</span>
                                </div>
                                <div onclick="showPermisions({{$role->id}})" class="vafadar-action-btn permissions" title="مشاهده دسترسی‌ها">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    <span class="hidden sm:inline">دسترسی‌ها</span>
                                </div>
                                @can('access',['edit_role'])
                                    <button onclick="editForm({{$role->id}} , {{$permisions}})" class="vafadar-action-btn edit" title="ویرایش نقش">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                        </svg>
                                        <span class="hidden sm:inline">ویرایش</span>
                                    </button>
                                @endcan
                                @if(!in_array($role->id,[1,2,3]))
                                    @can('access',['delete_role'])
                                        <a href="{{route('role.delete',['role'=>$role->id])}}" class="vafadar-action-btn delete" title="حذف نقش" onclick="return confirm('آیا از حذف نقش «{{$role->fa_title}}» مطمئن هستید؟')">
                                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M3 6h18"/>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                            </svg>
                                            <span class="hidden sm:inline">حذف</span>
                                        </a>
                                    @endcan
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="vafadar-empty">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1">
                                    <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                <h3>هیچ نقشی یافت نشد</h3>
                                <p>برای شروع، روی دکمه «نقش جدید» کلیک کنید</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- ===== فوتر جدول ===== -->
        <div class="vafadar-table-header px-4 py-3 border-t" style="border-color: var(--tababook-border);">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2 text-xs" style="color: var(--tababook-text-dark);">
                <span>تعداد کل: <strong style="color: var(--tababook-dark);">{{ count($roles) }}</strong> نقش</span>
                <span>آخرین بروزرسانی: <strong style="color: var(--tababook-dark);">{{ now()->format('Y/m/d H:i') }}</strong></span>
            </div>
        </div>

    </div>
</div>

<script>
    // ===== جستجو =====
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchRole');
        const table = document.getElementById('roleTable');
        const rows = table.querySelectorAll('tbody tr');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.toLowerCase().trim();

                rows.forEach(row => {
                    const fa = row.getAttribute('data-fa')?.toLowerCase() || '';
                    const ea = row.getAttribute('data-ea')?.toLowerCase() || '';
                    const id = row.getAttribute('data-id') || '';

                    const match = fa.includes(query) || ea.includes(query) || id.includes(query);
                    row.style.display = match ? '' : 'none';
                });
            });
        }
    });


let table = document.getElementById('table');

    /* ============================================================
       🎨 ابزارهای کمکی برای مودال‌های JS (Overlay + Esc)
    ============================================================ */

    function tbCloseOverlay(overlay) {
        if (!overlay) return;
        overlay.style.opacity = '0';
        overlay.style.transition = 'opacity .2s ease';
        setTimeout(() => {
            if (overlay.parentElement) overlay.remove();
        }, 200);
    }

    function tbBuildOverlay(modalEl) {
        const overlay = document.createElement('div');
        overlay.className = 'tb-js-overlay';
        overlay.appendChild(modalEl);

        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) tbCloseOverlay(overlay);
        });

        const escHandler = function (e) {
            if (e.key === 'Escape') {
                tbCloseOverlay(overlay);
                document.removeEventListener('keydown', escHandler);
            }
        };
        document.addEventListener('keydown', escHandler);

        document.body.appendChild(overlay);
        return overlay;
    }

    function tbCloseByBtn(btn) {
        const overlay = btn.closest('.tb-js-overlay');
        tbCloseOverlay(overlay);
    }

    /* ============================================================
       ویرایش نقش — همون منطق قبلی، ظاهر طبابوک
    ============================================================ */
    function editForm(id, permisions) {
        console.log(id);

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        });

        $.ajax({
            url: "{{url('role/getRole')}}/" + id,
            type: "get",
            dataType: "json",
            success: function(data) {
                console.log(data);

                // ===== کارت مودال =====
                let modal = document.createElement('div');
                modal.className = 'tb-js-modal';

                // ===== هدر =====
                let header = document.createElement('div');
                header.className = 'tb-js-header';
                header.innerHTML = `
                    <h3>
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 0 0 0-1.41l-2.34-2.34a1 1 0 0 0-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
                        </svg>
                        <div>
                            ویرایش نقش
                            <span class="tb-js-subtitle">اطلاعات نقش و دسترسی‌ها را ویرایش کنید</span>
                        </div>
                    </h3>
                    <button type="button" class="tb-js-close" onclick="tbCloseByBtn(this)" aria-label="بستن">✕</button>
                `;
                modal.appendChild(header);

                // ===== بدنه =====
                let body = document.createElement('div');
                body.className = 'tb-js-body';

                let form = document.createElement('form');
                form.action = "{{route('role.update')}}";
                form.method = 'post';

                // فیلدهای مخفی
                form.innerHTML = `
                    <input type='hidden' name="role_id" value="${id}">
                    <input type='hidden' name="_token" value="{{ csrf_token() }}">
                    <input type='hidden' name="id" value="${id}">
                `;

                // فیلد فارسی
                let faField = document.createElement('div');
                faField.className = 'tb-js-field';
                faField.innerHTML = `
                    <label>عنوان فارسی</label>
                    <input type="text" name="fa_title" value="${data.fa_title ?? ''}" placeholder="مثلاً مدیر سیستم">
                `;
                form.appendChild(faField);

                // فیلد انگلیسی
                let enField = document.createElement('div');
                enField.className = 'tb-js-field';
                enField.innerHTML = `
                    <label>عنوان انگلیسی</label>
                    <input type="text" name="en_title" value="${data.en_title ?? ''}" placeholder="مثلاً admin" dir="ltr">
                `;
                form.appendChild(enField);

                // بخش دسترسی‌ها
                let permBox = document.createElement('div');
                permBox.className = 'tb-js-field';
                permBox.innerHTML = `
                    <label>دسترسی‌ها</label>
                    <div class="tb-js-perm-box">
                        <div class="tb-js-perm-title">
                            <span>انتخاب دسترسی‌های نقش</span>
                            <span class="tb-js-perm-count" data-perm-count>0 انتخاب‌شده</span>
                        </div>
                        <div class="tb-js-perm-grid" data-perm-grid></div>
                    </div>
                `;
                form.appendChild(permBox);

                let permGrid = permBox.querySelector('[data-perm-grid]');
                let permCount = permBox.querySelector('[data-perm-count]');

                permisions.forEach(permision => {
                    const isChecked = (data.permisions || []).some(rp => rp.id == permision.id);

                    let item = document.createElement('label');
                    item.className = 'tb-js-perm-item';
                    item.innerHTML = `
                        <input type="checkbox" class="permision-checkbox" value="${permision.id}" ${isChecked ? 'checked' : ''}>
                        <span>${permision.fa_title || permision.en_title || ''}</span>
                    `;
                    permGrid.appendChild(item);
                });

                // hidden inputs (همون منطق قبلی)
                let hiddenContainer = document.createElement('div');
                form.appendChild(hiddenContainer);

                const updateHiddenPermisions = () => {
                    hiddenContainer.innerHTML = '';
                    form.querySelectorAll('.permision-checkbox:checked').forEach(cb => {
                        const hidden = document.createElement('input');
                        hidden.type = 'hidden';
                        hidden.name = 'permisions_selected[]';
                        hidden.value = cb.value;
                        hiddenContainer.appendChild(hidden);
                    });

                    const n = form.querySelectorAll('.permision-checkbox:checked').length;
                    permCount.textContent = n + ' انتخاب‌شده';
                };

                updateHiddenPermisions();
                permGrid.addEventListener('change', updateHiddenPermisions);

                // ===== فوتر داخل فرم (دکمه submit داخل form) =====
                let footer = document.createElement('div');
                footer.className = 'tb-js-footer';
                footer.innerHTML = `
                    <button type="button" class="tb-js-btn tb-js-btn-secondary" onclick="tbCloseByBtn(this)">انصراف</button>
                    <button type="submit" class="tb-js-btn tb-js-btn-primary">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                            <path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
                        </svg>
                        ذخیره تغییرات
                    </button>
                `;
                form.appendChild(footer);

                body.appendChild(form);
                modal.appendChild(body);

                tbBuildOverlay(modal);
            },
            error: function() {
                alert('خطا در دریافت اطلاعات نقش');
            }
        });
    }

    function confirmEdit(el){
        let fa_title= el.parentElement.children[0].value;
        let en_title= el.parentElement.children[1].value;
        let id= el.parentElement.children[2].value;
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        })
        $.ajax({
            url:"{{url('role/update')}}/"+id,
            type:"post",
            data:{
                'fa_title':fa_title,
                'en_title':en_title,
            },
            dataType:"json",
            success:function(data){
                el.parentElement.parentElement.remove();
            },
            error:function(){
                alert('banana');
            }
        })
    }
    function deleteFom(el){
        el.parentElement.parentElement.remove();
    }

    /* ============================================================
       نمایش کاربران — همون منطق، ظاهر طبابوک
    ============================================================ */
    function showUsers(id) {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        })

        $.ajax({
            url: "{{url('role/get/role/users/')}}/" + id,
            type: "get",
            dataType: "json",
            success: function(data) {
                console.log(data)

                let modal = document.createElement('div');
                modal.className = 'tb-js-modal tb-js-modal-wide';

                // هدر
                let header = document.createElement('div');
                header.className = 'tb-js-header';
                header.innerHTML = `
                    <h3>
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                        </svg>
                        <div>
                            کاربران این نقش
                            <span class="tb-js-subtitle">لیست کاربرانی که این نقش را دارند</span>
                        </div>
                    </h3>
                    <button type="button" class="tb-js-close" onclick="tbCloseByBtn(this)" aria-label="بستن">✕</button>
                `;
                modal.appendChild(header);

                // بدنه
                let body = document.createElement('div');
                body.className = 'tb-js-body';

                if (!data || data.length === 0) {
                    body.innerHTML = `<div class="tb-js-empty">هیچ کاربری برای این نقش یافت نشد</div>`;
                } else {
                    let wrap = document.createElement('div');
                    wrap.className = 'tb-js-table-wrap';

                    let table = document.createElement('table');
                    table.className = 'tb-js-table';

                    table.innerHTML = `
                        <thead>
                            <tr>
                                <th>نام</th>
                                <th>نام خانوادگی</th>
                                <th>شماره موبایل</th>
                            </tr>
                        </thead>
                    `;

                    let tbody = document.createElement('tbody');
                    data.forEach(user => {
                        let row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${user.name || 'ثبت نشده'}</td>
                            <td>${user.family || 'ثبت نشده'}</td>
                            <td class="tb-center" style="direction: ltr; font-family: monospace;">${user.phoneNumber || '—'}</td>
                        `;
                        tbody.appendChild(row);
                    });
                    table.appendChild(tbody);
                    wrap.appendChild(table);
                    body.appendChild(wrap);
                }

                modal.appendChild(body);
                tbBuildOverlay(modal);
            },
            error: function() {
                alert('خطا در دریافت اطلاعات کاربران');
            }
        })
    }

    /* ============================================================
       نمایش دسترسی‌ها — همون منطق، ظاهر طبابوک
    ============================================================ */
    function showPermisions(id){
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': "{{ csrf_token() }}"
            }
        })

        $.ajax({
            url: "{{url('role/get/role/permisions/')}}/" + id,
            type: "get",
            dataType: "json",
            success: function(data) {
                console.log(data)

                let modal = document.createElement('div');
                modal.className = 'tb-js-modal tb-js-modal-wide';

                // هدر
                let header = document.createElement('div');
                header.className = 'tb-js-header';
                header.innerHTML = `
                    <h3>
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z"/>
                        </svg>
                        <div>
                            دسترسی‌های این نقش
                            <span class="tb-js-subtitle">لیست دسترسی‌هایی که این نقش دارد</span>
                        </div>
                    </h3>
                    <button type="button" class="tb-js-close" onclick="tbCloseByBtn(this)" aria-label="بستن">✕</button>
                `;
                modal.appendChild(header);

                // بدنه
                let body = document.createElement('div');
                body.className = 'tb-js-body';

                if (!data || data.length === 0) {
                    body.innerHTML = `<div class="tb-js-empty">هیچ دسترسی‌ای برای این نقش یافت نشد</div>`;
                } else {
                    let wrap = document.createElement('div');
                    wrap.className = 'tb-js-table-wrap';

                    let table = document.createElement('table');
                    table.className = 'tb-js-table';

                    table.innerHTML = `
                        <thead>
                            <tr>
                                <th>دسترسی</th>
                            </tr>
                        </thead>
                    `;

                    let tbody = document.createElement('tbody');
                    data.forEach(permision => {
                        let row = document.createElement('tr');
                        row.innerHTML = `<td>${permision.fa_title || permision.en_title || '—'}</td>`;
                        tbody.appendChild(row);
                    });
                    table.appendChild(tbody);
                    wrap.appendChild(table);
                    body.appendChild(wrap);
                }

                modal.appendChild(body);
                tbBuildOverlay(modal);
            },
            error: function() {
                alert('خطا در دریافت اطلاعات دسترسی‌ها');
            }
        })
    }

    function hiddenList(el){
        el.parentElement.remove();
    }
</script>

@endsection