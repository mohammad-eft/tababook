@extends('admin.app.dashboard')
@section('title', 'طبابوک | لیست دسته‌بندی‌ها')

@section('content')
    <style>
        /* ===== پالت رنگی Ecommerce ===== */
        :root {
            --ecommerce-primary: #4C6B62;
            --ecommerce-primary-dark: #3B554D;
            --ecommerce-sage: #95ADA2;
            --ecommerce-primary-soft: #EDF3EF;
            --ecommerce-primary-muted: #DCE8DF;

            --ecommerce-accent: #EA9CA1;
            --ecommerce-accent-soft: #F5E8E6;
            --ecommerce-lavender: #B4A0D4;
            --ecommerce-danger: #C65D6D;
            --ecommerce-danger-soft: #FBEAEC;
            --ecommerce-danger-hover: #F6DADD;

            --ecommerce-bg: #f8f9fb;
            --ecommerce-surface: #FFFFFF;
            --ecommerce-surface-warm: #FBF6EF;
            --ecommerce-border: #E9E2D9;
            --ecommerce-border-light: #F0EAE2;
            --ecommerce-border-input: #E8E3DA;
            --ecommerce-border-dashed: #D8D0C5;
            --ecommerce-border-soft: #DCE8DF;

            --ecommerce-text: #344B43;
            --ecommerce-text-secondary: #465F56;
            --ecommerce-text-muted: #87978F;
            --ecommerce-text-placeholder: #A6ADA6;
            --ecommerce-text-light: #718078;

            --ecommerce-success: #4C6B62;
            --ecommerce-success-bg: #EDF3EF;
            --ecommerce-error: #D96F7D;
            --ecommerce-error-bg: #FBEAEC;

            --ecommerce-shadow-sm: 0 4px 14px rgba(76, 107, 98, .05);
            --ecommerce-shadow-md: 0 5px 22px rgba(76, 107, 98, .07);
            --ecommerce-shadow-lg: 0 12px 28px rgba(76, 107, 98, .16);
            --ecommerce-shadow-btn: 0 5px 12px rgba(76, 107, 98, .18);

            --ecommerce-badge-bg: #e8eeff;
            --ecommerce-focus-ring: rgba(76, 107, 98, .12);
        }

        /* ===== استایل‌های کمکی پالت ===== */
        .pf-card {
            background: var(--ecommerce-surface);
            border: 1px solid var(--ecommerce-border);
            border-radius: 16px;
            box-shadow: var(--ecommerce-shadow-sm);
        }

        .pf-surface-gradient {
            background: linear-gradient(135deg, var(--ecommerce-primary-soft) 0%, var(--ecommerce-surface) 100%);
        }

        .pf-header-gradient {
            background: linear-gradient(270deg, var(--ecommerce-primary-soft) 0%, var(--ecommerce-surface) 50%, var(--ecommerce-surface) 100%);
        }

        .pf-modal-gradient {
            background: linear-gradient(270deg, var(--ecommerce-primary) 0%, var(--ecommerce-primary-dark) 100%);
        }

        .pf-modal-gradient-accent {
            background: linear-gradient(270deg, var(--ecommerce-primary-dark) 0%, var(--ecommerce-primary) 50%, var(--ecommerce-sage) 100%);
        }

        .pf-icon-box {
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-icon-box svg {
            fill: var(--ecommerce-primary);
        }

        .pf-icon-box-success {
            background: var(--ecommerce-success-bg);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-icon-box-success svg {
            fill: var(--ecommerce-success);
        }

        .pf-icon-box-danger {
            background: var(--ecommerce-danger-soft);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-icon-box-danger svg {
            fill: var(--ecommerce-danger);
        }

        .pf-icon-box-accent {
            background: var(--ecommerce-accent-soft);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-icon-box-accent svg {
            fill: var(--ecommerce-accent);
        }

        .pf-icon-box-lavender {
            background: rgba(180, 160, 212, 0.12);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-icon-box-lavender svg {
            fill: var(--ecommerce-lavender);
        }

        .pf-text {
            color: var(--ecommerce-text);
        }

        .pf-text-secondary {
            color: var(--ecommerce-text-secondary);
        }

        .pf-text-muted {
            color: var(--ecommerce-text-muted);
        }

        .pf-text-primary {
            color: var(--ecommerce-primary);
        }

        .pf-text-danger {
            color: var(--ecommerce-danger);
        }

        .pf-text-success {
            color: var(--ecommerce-success);
        }

        .pf-btn-primary {
            background: var(--ecommerce-primary);
            color: #fff;
            border-radius: 10px;
            font-size: 12px;
            font-weight: bold;
            padding: 8px 16px;
            transition: background .2s, transform .2s;
            box-shadow: var(--ecommerce-shadow-sm);
            cursor: pointer;
        }

        .pf-btn-primary:hover {
            background: var(--ecommerce-primary-dark);
        }

        .pf-btn-danger {
            background: var(--ecommerce-danger);
            color: #fff;
            border-radius: 10px;
            font-size: 12px;
            font-weight: bold;
            padding: 8px 16px;
            transition: background .2s;
            cursor: pointer;
        }

        .pf-btn-danger:hover {
            background: var(--ecommerce-error);
        }

        .pf-btn-danger:disabled {
            background: var(--ecommerce-border-input);
            color: var(--ecommerce-text-muted);
            cursor: not-allowed;
        }

        .pf-btn-ghost {
            background: var(--ecommerce-surface);
            border: 1px solid var(--ecommerce-border-input);
            color: var(--ecommerce-text-secondary);
            border-radius: 10px;
            font-size: 12px;
            font-weight: bold;
            padding: 8px 16px;
            transition: background .2s, border-color .2s;
            cursor: pointer;
        }

        .pf-btn-ghost:hover {
            background: var(--ecommerce-bg);
            border-color: var(--ecommerce-sage);
        }

        .pf-input {
            width: 100%;
            padding: 10px 16px;
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 10px;
            background: var(--ecommerce-bg);
            font-size: 13px;
            color: var(--ecommerce-text-secondary);
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .pf-input:focus {
            border-color: var(--ecommerce-sage);
            background: var(--ecommerce-surface);
            box-shadow: 0 0 0 3px var(--ecommerce-focus-ring);
        }

        .pf-input::placeholder {
            color: var(--ecommerce-text-placeholder);
        }

        .pf-checkbox {
            accent-color: var(--ecommerce-primary);
            cursor: pointer;
        }

        .pf-badge-success {
            background: var(--ecommerce-success-bg);
            color: var(--ecommerce-success);
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pf-badge-danger {
            background: var(--ecommerce-danger-soft);
            color: var(--ecommerce-danger);
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pf-badge-primary {
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary-dark);
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pf-dot-success {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--ecommerce-success);
            flex-shrink: 0;
        }

        .pf-dot-danger {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--ecommerce-danger);
            flex-shrink: 0;
        }

        .pf-dot-primary {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--ecommerce-sage);
            flex-shrink: 0;
        }

        .pf-table-head {
            background: var(--ecommerce-bg);
            border-bottom: 1px solid var(--ecommerce-border-light);
            color: var(--ecommerce-text-muted);
        }

        .pf-table-row {
            transition: background .15s;
            border-color: var(--ecommerce-border-light);
        }

        .pf-table-row:hover {
            background: var(--ecommerce-primary-soft);
        }

        .pf-thumb {
            background: var(--ecommerce-bg);
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 12px;
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-thumb:hover {
            border-color: var(--ecommerce-sage);
        }

        .pf-thumb-placeholder svg {
            fill: var(--ecommerce-border-dashed);
        }

        .pf-subcat-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: bold;
            color: var(--ecommerce-primary);
            background: var(--ecommerce-primary-soft);
            border: none;
            cursor: pointer;
            transition: background .2s;
        }

        .pf-subcat-btn:hover {
            background: var(--ecommerce-primary-muted);
        }

        .pf-subcat-btn svg {
            fill: currentColor;
        }

        .pf-subcat-list {
            background: var(--ecommerce-surface);
            border: 1px solid var(--ecommerce-border-input);
            border-radius: 12px;
            box-shadow: var(--ecommerce-shadow-lg);
            position: absolute;
            width: 14rem;
            top: 100%;
            margin-top: 4px;
            right: 0;
            max-height: 0;
            overflow: hidden;
            transition: all .3s;
            opacity: 0;
            visibility: hidden;
            z-index: 20;
            display: flex;
            flex-direction: column;
        }

        .pf-subcat-list.is-open {
            opacity: 1;
            visibility: visible;
            max-height: 15rem;
        }

        .pf-subcat-list ul {
            width: 100%;
            overflow: auto;
            max-height: 15rem;
        }

        .pf-subcat-list li {
            width: 100%;
            padding: 8px 12px;
            font-size: 11px;
            color: var(--ecommerce-text-secondary);
            text-align: right;
            transition: background .15s;
            display: flex;
            align-items: center;
            gap: 8px;
            border-bottom: 1px solid var(--ecommerce-border-light);
        }

        .pf-subcat-list li:last-child {
            border-bottom: 0;
        }

        .pf-subcat-list li:hover {
            background: var(--ecommerce-primary-soft);
        }

        .pf-action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all .2s;
            cursor: pointer;
            border: none;
        }

        .pf-action-view {
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary);
        }

        .pf-action-view:hover {
            background: var(--ecommerce-primary);
            color: #fff;
        }

        .pf-action-edit {
            background: var(--ecommerce-success-bg);
            color: var(--ecommerce-success);
        }

        .pf-action-edit:hover {
            background: var(--ecommerce-success);
            color: #fff;
        }

        .pf-action-delete {
            background: var(--ecommerce-danger-soft);
            color: var(--ecommerce-danger);
        }

        .pf-action-delete:hover {
            background: var(--ecommerce-danger);
            color: #fff;
        }

        .pf-modal-backdrop {
            background: rgba(52, 75, 67, 0.55);
            backdrop-filter: blur(4px);
        }

        .pf-modal {
            background: var(--ecommerce-surface);
            border-radius: 16px;
            box-shadow: var(--ecommerce-shadow-lg);
        }

        .pf-modal-header {
            color: #fff;
            flex-shrink: 0;
        }

        .pf-modal-icon-circle {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.20);
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(4px);
        }

        .pf-modal-icon-circle svg {
            fill: #fff;
        }

        .pf-modal-close {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background .2s;
            cursor: pointer;
            border: none;
        }

        .pf-modal-close:hover {
            background: rgba(255, 255, 255, 0.30);
        }

        .pf-modal-close svg {
            fill: #fff;
        }

        .pf-modal-content {
            background: var(--ecommerce-bg);
            overflow: auto;
        }

        .pf-modal-card {
            background: var(--ecommerce-surface);
            border: 1px solid var(--ecommerce-border-light);
            border-radius: 12px;
            box-shadow: var(--ecommerce-shadow-sm);
            padding: 16px;
            transition: all .2s;
        }

        .pf-modal-card:hover {
            box-shadow: var(--ecommerce-shadow-md);
            border-color: var(--ecommerce-border-soft);
        }

        .pf-modal-footer {
            background: var(--ecommerce-surface);
            border-top: 1px solid var(--ecommerce-border-light);
            flex-shrink: 0;
        }

        .pf-toast {
            background: var(--ecommerce-surface);
            border: 1px solid var(--ecommerce-border-soft);
            border-radius: 12px;
            box-shadow: var(--ecommerce-shadow-lg);
        }

        .pf-toast-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--ecommerce-success-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .pf-toast-icon svg {
            fill: var(--ecommerce-success);
        }

        .pf-empty-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--ecommerce-primary-soft);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-empty-icon svg {
            fill: var(--ecommerce-sage);
        }

        .pf-attr-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: bold;
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary-dark);
            border: 1px solid var(--ecommerce-primary-muted);
            transition: background .2s;
        }

        .pf-attr-chip:hover {
            background: var(--ecommerce-primary-muted);
        }

        .pf-attr-chip .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--ecommerce-sage);
            flex-shrink: 0;
        }

        .pf-edit-attr-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pf-edit-attr-row .attr-key {
            flex: 1;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid var(--ecommerce-border-input);
            background: var(--ecommerce-bg);
            font-size: 13px;
            color: var(--ecommerce-text-secondary);
            outline: none;
            transition: all .15s;
        }

        .pf-edit-attr-row .attr-key:focus {
            background: var(--ecommerce-surface);
            border-color: var(--ecommerce-sage);
            box-shadow: 0 0 0 3px var(--ecommerce-focus-ring);
        }

        .pf-edit-attr-row .remove-edit-attribute-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--ecommerce-danger-soft);
            color: var(--ecommerce-danger);
            border: none;
            cursor: pointer;
            transition: all .15s;
        }

        .pf-edit-attr-row .remove-edit-attribute-btn:hover {
            background: var(--ecommerce-danger);
            color: #fff;
        }

        .pf-edit-attr-row .remove-edit-attribute-btn svg {
            fill: currentColor;
        }

        .pf-add-attr-btn {
            margin-top: 12px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px;
            border-radius: 8px;
            border: 2px dashed var(--ecommerce-primary-muted);
            background: transparent;
            font-size: 11px;
            font-weight: bold;
            color: var(--ecommerce-primary);
            cursor: pointer;
            transition: all .2s;
        }

        .pf-add-attr-btn:hover {
            border-color: var(--ecommerce-primary);
            background: var(--ecommerce-primary-soft);
        }

        .pf-add-attr-btn svg {
            fill: currentColor;
        }

        .pf-file-input {
            width: 100%;
            font-size: 11px;
            color: var(--ecommerce-text-secondary);
            background: var(--ecommerce-bg);
            border-radius: 10px;
            padding: 6px;
            cursor: pointer;
            outline: none;
        }

        .pf-file-input::file-selector-button {
            margin-left: 12px;
            padding: 8px 16px;
            border-radius: 8px;
            border: 0;
            background: var(--ecommerce-primary-soft);
            color: var(--ecommerce-primary-dark);
            font-size: 11px;
            font-weight: bold;
            cursor: pointer;
            transition: background .15s;
        }

        .pf-file-input::file-selector-button:hover {
            background: var(--ecommerce-primary-muted);
        }

        .pf-switch-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            border-radius: 12px;
            background: var(--ecommerce-bg);
            padding: 12px;
            margin-top: 12px;
        }

        .pf-switch-row .label {
            font-size: 13px;
            font-weight: bold;
            color: var(--ecommerce-text-secondary);
        }

        .pf-checkbox-lg {
            width: 20px;
            height: 20px;
            accent-color: var(--ecommerce-primary);
            cursor: pointer;
        }

        .pf-delete-icon-circle {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: var(--ecommerce-danger-soft);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-delete-icon-circle svg {
            fill: var(--ecommerce-danger);
        }

        .pf-preview-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid var(--ecommerce-border-input);
        }

        .pf-img-remove-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: var(--ecommerce-danger-soft);
            color: var(--ecommerce-danger);
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: all .15s;
        }

        .pf-img-remove-btn:hover {
            background: var(--ecommerce-danger);
            color: #fff;
        }

        .pf-img-remove-btn svg {
            fill: currentColor;
        }

        /* ===== بهبود ظاهر جدول دسته‌بندی ===== */

        .pf-card {
            border-radius: 20px;
            border-color: #E9E2D9;
            box-shadow: 0 8px 30px rgba(52, 75, 67, 0.06);
        }

        .pf-table-head {
            background: #F8F7F3;
            padding-top: 16px;
            padding-bottom: 16px;
            color: #718078;
        }

        .pf-table-row {
            min-height: 82px;
            background: #fff;
            border-bottom: 1px solid #F1EEE8;
            transition: background .2s ease, box-shadow .2s ease;
        }

        .pf-table-row:hover {
            background: #F8FBF8;
            box-shadow: inset -3px 0 0 #95ADA2;
        }

        .pf-thumb {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            border: 1px solid #EAEDE8;
            background: #F7F8F5;
            transition: all .2s ease;
        }

        .pf-table-row:hover .pf-thumb {
            border-color: #95ADA2;
            transform: translateY(-1px);
        }

        .pf-thumb-placeholder svg {
            width: 21px;
            height: 21px;
        }

        .pf-subcat-btn {
            padding: 7px 12px;
            border-radius: 9px;
            background: #EDF3EF;
            font-size: 11px;
            transition: all .2s ease;
        }

        .pf-subcat-btn:hover {
            background: #DCE8DF;
            transform: translateY(-1px);
        }

        .pf-badge-success,
        .pf-badge-danger {
            padding: 6px 11px;
            font-size: 11px;
            border-radius: 8px;
        }

        .pf-action-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            transition: all .2s ease;
        }

        .pf-action-btn:hover {
            transform: translateY(-2px);
        }

        .pf-subcat-list {
            border-radius: 14px;
            padding: 5px;
            box-shadow: 0 12px 35px rgba(52, 75, 67, .12);
        }

        .pf-subcat-list li {
            padding: 11px 12px;
            border-radius: 8px;
            border-bottom: none;
        }

        .pf-checkbox {
            width: 16px;
            height: 16px;
            accent-color: #4C6B62;
        }

        /* نمایش بهتر در موبایل */
        @media (max-width: 768px) {
            .pf-table-row {
                min-height: 76px;
            }

            .pf-thumb {
                width: 44px;
                height: 44px;
            }

            .pf-action-btn {
                width: 36px;
                height: 36px;
            }
        }
    </style>

    {{-- پیام موفقیت --}}
    @if (session('message'))
        <div id="flash-message"
            class="pf-toast py-3 px-5 fixed top-6 left-6 z-50
                   flex items-center gap-3 transition-all duration-300">
            <span class="pf-toast-icon">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 512 512">
                    <path
                        d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z" />
                </svg>
            </span>
            <span class="font-bold text-sm pf-text-secondary">{{ session('message') }}</span>
            <button onclick="this.parentElement.remove()" class="pf-text-muted hover:pf-text-secondary mr-2">✕</button>
        </div>
    @endif

    <div class="w-full pb-6">
        <div class="pf-card pf-surface-gradient overflow-hidden">

            {{-- هدر --}}
            <div
                class="px-5 py-4 flex flex-row justify-between items-center gap-3 flex-wrap pf-header-gradient border-b border-[#F0EAE2]">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 pf-icon-box">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 512 512">
                            <path
                                d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="text-base font-bold pf-text">لیست دسته‌بندی‌ها</h2>
                        <p class="text-xs pf-text-muted mt-0.5">مدیریت و سازمان‌دهی دسته‌ها</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 flex-wrap">
                    <span id="selected-count" class="hidden text-xs font-medium pf-badge-primary"></span>
                    <label
                        class="flex items-center gap-2 px-3 py-2 rounded-lg bg-white border border-[#E8E3DA] cursor-pointer hover:border-[#95ADA2] transition-colors">
                        <input type="checkbox" id="all" class="pf-checkbox w-4 h-4">
                        <span class="text-xs pf-text-secondary select-none">انتخاب همه</span>
                    </label>
                    <button type="button" id="bulk-delete-btn" disabled class="pf-btn-danger flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5 fill-current" viewBox="0 0 448 512">
                            <path
                                d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                        </svg>
                        حذف
                    </button>
                </div>
            </div>

            {{-- هدر ستون‌ها + ردیف‌ها --}}
            <div class="w-full overflow-x-auto [&::-webkit-scrollbar]:hidden">
                <div class="min-w-[700px]">
                    <div class="grid grid-cols-[40px_1fr_180px] items-center pl-4 pr-2 gap-2 row-item pf-table-head text-[11px] font-bold uppercase tracking-wide">
                        <div class="text-center">#</div>
                        <div class="">دسته‌بندی</div>
                        {{-- <div class="col-span-3 text-center">زیر دسته‌ها</div> --}}
                        {{-- <div class="col-span-2 text-center">نمایش در خانه</div> --}}
                        <div class="text-center">عملیات</div>
                    </div>

                    <div class="divide-y divide-[#F0EAE2]">
                        @php $i = 1; @endphp
                        @forelse ($categories as $category)
                            <div class="pf-table-row grid grid-cols-[40px_1fr_180px] items-center pl-4 pr-2 py-3 gap-2 row-item">
                                <div class=" flex items-center justify-center gap-2">
                                    <input type="checkbox" class="check pf-checkbox w-4 h-4" name="categories[]"
                                        value="{{ $category->id }}">
                                    <span class="text-xs pf-text-muted tabular-nums in-fa">{{ $i }}</span>
                                </div>

                                <div class=" flex items-center gap-3 min-w-0 in-fa"
                                    style="padding-right: {{ ($category->level ?? 0) * 24 }}px;">

                                    <div class="pf-thumb w-12 h-12">
                                        @if ($category->image)
                                            <img class="w-full h-full object-cover"
                                                src="{{ asset('storage/' . $category->image) }}"
                                                alt="{{ $category->title }}" loading="lazy">
                                        @else
                                            <span class="pf-thumb-placeholder">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                                    viewBox="0 0 512 512">
                                                    <path
                                                        d="M0 96C0 60.7 28.7 32 64 32H196.1c19.1 0 37.4 7.6 50.9 21.1L289.9 96H448c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96z" />
                                                </svg>
                                            </span>
                                        @endif
                                    </div>

                                    <div class="min-w-0">

                                        <div class="flex items-center gap-2">

                                            {{-- @if (($category->level ?? 0) > 0)
                                                <span class="text-[#95ADA2] text-sm">└</span>
                                            @else
                                                <span class="w-2 h-2 rounded-full bg-[#4C6B62] shrink-0"></span>
                                            @endif --}}

                                            <p class="text-sm font-bold pf-text truncate" title="{{ $category->title }}">
                                                {{ $category->title }}
                                            </p>

                                        </div>

                                        <p class="text-[11px] pf-text-muted mt-1 in-fa">
                                            {{-- شناسه: {{ $category->id }} --}}
                                            @if (($category->level ?? 0) > 0)
                                                {{-- <span class="mx-1">•</span> --}}
                                                سطح {{ $category->level + 1 }}
                                            @else
                                                {{-- <span class="mx-1">•</span> --}}
                                               سطح 1
                                            @endif
                                        </p>

                                    </div>
                                </div>

                                {{-- <div class="col-span-3 flex justify-center relative">
                                    @if ($category->children->isNotEmpty())
                                        <button type="button" class="pf-subcat-btn subCats-btn" aria-expanded="false">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 448 512">
                                                <path
                                                    d="M201.4 342.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 274.7 86.6 137.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z" />
                                            </svg>
                                            {{ $category->children->count() }} زیردسته
                                        </button>
                                        <ul class="pf-subcat-list subCats-list">
                                            <div class="w-full overflow-auto max-h-60">
                                                @foreach ($category->children as $child)
                                                    <li>
                                                        <span class="pf-dot-primary"></span>
                                                        {{ $child->title }}
                                                    </li>
                                                @endforeach
                                            </div>
                                        </ul>
                                    @else
                                        <span class="text-xs pf-text-muted">—</span>
                                    @endif
                                </div> --}}

                                {{-- <div class="col-span-2 flex justify-center">
                                    @if ($category->show_in_home == 1)
                                        <span class="pf-badge-success">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 fill-current"
                                                viewBox="0 0 448 512">
                                                <path
                                                    d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.2 0z" />
                                            </svg>
                                        </span>
                                    @else
                                        <span class="pf-badge-danger">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 fill-current"
                                                viewBox="0 0 384 512">
                                                <path
                                                    d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3l105.4 105.4c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256l105.3-105.4z" />
                                            </svg>
                                        </span>
                                    @endif
                                </div> --}}

                                <div class=" flex items-center justify-center gap-1.5">
                                    @can('access', ['create_category'])
                                        <button type="button" data-action="add-sub" data-id="{{ $category->id }}" title="ایجاد زیردسته" data-title="{{ $category->title }}"
                                            class="pf-action-btn pf-action-view">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 fill-current"
                                                viewBox="0 0 448 512">
                                                <path
                                                    d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32v144H48c-17.7 0-32 14.3-32 32s14.3 32 32 32h144v144c0 17.7 14.3 32 32 32s32-14.3 32-32V288h144c17.7 0 32-14.3 32-32s-14.3-32-32-32H256V80z" />
                                            </svg>
                                        </button>
                                    @endcan
                                    @can('access', ['single_category'])
                                        <button type="button" data-action="show" data-id="{{ $category->id }}" title="مشاهده"
                                            class="pf-action-btn pf-action-view">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 fill-current"
                                                viewBox="0 0 576 512">
                                                <path
                                                    d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z" />
                                            </svg>
                                        </button>
                                    @endcan
                                    @can('access', ['edit_category'])
                                        <button type="button" data-action="edit" data-id="{{ $category->id }}" title="ویرایش"
                                            class="pf-action-btn pf-action-edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 fill-current"
                                                viewBox="0 0 512 512">
                                                <path
                                                    d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.7 15.7-7.4 21.9-13.5L437.7 172.3 339.7 74.3 172.4 241.7zM96 64C43 64 0 107 0 160V416c0 53 43 96 96 96H352c53 0 96-43 96-96V320c0-17.7-14.3-32-32-32s-32 14.3-32 32v96c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V160c0-17.7 14.3-32 32-32h96c17.7 0 32-14.3 32-32s-14.3-32-32-32H96z" />
                                            </svg>
                                        </button>
                                    @endcan
                                    @can('access', ['delete_category'])
                                        <button type="button" data-action="delete" data-id="{{ $category->id }}"
                                            data-title="{{ $category->title }}" title="حذف"
                                            class="pf-action-btn pf-action-delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 fill-current"
                                                viewBox="0 0 448 512">
                                                <path
                                                    d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                                            </svg>
                                        </button>
                                    @endcan
                                </div>
                            </div>
                            @php $i++; @endphp
                        @empty
                            <div class="w-full py-20 flex flex-col items-center justify-center gap-4">
                                <div class="pf-empty-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10" viewBox="0 0 512 512">
                                        <path
                                            d="M0 96C0 60.7 28.7 32 64 32H196.1c19.1 0 37.4 7.6 50.9 21.1L289.9 96H448c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96zM64 80c-8.8 0-16 7.2-16 16V416c0 8.8 7.2 16 16 16H448c8.8 0 16-7.2 16-16V160c0-8.8-7.2-16-16-16H289.9c-10.6 0-20.7-4.2-28.3-11.7l-42.9-42.9c-3.8-3.8-8.9-5.4-14.1-5.4H64zM176 256a16 16 0 1 1 32 0v48h48a16 16 0 1 1 0 32H208v48a16 16 0 1 1 -32 0V336H128a16 16 0 1 1 0-32h48V256z" />
                                    </svg>
                                </div>
                                <div class="text-center">
                                    <p class="text-sm font-bold pf-text-secondary">هنوز دسته‌بندی‌ای ثبت نشده</p>
                                    <p class="text-xs pf-text-muted mt-1">اولین دسته‌بندی خود را بسازید</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════ پاپ‌آپ مشاهده ═══════════════ --}}
    <div id="showSinglePopup" class="fixed inset-0 z-50 invisible opacity-0 transition-all duration-300">
        <div class="size-full relative flex items-center justify-center p-4">
            <div class="absolute inset-0 pf-modal-backdrop" data-close="show"></div>

            <div class="relative w-full max-w-3xl pf-modal max-h-[90vh] overflow-hidden flex flex-col"
                id="showSingleContent">

                {{-- هدر --}}
                <div class="flex items-center justify-between gap-3 px-6 py-4 pf-modal-header pf-modal-gradient shrink-0">
                    <div class="flex items-center gap-3">
                        <span class="pf-modal-icon-circle">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 576 512">
                                <path
                                    d="M288 32c-80.8 0-145.5 36.8-192.6 80.6C48.6 156 17.3 208 2.5 243.7c-3.3 7.9-3.3 16.7 0 24.6C17.3 304 48.6 356 95.4 399.4C142.5 443.2 207.2 480 288 480s145.5-36.8 192.6-80.6c46.8-43.5 78.1-95.4 93-131.1c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C433.5 68.8 368.8 32 288 32zM144 256a144 144 0 1 1 288 0 144 144 0 1 1 -288 0zm144-64c0 35.3-28.7 64-64 64c-7.1 0-13.9-1.2-20.3-3.3c-5.5-1.8-11.9 1.6-11.7 7.4c.3 6.9 1.3 13.8 3.2 20.7c13.7 51.2 66.4 81.6 117.6 67.9s81.6-66.4 67.9-117.6c-11.1-41.5-47.8-69.4-88.6-71.1c-5.8-.2-9.2 6.1-7.4 11.7c2.1 6.4 3.3 13.2 3.3 20.3z" />
                            </svg>
                        </span>
                        <div>
                            <h3 class="font-bold text-base">جزئیات دسته‌بندی</h3>
                            <p class="text-xs text-white/80 mt-0.5">اطلاعات کامل این دسته</p>
                        </div>
                    </div>
                    <button type="button" data-close="show" class="pf-modal-close" aria-label="بستن">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 384 512">
                            <path
                                d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z" />
                        </svg>
                    </button>
                </div>

                {{-- محتوا --}}
                <div class="pf-modal-content p-6 flex flex-col gap-5">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="pf-modal-card">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="pf-icon-box w-7 h-7">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 448 512">
                                        <path
                                            d="M0 64C0 28.7 28.7 0 64 0H384c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V64z" />
                                    </svg>
                                </span>
                                <h4 class="text-xs font-bold pf-text-primary">عنوان</h4>
                            </div>
                            <p id="singleTitle" class="text-sm font-bold pf-text"></p>
                        </div>

                        <div class="pf-modal-card">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="pf-icon-box-success w-7 h-7">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 448 512">
                                        <path
                                            d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32L109.2 224 214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                                    </svg>
                                </span>
                                <h4 class="text-xs font-bold pf-text-success">دسته والد</h4>
                            </div>
                            <p id="singleParent" class="text-sm font-bold pf-text"></p>
                        </div>
                    </div>

                    <div class="pf-modal-card">
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-sm font-bold pf-text-secondary">نمایش در صفحه اصلی</span>
                            <span id="singleShowInHome"></span>
                        </div>
                    </div>

                    <div class="pf-modal-card">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="pf-icon-box-lavender w-7 h-7">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 448 512">
                                    <path
                                        d="M0 96C0 78.3 14.3 64 32 64H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32s14.3-32 32-32H416c17.7 0 32 14.3 32 32z" />
                                </svg>
                            </span>
                            <h4 class="text-xs font-bold" style="color: var(--ecommerce-lavender);">توضیحات</h4>
                        </div>
                        <div id="singleDesc" class="text-sm pf-text-secondary leading-7 max-h-32 overflow-auto"></div>
                    </div>

                    <div class="pf-modal-card">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="pf-icon-box-accent w-7 h-7">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 448 512">
                                    <path
                                        d="M96 0C43 0 0 43 0 96V416c0 53 43 96 96 96H384h32c17.7 0 32-14.3 32-32s-14.3-32-32-32V384c17.7 0 32-14.3 32-32V32c0-17.7-14.3-32-32-32H384 96zm0 384H352v64H96c-17.7 0-32-14.3-32-32s14.3-32 32-32zm32-240c0-8.8 7.2-16 16-16H336c8.8 0 16 7.2 16 16s-7.2 16-16 16H144c-8.8 0-16-7.2-16-16zm16 48H336c8.8 0 16 7.2 16 16s-7.2 16-16 16H144c-8.8 0-16-7.2-16-16s7.2-16 16-16z" />
                                </svg>
                            </span>
                            <h4 class="text-xs font-bold" style="color: var(--ecommerce-accent);">زیر دسته‌ها</h4>
                        </div>
                        <div id="singleChildren"
                            class="text-sm pf-text-secondary max-h-40 overflow-auto flex flex-wrap gap-2"></div>
                    </div>

                    {{-- ویژگی‌ها --}}
                    <div class="pf-modal-card">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2">
                                <span class="pf-icon-box w-7 h-7">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 512 512">
                                        <path
                                            d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM192 224c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM192 384c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z" />
                                    </svg>
                                </span>
                                <h4 class="text-xs font-bold pf-text-primary">ویژگی‌ها</h4>
                            </div>
                            <span id="singleAttributesCount" class="text-[11px] pf-text-muted">۰ مورد</span>
                        </div>
                        <div id="singleAttributes" class="flex flex-wrap gap-2 text-sm pf-text-secondary"></div>
                    </div>

                    <div class="pf-modal-card">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="pf-icon-box-accent w-7 h-7">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 512 512">
                                    <path
                                        d="M0 96C0 60.7 28.7 32 64 32H448c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96zM323.8 202.5c-4.5-6.6-11.9-10.5-19.8-10.5s-15.4 3.9-19.8 10.5l-87 127.6L170.7 297c-4.6-5.7-11.5-9-18.7-9s-14.2 3.3-18.7 9l-64 80c-5.8 7.2-6.9 17.1-2.9 25.4s12.4 13.6 21.6 13.6h96 32H424c8.9 0 17.1-4.9 21.2-12.8s3.6-17.4-1.4-24.7l-120-176zM112 192a48 48 0 1 0 0-96 48 48 0 1 0 0 96z" />
                                </svg>
                            </span>
                            <h4 class="text-xs font-bold" style="color: var(--ecommerce-accent);">تصویر</h4>
                        </div>
                        <div id="singleImg" class="flex justify-center"></div>
                    </div>
                </div>

                {{-- فوتر --}}
                <div class="px-6 py-3 pf-modal-footer flex justify-end shrink-0">
                    <button type="button" data-close="show" class="pf-btn-ghost">بستن</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════ پاپ‌آپ ویرایش ═══════════════ --}}
    <div id="editFormPopup" class="fixed inset-0 z-50 invisible opacity-0 transition-all duration-300">
        <div class="size-full relative flex items-center justify-center p-4">
            <div class="absolute inset-0 pf-modal-backdrop" data-close="edit"></div>

            <div class="relative w-full max-w-2xl pf-modal max-h-[90vh] overflow-hidden flex flex-col">

                {{-- هدر --}}
                <div
                    class="flex items-center justify-between gap-3 px-6 py-4 pf-modal-header pf-modal-gradient-accent shrink-0">
                    <div class="flex items-center gap-3">
                        <span class="pf-modal-icon-circle">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 512 512">
                                <path
                                    d="M471.6 21.7c-21.9-21.9-57.3-21.9-79.2 0L362.3 51.7l97.9 97.9 30.1-30.1c21.9-21.9 21.9-57.3 0-79.2L471.6 21.7zm-299.2 220c-6.1 6.1-10.8 13.6-13.5 21.9l-29.6 88.8c-2.9 8.6-.6 18.1 5.8 24.6s15.9 8.7 24.6 5.8l88.8-29.6c8.2-2.7 15.7-7.4 21.9-13.5L437.7 172.3 339.7 74.3 172.4 241.7zM96 64C43 64 0 107 0 160V416c0 53 43 96 96 96H352c53 0 96-43 96-96V320c0-17.7-14.3-32-32-32s-32 14.3-32 32v96c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V160c0-17.7 14.3-32 32-32h96c17.7 0 32-14.3 32-32s-14.3-32-32-32H96z" />
                            </svg>
                        </span>
                        <div>
                            <h3 class="font-bold text-base">ویرایش دسته‌بندی</h3>
                            <p class="text-xs text-white/80 mt-0.5">اطلاعات و ویژگی‌ها را به‌روزرسانی کنید</p>
                        </div>
                    </div>
                    <button type="button" data-close="edit" class="pf-modal-close" aria-label="بستن">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 384 512">
                            <path
                                d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z" />
                        </svg>
                    </button>
                </div>

                {{-- محتوا --}}
                <div class="pf-modal-content p-6">
                    <form action="{{ route('category.update') }}" method="post" enctype="multipart/form-data"
                        class="flex flex-col gap-4" id="editForm">
                        @csrf
                        <input type="hidden" name="cat_id" id="cat_id">

                        {{-- عنوان --}}
                        <div class="pf-modal-card">
                            <label for="catTitle" class="flex items-center gap-2 mb-3">
                                <span class="pf-icon-box w-7 h-7">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 448 512">
                                        <path
                                            d="M0 64C0 28.7 28.7 0 64 0H384c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V64z" />
                                    </svg>
                                </span>
                                <span class="text-xs font-bold pf-text-secondary">عنوان دسته‌بندی <span
                                        class="pf-text-danger">*</span></span>
                            </label>
                            <input type="text" name="title" id="catTitle" placeholder="نام دسته را وارد کنید"
                                required class="pf-input">
                        </div>

                        {{-- توضیحات --}}
                        <div class="pf-modal-card">
                            <label for="cat_desc" class="flex items-center gap-2 mb-3">
                                <span class="pf-icon-box-lavender w-7 h-7">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 448 512">
                                        <path
                                            d="M0 96C0 78.3 14.3 64 32 64H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32s14.3-32 32-32H416c17.7 0 32 14.3 32 32z" />
                                    </svg>
                                </span>
                                <span class="text-xs font-bold pf-text-secondary">توضیحات</span>
                            </label>
                            <textarea name="description" id="cat_desc" placeholder="توضیحات دسته را وارد کنید" rows="3"
                                class="pf-input resize-none"></textarea>
                        </div>

                        {{-- والد + تصویر --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="pf-modal-card">
                                <label for="editParentSearch" class="mb-2 text-sm font-bold text-[#4C6B62]">
                                    دسته والد:
                                </label>

                                <div class="relative">

                                    <!-- فیلد جستجو -->
                                    <div class="relative">

                                        <input type="text" id="editParentSearch" placeholder="جستجوی نام دسته..."
                                            autocomplete="off"
                                            class="w-full bg-[#FBF6EF] border border-[#E8E2D9] py-3 pr-11 pl-4 rounded-xl text-sm text-[#29251F] outline-none transition-all focus:border-[#4C6B62] focus:ring-4 focus:ring-[#4C6B62]/10">

                                        <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-[#7B8495]"
                                            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">

                                            <circle cx="11" cy="11" r="7" />
                                            <path d="m16 16 4 4" />

                                        </svg>

                                    </div>

                                    <!-- لیست دسته‌ها -->
                                    <div id="editParentDropdown"
                                        class="hidden absolute top-full right-0 left-0 mt-2 bg-white border border-[#E8E2D9] rounded-xl shadow-xl z-50 max-h-60 overflow-y-auto">

                                        <!-- گزینه دسته اصلی -->
                                        <div class="edit-parent-option px-4 py-3 text-sm cursor-pointer hover:bg-[#FBF6EF] transition"
                                            data-value="0" data-title="">
                                            <span class="block text-xs text-[#7B8495] mt-1">ایجاد دسته اصلی</span>
                                        </div>

                                        <!-- دسته‌ها با جاوااسکریپت اضافه می‌شوند -->

                                        <div id="editParentEmpty"
                                            class="hidden px-4 py-5 text-center text-xs text-[#7B8495]">

                                            دسته‌ای با این نام پیدا نشد.

                                        </div>

                                    </div>

                                </div>

                                <!-- مقدار واقعی که به کنترلر ارسال می‌شود -->
                                <input type="hidden" name="parent_id" id="edit_parent_id" value="0">

                                <!-- نمایش دسته انتخاب‌شده -->
                                <div id="editSelectedParent" class="mt-2 text-xs text-[#4C6B62]"></div>

                            </div>

                            <div class="pf-modal-card">
                                <label for="image" class="flex items-center gap-2 mb-3">
                                    <span class="pf-icon-box-accent w-7 h-7">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5"
                                            viewBox="0 0 512 512">
                                            <path
                                                d="M0 96C0 60.7 28.7 32 64 32H448c35.3 0 64 28.7 64 64V416c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V96zM323.8 202.5c-4.5-6.6-11.9-10.5-19.8-10.5s-15.4 3.9-19.8 10.5l-87 127.6L170.7 297c-4.6-5.7-11.5-9-18.7-9s-14.2 3.3-18.7 9l-64 80c-5.8 7.2-6.9 17.1-2.9 25.4s12.4 13.6 21.6 13.6h96 32H424c8.9 0 17.1-4.9 21.2-12.8s3.6-17.4-1.4-24.7l-120-176zM112 192a48 48 0 1 0 0-96 48 48 0 1 0 0 96z" />
                                        </svg>
                                    </span>
                                    <span class="text-xs font-bold pf-text-secondary">تصویر دسته‌بندی</span>
                                </label>
                                <input type="file" name="image" id="image" accept="image/*"
                                    class="pf-file-input">
                            </div>
                        </div>

                        {{-- پیش‌نمایش تصویر فعلی --}}
                        <div id="cat_img" class="relative hidden"></div>
                        <div class="pf-switch-row">
                            <span class="label">نمایش در صفحه اصلی</span>
                            <input type="checkbox" name="show_in_home" value="1" id="edit_show_in_home"
                                class="pf-checkbox-lg">
                        </div>

                        {{-- ویژگی‌ها --}}
                        <div class="pf-modal-card">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2">
                                    <span class="pf-icon-box w-7 h-7">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5"
                                            viewBox="0 0 512 512">
                                            <path
                                                d="M40 48C26.7 48 16 58.7 16 72v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V72c0-13.3-10.7-24-24-24H40zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM192 224c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM192 384c-17.7 0-32 14.3-32 32s14.3 32 32 32H480c17.7 0 32-14.3 32-32s-14.3-32-32-32H192zM16 232v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V232c0-13.3-10.7-24-24-24H40c-13.3 0-24 10.7-24 24zM40 368c-13.3 0-24 10.7-24 24v48c0 13.3 10.7 24 24 24H88c13.3 0 24-10.7 24-24V392c0-13.3-10.7-24-24-24H40z" />
                                        </svg>
                                    </span>
                                    <span class="text-xs font-bold pf-text-secondary">ویژگی‌ها</span>
                                </div>
                                <span id="edit-attributes-count" class="text-[11px] pf-text-muted">۰ مورد</span>
                            </div>

                            <div id="edit-attributes-list" class="flex flex-col gap-2"></div>

                            <button type="button" id="edit-add-attribute-btn" class="pf-add-attr-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" viewBox="0 0 448 512">
                                    <path
                                        d="M248 72c0-13.3-10.7-24-24-24s-24 10.7-24 24V232H40c-13.3 0-24 10.7-24 24s10.7 24 24 24H200V440c0 13.3 10.7 24 24 24s24-10.7 24-24V280H408c13.3 0 24-10.7 24-24s-10.7-24-24-24H248V72z" />
                                </svg>
                                افزودن ویژگی
                            </button>

                            {{-- تمپلیت ردیف ویژگی --}}
                            <template id="edit-attribute-row-template">
                                <div class="edit-attribute-row pf-edit-attr-row">
                                    <input type="hidden" name="attributes[__i__][id]" class="attr-id">
                                    <input type="text" name="attributes[__i__][key]" placeholder="مثلاً: جنس، سایز..."
                                        class="attr-key" />
                                    <button type="button" class="remove-edit-attribute-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5"
                                            viewBox="0 0 448 512">
                                            <path
                                                d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z" />
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </div>
                    </form>
                </div>

                {{-- فوتر --}}
                <div class="px-6 py-3 pf-modal-footer flex justify-end gap-2 shrink-0">
                    <button type="button" data-close="edit" class="pf-btn-ghost">انصراف</button>
                    <button type="submit" form="editForm" class="pf-btn-primary flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" style="fill: #fff;"
                            viewBox="0 0 448 512">
                            <path
                                d="M64 32C28.7 32 0 60.7 0 96V416c0 35.3 28.7 64 64 64H384c35.3 0 64-28.7 64-64V173.3c0-17-6.7-33.3-18.7-45.3L352 50.7C340 38.7 323.7 32 306.7 32H64zm0 96c0-17.7 14.3-32 32-32H288c17.7 0 32 14.3 32 32v64c0 17.7-14.3 32-32 32H96c-17.7 0-32-14.3-32-32V128zM224 288a64 64 0 1 1 0 128 64 64 0 1 1 0-128z" />
                        </svg>
                        ذخیره تغییرات
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    @include('admin.category.addSubCategory')

    {{-- ═══════════════ پاپ‌آپ تأیید حذف ═══════════════ --}}
    <div id="confirmDeletePopup" class="fixed inset-0 z-50 invisible opacity-0 transition-all duration-300">
        <div class="size-full relative flex items-center justify-center p-4">
            <div class="absolute inset-0 pf-modal-backdrop" data-close="delete"></div>
            <div class="w-full md:w-1/2 xl:w-1/3 pf-modal p-6 z-1">
                <div class="flex flex-col items-center text-center gap-4">
                    <div class="pf-delete-icon-circle">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" viewBox="0 0 512 512">
                            <path
                                d="M256 32c14.2 0 27.3 7.5 34.5 19.8l216 368c7.3 12.4 7.3 27.7 .2 40.1S486.3 480 472 480H40c-14.3 0-27.6-7.7-34.7-20.1s-7-27.8 .2-40.1l216-368C228.7 39.5 241.8 32 256 32zm0 128c-13.3 0-24 10.7-24 24V296c0 13.3 10.7 24 24 24s24-10.7 24-24V184c0-13.3-10.7-24-24-24zm32 224a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z" />
                        </svg>
                    </div>
                    <p class="text-base font-bold pf-text">حذف دسته‌بندی</p>
                    <p class="text-sm pf-text-secondary leading-7">آیا از حذف
                        <span id="confirmDeleteCatName" class="font-bold pf-text"></span>
                        اطمینان دارید؟
                    </p>
                    <p class="text-xs pf-text-muted">این عملیات قابل بازگشت نیست.</p>
                    <div class="flex items-center justify-center gap-3 mt-2 w-full">
                        <a id="yes" href="#" class="flex-1 py-2.5 pf-btn-danger text-center">بله، حذف کن</a>
                        <button type="button" data-close="delete" class="flex-1 py-2.5 pf-btn-ghost">خیر</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════ JavaScript ═══════════════ --}}

        <script>
        (function() {
            'use strict';

            /* ═══ توابع کمکی ═══ */

            // اولین المان مطابق با سلکتور را پیدا می‌کند
            function $(selector, parent) {
                if (parent === undefined) {
                    parent = document;
                }
                return parent.querySelector(selector);
            }

            // همه المان‌های مطابق را به صورت آرایه برمی‌گرداند
            function $$(selector, parent) {
                if (parent === undefined) {
                    parent = document;
                }
                return Array.from(parent.querySelectorAll(selector));
            }

            // اگر مقدار خالی (null یا undefined) بود، مقدار جایگزین را برمی‌گرداند
            function valueOr(value, fallback) {
                if (value === null || value === undefined) {
                    return fallback;
                }
                return value;
            }

            const csrfToken = "{{ csrf_token() }}";
            const storageUrl = "{{ asset('storage') }}/";

            // تبدیل اعداد انگلیسی به فارسی
            function toFa(number) {
                const persianDigits = '۰۱۲۳۴۵۶۷۸۹';
                return number.toString().replace(/\d/g, function(digit) {
                    return persianDigits[digit];
                });
            }

            // متن را امن می‌کند تا کد HTML داخلش اجرا نشود
            function escapeHtml(text) {
                const div = document.createElement('div');
                div.textContent = String(text);
                return div.innerHTML;
            }

            /* ═══ پیام موقت (بعد از ۴ ثانیه محو می‌شود) ═══ */
            const flash = $('#flash-message');
            if (flash) {
                setTimeout(function() {
                    flash.style.opacity = '0';
                    setTimeout(function() {
                        flash.remove();
                    }, 300);
                }, 4000);
            }

            /* ═══ باز و بسته کردن پاپ‌آپ ═══ */
            function openPopup(id) {
                const popup = document.getElementById(id);
                if (!popup) {
                    return;
                }
                popup.classList.remove('invisible', 'opacity-0');
            }

            function closePopup(id) {
                const popup = document.getElementById(id);
                if (!popup) {
                    return;
                }
                popup.classList.add('invisible', 'opacity-0');
            }

            // دکمه‌های بستن
            for (const button of $$('[data-close]')) {
                button.addEventListener('click', function() {
                    const key = button.dataset.close;

                    if (key === 'show') {
                        closePopup('showSinglePopup');
                    }
                    if (key === 'edit') {
                        closePopup('editFormPopup');
                    }
                    if (key === 'delete') {
                        closePopup('confirmDeletePopup');
                    }
                });
            }

            // کلید Escape همه پاپ‌آپ‌ها را می‌بندد
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    closePopup('showSinglePopup');
                    closePopup('editFormPopup');
                    closePopup('confirmDeletePopup');
                }
            });

            /* ═══ انتخاب و حذف گروهی ═══ */
            const allCheck = $('#all');
            const bulkDeleteBtn = $('#bulk-delete-btn');
            const selectedCount = $('#selected-count');

            // همه چک‌باکس‌ها
            function getChecks() {
                return $$('.check');
            }

            // فقط چک‌باکس‌های انتخاب‌شده
            function getSelectedChecks() {
                const selected = [];
                for (const check of getChecks()) {
                    if (check.checked) {
                        selected.push(check);
                    }
                }
                return selected;
            }

            function refreshSelection() {
                const total = getChecks().length;
                const selected = getSelectedChecks().length;

                if (selected > 0) {
                    selectedCount.textContent = toFa(selected) + ' انتخاب شده';
                    selectedCount.classList.remove('hidden');
                    bulkDeleteBtn.disabled = false;
                } else {
                    selectedCount.classList.add('hidden');
                    bulkDeleteBtn.disabled = true;
                }

                // تیک «همه»
                allCheck.checked = selected === total && total > 0;
                // حالت نیمه‌انتخاب
                allCheck.indeterminate = selected > 0 && selected < total;
            }

            allCheck.addEventListener('change', function() {
                for (const check of getChecks()) {
                    check.checked = allCheck.checked;
                }
                refreshSelection();
            });

            document.addEventListener('change', function(event) {
                if (event.target.classList.contains('check')) {
                    refreshSelection();
                }
            });

            // ساخت فرم مخفی و ارسال آیدی‌ها برای حذف
            bulkDeleteBtn.addEventListener('click', function() {
                const checkedItems = getSelectedChecks();
                if (!checkedItems.length) {
                    return;
                }

                const form = document.createElement('form');
                form.method = 'POST';
                form.action = "{{ route('category.bulkDelete') }}";

                let html = '<input type="hidden" name="_token" value="' + csrfToken + '">';
                html += '<input type="hidden" name="_method" value="DELETE">';

                for (const check of checkedItems) {
                    html += '<input type="hidden" name="ids[]" value="' + check.value + '">';
                }

                form.innerHTML = html;
                document.body.appendChild(form);
                form.submit();
            });

            /* ═══ لیست کشویی زیردسته‌ها ═══ */
            function closeAllSubCats() {
                for (const list of $$('.subCats-list')) {
                    list.classList.remove('is-open');
                }
            }

            document.addEventListener('click', function(event) {
                const button = event.target.closest('.subCats-btn');

                if (button) {
                    const list = button.parentElement.querySelector('.subCats-list');
                    const isOpen = list.classList.contains('is-open');

                    closeAllSubCats();
                    for (const otherButton of $$('.subCats-btn')) {
                        otherButton.setAttribute('aria-expanded', 'false');
                    }

                    // اگر بسته بود، بازش کن
                    if (!isOpen) {
                        list.classList.add('is-open');
                        button.setAttribute('aria-expanded', 'true');
                    }
                } else if (!event.target.closest('.subCats-list')) {
                    closeAllSubCats();
                }
            });

            /* ═══ ویژگی‌ها: مدیریت ردیف‌ها در پاپ‌آپ ویرایش ═══ */
            const editAttrList = $('#edit-attributes-list');
            const editAttrCount = $('#edit-attributes-count');
            const editAttrTmpl = $('#edit-attribute-row-template');
            let editAttrIndex = 0;

            function updateEditAttrCount() {
                const count = editAttrList.querySelectorAll('.edit-attribute-row').length;

                if (count === 0) {
                    editAttrCount.textContent = '۰ مورد';
                } else {
                    editAttrCount.textContent = toFa(count) + ' مورد';
                }
            }

            function addEditAttributeRow(attr) {
                if (attr === undefined) {
                    attr = {};
                }

                // ساخت ردیف از روی تمپلیت
                const html = editAttrTmpl.innerHTML.replaceAll('__i__', editAttrIndex);
                editAttrIndex = editAttrIndex + 1;

                const wrapper = document.createElement('div');
                wrapper.innerHTML = html.trim();
                const row = wrapper.firstElementChild;

                row.querySelector('.attr-id').value = valueOr(attr.id, '');
                const input = row.querySelector('.attr-key');
                input.value = valueOr(attr.key, '');

                // دکمه حذف ردیف (با انیمیشن)
                row.querySelector('.remove-edit-attribute-btn').addEventListener('click', function() {
                    row.style.transition = 'opacity .15s, transform .15s';
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(-8px)';

                    setTimeout(function() {
                        row.remove();
                        updateEditAttrCount();
                    }, 150);
                });

                // زدن Enter یک ردیف جدید می‌سازد
                input.addEventListener('keydown', function(event) {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        addEditAttributeRow().focus();
                    }
                });

                editAttrList.appendChild(row);
                updateEditAttrCount();
                return input;
            }

            $('#edit-add-attribute-btn').addEventListener('click', function() {
                addEditAttributeRow().focus();
            });

            /* ═══ دکمه‌های مشاهده، ویرایش و حذف ═══ */
            document.addEventListener('click', function(event) {
                const button = event.target.closest('[data-action]');
                if (!button) {
                    return;
                }

                const action = button.dataset.action;
                const id = button.dataset.id;
                const title = button.dataset.title;

                if (action === 'show') {
                    showCategory(id);
                }
                if (action === 'edit') {
                    editCategory(id);
                }
                if (action === 'delete') {
                    openDeleteConfirm(id, title);
                }
                if (action === 'addSubCategory') {
                    addSubCategory(id);
                }
            });

            /* ═══ دسته والد ═══ */
            const parentSearch = document.getElementById('editParentSearch'); // کادر جستجو
            const parentDropdown = document.getElementById('editParentDropdown'); // لیست بازشو
            const parentInput = document.getElementById('edit_parent_id'); // مقداری که ارسال می‌شود
            const parentText = document.getElementById('editSelectedParent'); // متن زیر کادر
            const parentEmpty = document.getElementById('editParentEmpty'); // پیام «پیدا نشد»
            const rootOption = parentDropdown.querySelector('[data-value="0"]'); // گزینه دسته اصلی

            // ۱) ساختن لیست دسته‌ها
            function renderParentOptions(categories) {
                // گزینه‌های دفعه قبل را پاک کن
                for (const oldOption of $$('.edit-parent-item', parentDropdown)) {
                    oldOption.remove();
                }

                for (const category of categories) {
                    const option = document.createElement('div');
                    option.className = 'edit-parent-option edit-parent-item px-4 py-3 text-sm cursor-pointer hover:bg-[#FBF6EF] transition border-t border-[#E8E2D9]/60';

                    // هر سطح 24 پیکسل تورفتگی بیشتر
                    option.style.paddingRight = (16 + category.level * 24) + 'px';

                    option.setAttribute('data-value', category.id);
                    option.setAttribute('data-title', category.title);

                    let dotClass = 'w-2 h-2 bg-[#4C6B62]';
                    let textClass = 'text-[#29251F] font-bold';

                    // ظاهر زیردسته فرق دارد
                    if (category.level > 0) {
                        option.classList.add('bg-[#FBF6EF]/50');
                        dotClass = 'w-1.5 h-1.5 bg-[#95ADA2]';
                        textClass = 'text-[#7B8495]';
                    }

                    option.innerHTML =
                        '<div class="flex items-center gap-2">' +
                        '<span class="rounded-full ' + dotClass + '"></span>' +
                        '<span class="' + textClass + '">' + escapeHtml(category.title) + '</span>' +
                        '</div>';

                    option.addEventListener('click', function() {
                        selectParent(option);
                    });

                    parentDropdown.insertBefore(option, parentEmpty);
                }
            }

            // ۲) انتخاب یک گزینه
            function selectParent(option) {
                const value = option.getAttribute('data-value');
                const title = option.getAttribute('data-title');

                parentInput.value = value;
                parentSearch.value = title;

                if (value == 0) {
                    parentText.textContent = 'دسته اصلی انتخاب شده است.';
                } else {
                    parentText.textContent = 'دسته والد انتخاب‌شده: ' + title;
                }

                parentDropdown.classList.add('hidden');
            }

            // ۳) جستجو: فقط گزینه‌هایی که متن را دارند نشان بده
            function filterParents(text) {
                const keyword = text.trim().toLowerCase();
                let found = 0;

                for (const option of $$('.edit-parent-item', parentDropdown)) {
                    const title = option.getAttribute('data-title').toLowerCase();

                    if (title.includes(keyword)) {
                        option.classList.remove('hidden');
                        found = found + 1;
                    } else {
                        option.classList.add('hidden');
                    }
                }

                if (found == 0 && keyword != '') {
                    parentEmpty.classList.remove('hidden');
                } else {
                    parentEmpty.classList.add('hidden');
                }
            }

            rootOption.addEventListener('click', function() {
                selectParent(rootOption);
            });

            // باز کردن لیست با همه گزینه‌ها
            function openParentList() {
                parentSearch.select();
                parentDropdown.classList.remove('hidden');
                filterParents('');
            }

            parentSearch.addEventListener('focus', openParentList);
            parentSearch.addEventListener('click', openParentList);

            // هنگام تایپ، انتخاب قبلی پاک می‌شود
            parentSearch.addEventListener('input', function() {
                parentInput.value = 0;
                parentText.textContent = 'دسته اصلی انتخاب شده است.';
                parentDropdown.classList.remove('hidden');
                filterParents(parentSearch.value);
            });

            // زدن Enter فرم را ارسال نکند
            parentSearch.addEventListener('keydown', function(event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                }
            });

            // کلیک بیرون از لیست، آن را می‌بندد
            document.addEventListener('click', function(event) {
                const clickedSearch = event.target.closest('#editParentSearch');
                const clickedList = event.target.closest('#editParentDropdown');

                if (!clickedSearch && !clickedList) {
                    parentDropdown.classList.add('hidden');
                }
            });

            /* ═══ ارسال درخواست به سرور ═══ */
            // آیدی را می‌فرستد و وقتی جواب آمد تابع onSuccess را اجرا می‌کند
            function sendRequest(url, id, onSuccess) {
                fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            id: id
                        })
                    })
                    .then(function(response) {
                        return response.json();
                    })
                    .then(onSuccess)
                    .catch(function(error) {
                        console.error(error);
                        alert('خطا در دریافت اطلاعات');
                    });
            }

            /* ═══ پاپ‌آپ مشاهده ═══ */
            function showCategory(id) {
                sendRequest("{{ route('category.adminShow') }}", id, fillShowPopup);
            }

            function fillShowPopup(data) {
                document.getElementById('singleTitle').textContent = valueOr(data.title, '—');
                document.getElementById('singleDesc').textContent = valueOr(data.description, '—');

                let parentTitle = 'بدون والد';
                if (data.parent) {
                    parentTitle = valueOr(data.parent.title, 'بدون والد');
                }
                document.getElementById('singleParent').textContent = parentTitle;

                showHomeStatus(data.show_in_home);
                showChildren(data.subCats);
                showAttributes(data.attributes);
                showImage(data.image, data.title);

                openPopup('showSinglePopup');
            }

            function showHomeStatus(showInHome) {
                const box = document.getElementById('singleShowInHome');

                if (showInHome != 0) {
                    box.innerHTML = '<span class="pf-badge-success"><span class="pf-dot-success"></span> فعال </span>';
                } else {
                    box.innerHTML = '<span class="pf-badge-danger"><span class="pf-dot-danger"></span> غیرفعال </span>';
                }
            }

            function showChildren(subCats) {
                const box = document.getElementById('singleChildren');

                if (subCats && String(subCats).trim() !== '') {
                    box.innerHTML = subCats;
                } else {
                    box.innerHTML = '<span class="text-xs pf-text-muted italic">بدون زیردسته</span>';
                }
            }

            function showAttributes(attributes) {
                const box = document.getElementById('singleAttributes');
                const countText = document.getElementById('singleAttributesCount');
                box.innerHTML = '';

                let attrs = [];
                if (Array.isArray(attributes)) {
                    attrs = attributes;
                }

                if (attrs.length > 0) {
                    for (const name of attrs) {
                        const chip = document.createElement('span');
                        chip.className = 'pf-attr-chip';
                        chip.innerHTML = '<span class="dot"></span>' + escapeHtml(name);
                        box.appendChild(chip);
                    }
                    countText.textContent = toFa(attrs.length) + ' مورد';
                } else {
                    box.innerHTML = '<span class="text-xs pf-text-muted italic">بدون ویژگی</span>';
                    countText.textContent = '۰ مورد';
                }
            }

            function showImage(image, title) {
                const box = document.getElementById('singleImg');
                box.innerHTML = '';

                if (image) {
                    const img = document.createElement('img');
                    img.className = 'max-h-64 max-w-full object-contain rounded-xl';
                    img.style.border = '1px solid var(--ecommerce-border-input)';
                    img.src = image;
                    img.alt = valueOr(title, '');
                    box.appendChild(img);
                } else {
                    box.innerHTML = '<span class="text-xs pf-text-muted italic">بدون تصویر</span>';
                }
            }

            /* ═══ پاپ‌آپ ویرایش ═══ */
            function editCategory(id) {
                sendRequest("{{ route('category.edit') }}", id, fillEditPopup);
            }

            function fillEditPopup(data) {
                const cat = data.cat;

                $('#catTitle').value = valueOr(cat.title, '');
                $('#cat_desc').value = valueOr(cat.description, '');
                $('#cat_id').value = cat.id;
                $('#edit_show_in_home').checked = Number(cat.show_in_home) == 1;

                // پاک کردن درخواست حذف تصویرِ دفعه قبل
                for (const oldInput of $$('#editForm input[name="removedImg"]')) {
                    oldInput.remove();
                }

                showCurrentImage(cat.image);

                renderParentOptions(data.cats);

                // والد فعلی را پیدا و انتخاب کن
                let current = parentDropdown.querySelector('[data-value="' + cat.parent_id + '"]');
                if (current == null) {
                    current = rootOption;
                }
                selectParent(current);

                // ردیف‌های ویژگی
                editAttrList.innerHTML = '';
                editAttrIndex = 0;

                if (Array.isArray(data.attributes)) {
                    for (const attr of data.attributes) {
                        addEditAttributeRow(attr);
                    }
                }
                updateEditAttrCount();

                openPopup('editFormPopup');
            }

            // نمایش تصویر فعلی همراه دکمه حذف
            function showCurrentImage(image) {
                const box = $('#cat_img');
                box.innerHTML = '';

                if (!image) {
                    box.className = 'relative hidden';
                    return;
                }

                box.className = 'relative pf-modal-card';

                const wrapper = document.createElement('div');
                wrapper.className = 'flex items-center gap-4';

                const img = document.createElement('img');
                img.className = 'pf-preview-img';
                img.src = storageUrl + image;
                wrapper.appendChild(img);

                const info = document.createElement('div');
                info.className = 'flex-1';
                info.innerHTML =
                    '<p class="text-xs font-medium pf-text-secondary">تصویر فعلی</p>' +
                    '<p class="text-[11px] pf-text-muted mt-1">برای تغییر، فایل جدید انتخاب کنید</p>';
                wrapper.appendChild(info);

                const deleteButton = document.createElement('button');
                deleteButton.type = 'button';
                deleteButton.className = 'pf-img-remove-btn';
                deleteButton.innerHTML =
                    '<svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 448 512">' +
                    '<path d="M135.2 17.7L128 32H32C14.3 32 0 46.3 0 64S14.3 96 32 96H416c17.7 0 32-14.3 32-32s-14.3-32-32-32H320l-7.2-14.3C307.4 6.8 296.3 0 284.2 0H163.8c-12.1 0-23.2 6.8-28.6 17.7zM416 128H32L53.2 467c1.6 25.3 22.6 45 47.9 45H346.9c25.3 0 46.3-19.7 47.9-45L416 128z"/>' +
                    '</svg>';
                deleteButton.addEventListener('click', function() {
                    markImageForRemoval(box, image);
                });
                wrapper.appendChild(deleteButton);

                box.appendChild(wrapper);
            }

            // به سرور خبر می‌دهد که این تصویر باید حذف شود
            function markImageForRemoval(container, relativePath) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'removedImg';
                input.value = relativePath;
                $('#editForm').appendChild(input);

                container.innerHTML =
                    '<span class="text-xs pf-text-muted italic px-4 py-3">تصویر حذف شد (پس از ذخیره اعمال می‌شود)</span>';
            }

            /* ═══ تایید حذف ═══ */
            function openDeleteConfirm(id, title) {
                $('#confirmDeleteCatName').textContent = valueOr(title, '');
                $('#yes').setAttribute('href', "{{ url('category/delete') }}/" + id);
                openPopup('confirmDeletePopup');
            }

            function addSubCategory(id){
                console.log(id  )
            }
        })();
    </script>
@endsection
