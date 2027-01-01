@extends('admin.app.dashboard')

@section('title', 'طبابوک | ایجاد محصول')

@section('content')
    <style>
        input[type=text],
        input[type=number],
        input[type=file],
        select,
        textarea {
            background-color: #f8f9fb !important;
            border: 1px solid #f8f9fb !important;
            padding-block: 8px !important;
        }

        .product-form-shell {
            --pf-primary: #4C6B62;
            --pf-primary-dark: #3B554D;
            --pf-border: #E9E2D9;
            --pf-muted: #87978F;
            --pf-accent: #EA9CA1;
            --pf-accent-soft: #F5E8E6;
            --pf-sage: #95ADA2;
            --pf-lavender: #B4A0D4;
            color: #344B43;
        }

        .product-form-shell .pf-card {
            background: #fff;
            border: 1px solid var(--pf-border);
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 5px 22px rgba(76, 107, 98, .07);
        }

        .product-form-shell .pf-card select,
        input {
            background-color: #fff !important;
        }

        .product-form-shell .pf-card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 16px;
            margin-bottom: 18px;
            border-bottom: 1px solid #F0EAE2;
        }

        .product-form-shell .pf-card-title {
            font-size: 15px;
            font-weight: bold;
            color: #344B43;
        }

        .product-form-shell .pf-card-desc {
            margin-top: 5px;
            color: var(--pf-muted);
            font-size: 12px;
            line-height: 1.9;
        }

        .product-form-shell label {
            display: block;
            margin-bottom: 8px;
            color: #465F56;
            font-size: 13px;
            font-weight: bold;
        }

        /* چیدمان اختصاصی گزینه‌های دسته‌بندی؛ جلوگیری از override شدن flex توسط استایل عمومی label */
        .product-form-shell label[data-category-option] {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            width: 100%;
            margin: 0;
            text-align: right;
        }

        .product-form-shell label[data-category-option] .category-checkbox {
            display: block;
            width: 16px;
            height: 16px;
            flex: 0 0 16px;
            margin: 0;
        }

        .product-form-shell label[data-category-option]>span.flex-1 {
            display: block;
            min-width: 0;
            flex: 1 1 auto;
            margin: 0;
            line-height: 1.8;
            white-space: normal;
        }

        .product-form-shell input:not([type=checkbox]):not([type=file]):not([type=color]),
        .product-form-shell textarea,
        .product-form-shell select:not(.attribute-select) {
            width: 100%;
            min-width: 0;
            border: 1px solid #E8E3DA;
            border-radius: 11px;
            background: #FBF6EF;
            padding: 11px 13px;
            color: #465F56;
            font-size: 13px;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .product-form-shell input:focus,
        .product-form-shell textarea:focus,
        .product-form-shell select:focus {
            border-color: #95ADA2;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(76, 107, 98, .12);
        }

        .product-form-shell input::placeholder,
        .product-form-shell textarea::placeholder {
            color: #A6ADA6;
        }

        .product-form-shell input[type=file] {
            width: 100%;
            border: 1px dashed #D8D0C5;
            border-radius: 12px;
            background: #FBF6EF;
            padding: 12px;
            color: #65766E;
            font-size: 12px;
        }

        .product-form-shell .pf-field {
            min-width: 0;
        }

        .product-form-shell .pf-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border-radius: 11px;
            padding: 10px 15px;
            font-size: 12px;
            font-weight: bold;
            transition: .2s;
        }

        .product-form-shell .pf-btn-primary {
            background: #4C6B62;
            color: white;
            box-shadow: 0 5px 12px rgba(76, 107, 98, .18);
        }

        .product-form-shell .pf-btn-primary:hover {
            background: #3B554D;
            transform: translateY(-1px);
        }

        .product-form-shell .pf-btn-soft {
            background: #F5E8E6;
            color: #4C6B62;
        }

        .product-form-shell .pf-btn-soft:hover {
            background: #EDE4DA;
        }

        .product-form-shell .pf-danger {
            background: #FBEAEC;
            color: #C65D6D;
            border-radius: 9px;
            padding: 8px 11px;
            font-size: 12px;
            font-weight: bold;
        }

        .product-form-shell .pf-danger:hover {
            background: #F6DADD;
        }

        .product-form-shell .attribute-item,
        .product-form-shell .package-item {
            border: 1px solid #E8E3DA;
            border-radius: 15px;
            padding: 17px;
            background: #FBF6EF;
        }

        .product-form-shell .attribute-item input,
        .product-form-shell .attribute-item select,
        .product-form-shell .package-item input,
        .product-form-shell .package-item select {
            border: 1px solid #E8E3DA;
            border-radius: 10px;
            padding: 10px 12px;
            background: white;
            width: 100%;
            min-width: 0;
            font-size: 13px;
            outline: none;
        }

        .product-form-shell .attribute-value-input[type=color] {
            height: 2.75rem;
            padding: 4px;
            cursor: pointer;
            flex: 0 0 6rem;
        }

        .product-form-shell .attribute-value-input[type=color]::-webkit-color-swatch-wrapper {
            padding: 0;
        }

        .product-form-shell .attribute-value-input[type=color]::-webkit-color-swatch,
        .product-form-shell .attribute-value-input[type=color]::-moz-color-swatch {
            border: 0;
            border-radius: .5rem;
        }

        .product-form-shell .pf-error {
            display: block;
            margin-top: 6px;
            color: #D96F7D;
            font-size: 11px;
        }

        .product-form-shell .category-checkbox {
            accent-color: #4C6B62;
        }

        .product-form-shell [data-category-option].is-selected {
            background: #EDF3EF;
        }

        .product-form-shell .category-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            max-width: 100%;
            border: 1px solid #DCE8DF;
            border-radius: 999px;
            background: #EDF3EF;
            padding: 6px 9px;
            color: #4C6B62;
            font-size: 11px;
            font-weight: bold;
        }

        .product-form-shell .category-chip button {
            display: inline-flex;
            width: 17px;
            height: 17px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #DCE8DF;
            color: #3B554D;
            line-height: 1;
        }

        .product-form-shell .category-chip button:hover {
            background: #D2E1D7;
        }

        .product-form-shell .pf-hint {
            color: #87978F;
            font-size: 11px;
            line-height: 1.9;
        }

        .product-form-shell .pf-icon {
            display: flex;
            width: 38px;
            height: 38px;
            flex: none;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #f8f9fb;
            color: #4C6B62;
        }

        .product-form-shell .pf-icon:hover+p {
            visibility: visible;
            opacity: 1;
        }

        .product-form-shell .pf-switch {
            position: relative;
            display: inline-flex;
            width: 48px;
            height: 27px;
            cursor: pointer;
        }

        .product-form-shell .pf-switch input {
            position: absolute;
            opacity: 0;
        }

        .product-form-shell .pf-switch span:first-of-type {
            width: 100%;
            height: 100%;
            border-radius: 99px;
            background: #D8D0C5;
            transition: .2s;
        }

        .product-form-shell .pf-switch span:last-of-type {
            position: absolute;
            top: 4px;
            left: 4px;
            width: 19px;
            height: 19px;
            border-radius: 50%;
            background: white;
            box-shadow: 0 1px 4px #0002;
            transition: .2s;
        }

        .product-form-shell .pf-switch input:checked+span:first-of-type {
            background: #4C6B62;
        }

        .product-form-shell .pf-switch input:checked~span:last-of-type {
            transform: translateX(21px);
        }

        @media(max-width:640px) {
            .product-form-shell .pf-card {
                padding: 16px;
                border-radius: 15px
            }

            .product-form-shell .pf-card-head {
                margin-bottom: 15px
            }
        }

        /* تنظیم دقیق موقعیت تیک چک‌باکس دسته‌بندی */
        .product-form-shell .category-checkbox {
            appearance: none;
            -webkit-appearance: none;
            position: relative;
            width: 16px;
            height: 16px;
            flex: 0 0 16px;
            margin: 0;
            border: 1.5px solid #95ADA2;
            border-radius: 4px;
            background: #fff;
            cursor: pointer;
        }

        /* تیک سفارشی */
        .product-form-shell .category-checkbox:checked {
            /* background: #4C6B62; */
            border-color: #4C6B62;
        }

        .product-form-shell .category-checkbox:checked::after {
            content: "";
            position: absolute;
            top: 1px;
            left: 4px;
            width: 4px;
            height: 8px;
            border: solid rgb(148, 16, 255);
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }


        /* ==========================================
                                   طراحی بخش ویژگی‌های محصول
                                ========================================== */

        .product-form-shell #product-attributes-list,
        .product-form-shell #packages-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* کارت ویژگی */
        .product-form-shell .attribute-item {
            padding: 18px;
            border: 1px solid #E9E2D9;
            border-radius: 15px;
            background: #f8f9fb;
            transition: border-color .2s, box-shadow .2s;
        }

        .product-form-shell .attribute-item:hover {
            border-color: #D5E2D9;
            box-shadow: 0 4px 14px rgba(76, 107, 98, .05);
        }

        /* کارت محصول متغیر */
        .product-form-shell .package-item {
            padding: 20px;
            border: 1px solid #E9E2D9;
            border-radius: 16px;
            background: #FBF6EF;
            transition: border-color .2s, box-shadow .2s;
        }

        .product-form-shell .package-item:hover {
            border-color: #D5E2D9;
        }

        /* عنوان ویژگی‌ها و پکیج‌ها */
        .product-form-shell .attribute-item label,
        .product-form-shell .package-item label {
            display: block;
            margin-bottom: 8px;
            color: #465F56;
            font-size: 12px;
            font-weight: bold;
        }

        /* ورودی‌های داخل ویژگی و پکیج */
        .product-form-shell .attribute-item input:not([type="color"]),
        .product-form-shell .attribute-item select,
        .product-form-shell .package-item input,
        .product-form-shell .package-item select {
            width: 100%;
            min-width: 0;
            min-height: 43px;
            padding: 10px 12px;
            border: 1px solid #E8E3DA;
            border-radius: 10px;
            outline: none;
            background: #FFFFFF;
            color: #465F56;
            font-size: 13px;
            transition: border-color .2s, box-shadow .2s;
        }

        .product-form-shell .attribute-item input:focus,
        .product-form-shell .attribute-item select:focus,
        .product-form-shell .package-item input:focus,
        .product-form-shell .package-item select:focus {
            border-color: #95ADA2;
            box-shadow: 0 0 0 3px rgba(76, 107, 98, .10);
        }

        /* ورودی رنگ */
        .product-form-shell .attribute-item input[type="color"] {
            width: 100%;
            height: 43px;
            padding: 4px;
            border: 1px solid #E8E3DA;
            border-radius: 10px;
            background: white;
            cursor: pointer;
        }

        /* ردیف مقادیر ویژگی */
        .product-form-shell .attribute-values {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .product-form-shell .attribute-value-item {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            padding: 8px;
            border: 1px solid #E9E2D9;
            border-radius: 12px;
            background: #FFFFFF;
        }

        .product-form-shell .attribute-value-item input {
            flex: 1;
            min-width: 0;
            border: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
        }

        /* دکمه افزودن مقدار */
        .product-form-shell .add-attribute-value,
        .product-form-shell .add-package-attribute {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            border-radius: 9px;
            padding: 9px 12px;
            background: #EDF3EF;
            color: #4C6B62;
            font-size: 11px;
            font-weight: bold;
            transition: .2s;
        }

        .product-form-shell .add-attribute-value:hover,
        .product-form-shell .add-package-attribute:hover {
            background: #DCE8DF;
            color: #3B554D;
        }

        /* دکمه‌های حذف */
        .product-form-shell .remove-attribute,
        .product-form-shell .remove-package,
        .product-form-shell .remove-attribute-value {
            flex: none;
            border: 1px solid #F2DCDD;
            border-radius: 9px;
            background: #FBEAEC;
            color: #C65D6D;
            font-size: 11px;
            font-weight: bold;
            transition: .2s;
        }

        .product-form-shell .remove-attribute:hover,
        .product-form-shell .remove-package:hover,
        .product-form-shell .remove-attribute-value:hover {
            border-color: #EEC7CC;
            background: #F6DADD;
        }

        /* جداکننده بخش‌ها */
        .product-form-shell .attribute-values-container,
        .product-form-shell .package-attributes-section {
            border-color: #E9E2D9;
        }

        /* عنوان پکیج */
        .product-form-shell .package-heading {
            color: #344B43;
            font-size: 13px;
            font-weight: bold;
        }

        /* موبایل */
        @media (max-width: 640px) {

            .product-form-shell .attribute-item,
            .product-form-shell .package-item {
                padding: 14px;
                border-radius: 13px;
            }

            .product-form-shell .attribute-value-item {
                gap: 7px;
                padding: 6px;
            }

            .product-form-shell .remove-attribute-value {
                padding: 7px 9px;
            }
        }

        /* ==========================================
                                   Product Tree - diycenter
                                ========================================== */

        .product-form-shell .tree-product-intro {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 15px;
            margin-bottom: 18px;
            border: 1px solid #DCE8DF;
            border-radius: 13px;
            background: #F6F9F5;
        }

        .product-form-shell .tree-product-intro strong {
            color: #344B43;
            font-size: 13px;
            font-weight: bold;
        }

        .product-form-shell .tree-product-intro p {
            margin-top: 5px;
            color: #87978F;
            font-size: 11px;
            line-height: 1.8;
        }

        .product-form-shell .tree-product-badge {
            padding: 6px 10px;
            border-radius: 8px;
            background: #E8F0EA;
            color: #4C6B62;
            font-size: 10px;
            font-weight: bold;
        }

        .product-form-shell .product-tree {
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        .product-form-shell .tree-feature {
            position: relative;
            min-width: 0;
            padding: 14px;
            border: 1px solid #DCE8DF;
            border-radius: 14px;
            background: #F8FAF7;
        }

        .product-form-shell .tree-feature-head,
        .product-form-shell .tree-value-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .product-form-shell .tree-feature-title,
        .product-form-shell .tree-value-title {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            color: #344B43;
            font-size: 12px;
            font-weight: bold;
        }

        .product-form-shell .tree-toggle {
            display: flex;
            width: 27px;
            height: 27px;
            flex: none;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: #E8F0EA;
            color: #4C6B62;
            cursor: pointer;
        }

        .product-form-shell .tree-toggle:hover {
            background: #DCE8DF;
        }

        .product-form-shell .tree-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .product-form-shell .tree-action {
            padding: 7px 9px;
            border-radius: 8px;
            background: #EDF3EF;
            color: #4C6B62;
            font-size: 10px;
            font-weight: bold;
            transition: .2s;
        }

        .product-form-shell .tree-action:hover {
            background: #DCE8DF;
        }

        .product-form-shell .tree-action-danger {
            background: #FBEAEC;
            color: #C65D6D;
        }

        .product-form-shell .tree-action-danger:hover {
            background: #F6DADD;
        }

        .product-form-shell .tree-feature-body {
            margin-top: 13px;
            padding-right: 17px;
            border-right: 2px solid #DCE8DF;
        }

        .product-form-shell .tree-value {
            position: relative;
            margin-top: 10px;
            padding: 12px;
            border: 1px solid #E9E2D9;
            border-radius: 12px;
            background: #fff;
        }

        .product-form-shell .tree-value-name {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 0;
            color: #465F56;
            font-size: 12px;
            font-weight: bold;
        }

        .product-form-shell .tree-default-option {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin: 0;
            color: #4C6B62;
            font-size: 11px;
            font-weight: bold;
            white-space: nowrap;
        }

        .product-form-shell .tree-default-option input[type="radio"] {
            width: 14px;
            height: 14px;
            margin: 0;
            accent-color: #4C6B62;
            cursor: pointer;
        }

        .product-form-shell .tree-value-dot {
            width: 7px;
            height: 7px;
            flex: none;
            border-radius: 50%;
            background: #95ADA2;
        }

        .product-form-shell .tree-price-box {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-top: 12px;
            padding: 12px;
            border-radius: 10px;
            background: #f8f9fb;
        }

        .product-form-shell .tree-price-box label {
            margin-bottom: 6px;
            font-size: 11px;
        }

        .product-form-shell .tree-price-box input {
            min-height: 39px;
            padding: 8px 10px;
            border: 1px solid #E8E3DA;
            border-radius: 9px;
            background-color: #fff !important;
            font-size: 12px;
        }

        .product-form-shell .tree-children {
            margin-top: 12px;
            padding-right: 17px;
            border-right: 2px solid #E9E2D9;
        }

        .product-form-shell .tree-add-form {
            display: flex;
            align-items: end;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 12px;
            padding: 12px;
            border: 1px dashed #95ADA2;
            border-radius: 11px;
            background: #F6F9F5;
        }

        .product-form-shell .tree-add-form .tree-add-field {
            flex: 1;
            min-width: 150px;
        }

        .product-form-shell .tree-add-form label {
            margin-bottom: 6px;
            font-size: 11px;
        }

        .product-form-shell .tree-add-form input {
            min-height: 40px;
            padding: 9px 11px;
            border: 1px solid #DCE8DF;
            border-radius: 9px;
            background: white;
            font-size: 12px;
        }

        .product-form-shell .tree-add-form button {
            min-height: 40px;
            padding: 8px 13px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: bold;
        }

        .product-form-shell .tree-add-confirm {
            background: #4C6B62;
            color: white;
        }

        .product-form-shell .tree-add-cancel {
            background: #F5E8E6;
            color: #4C6B62;
        }

        .product-form-shell .product-tree-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 7px;
            padding: 30px 15px;
            border: 1px dashed #DCE8DF;
            border-radius: 13px;
            background: #f8f9fb;
            text-align: center;
        }

        .product-form-shell .product-tree-empty .empty-icon {
            display: flex;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #F5E8E6;
            color: #4C6B62;
            font-size: 23px;
        }

        .product-form-shell .product-tree-empty strong {
            color: #465F56;
            font-size: 12px;
        }

        .product-form-shell .product-tree-empty p {
            color: #87978F;
            font-size: 11px;
        }

        .product-form-shell .product-tree-summary {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 17px;
            padding-top: 14px;
            border-top: 1px solid #F0EAE2;
            color: #87978F;
            font-size: 11px;
        }

        .product-form-shell .product-tree-summary strong {
            color: #4C6B62;
            font-weight: bold;
        }

        @media(max-width:640px) {
            .product-form-shell .tree-feature {
                padding: 11px;
            }

            .product-form-shell .tree-feature-body,
            .product-form-shell .tree-children {
                padding-right: 10px;
            }

            .product-form-shell .tree-price-box {
                grid-template-columns: 1fr;
            }

            .product-form-shell .tree-actions {
                width: 100%;
            }
        }

        .product-form-shell .tree-edit-input {
            width: 140px !important;
            min-width: 100px !important;
            min-height: 34px !important;
            padding: 6px 9px !important;
            border: 1px solid #95ADA2 !important;
            border-radius: 8px !important;
            background: #fff !important;
            color: #344B43 !important;
            font-size: 12px !important;
            outline: none;
        }

        .product-form-shell .tree-edit-input:focus {
            border-color: #4C6B62 !important;
            box-shadow: 0 0 0 3px rgba(76, 107, 98, .1) !important;
        }

        .tree-feature-select {
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid #dbe3df;
            border-radius: 10px;
            background: #fff;
            color: #334155;
            outline: none;
            direction: rtl;
        }

        .tree-feature-select:focus {
            border-color: #4c6b62;
            box-shadow: 0 0 0 3px rgba(76, 107, 98, 0.10);
        }

        .tree-add-hint {
            padding: 12px;
            border-radius: 10px;
            background: #f8faf9;
            color: #64748b;
            font-size: 13px;
        }

        .tree-select {
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid #dce3df;
            border-radius: 10px;
            background: #fff;
            outline: none;
        }

        .tree-select:focus {
            border-color: #4c6b62;
        }

        .tree-color-input {
            width: 48px;
            height: 42px;
            padding: 3px;
            border: 1px solid #dce3df;
            border-radius: 9px;
            cursor: pointer;
            background: #fff;
        }

        .tree-color-preview {
            display: inline-block;
            width: 22px;
            height: 22px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            flex-shrink: 0;
        }

        /* ===== ویژگی‌های ثابت (کومبوباکس) ===== */
        .product-form-shell #attrs-wrapper {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .product-form-shell .attr-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            border: 1px solid #E9E2D9;
            border-radius: 14px;
            background: #f8f9fb;
            transition: border-color .2s, box-shadow .2s;
        }

        .product-form-shell .attr-row:hover {
            border-color: #D5E2D9;
            box-shadow: 0 4px 14px rgba(76, 107, 98, .05);
        }

        .product-form-shell .attr-combo,
        .product-form-shell .attr-value {
            position: relative;
            flex: 1 1 0;
            min-width: 0;
        }

        .product-form-shell .attr-row .attr-combo input.attr-title-input[type=text],
        .product-form-shell .attr-row .attr-value input.attr-value-input[type=text] {
            width: 100%;
            min-height: 43px;
            padding: 10px 12px !important;
            border: 1px solid #E8E3DA !important;
            border-radius: 10px;
            background: #fff !important;
            color: #465F56;
            font-size: 13px;
        }

        /* جا برای فلش (سمت چپ چون صفحه RTL است) */
        .product-form-shell .attr-row .attr-combo input.attr-title-input[type=text] {
            padding-left: 40px !important;
        }

        .product-form-shell .attr-row .attr-combo input.attr-title-input[type=text]:focus,
        .product-form-shell .attr-row .attr-value input.attr-value-input[type=text]:focus {
            border-color: #95ADA2 !important;
            box-shadow: 0 0 0 3px rgba(76, 107, 98, .10);
        }

        .product-form-shell .attr-row .attr-value input.attr-value-input[type=color] {
            width: 100%;
            height: 43px;
            padding: 4px;
            border: 1px solid #E8E3DA;
            border-radius: 10px;
            background: #fff;
            cursor: pointer;
        }

        .product-form-shell .attr-value-input[type=color]::-webkit-color-swatch-wrapper {
            padding: 0;
        }

        .product-form-shell .attr-value-input[type=color]::-webkit-color-swatch,
        .product-form-shell .attr-value-input[type=color]::-moz-color-swatch {
            border: 0;
            border-radius: 7px;
        }

        .product-form-shell .attr-toggle {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            display: flex;
            width: 40px;
            align-items: center;
            justify-content: center;
            color: #87978F;
            cursor: pointer;
        }

        .product-form-shell .attr-toggle:hover {
            color: #4C6B62;
        }

        .product-form-shell .attr-arrow {
            width: 16px;
            height: 16px;
            transition: transform .2s;
        }

        .product-form-shell .attr-combo.is-open .attr-arrow {
            transform: rotate(180deg);
        }

        .product-form-shell .attr-list {
            position: absolute;
            top: calc(100% + 6px);
            right: 0;
            left: 0;
            z-index: 30;
            max-height: 220px;
            overflow-y: auto;
            margin: 0;
            padding: 6px;
            list-style: none;
            border: 1px solid #E8E3DA;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 12px 28px rgba(76, 107, 98, .16);
        }

        .product-form-shell .attr-list.is-hidden {
            display: none;
        }

        .product-form-shell .attr-option {
            padding: 9px 11px;
            border-radius: 8px;
            color: #465F56;
            font-size: 13px;
            cursor: pointer;
        }

        .product-form-shell .attr-option:hover,
        .product-form-shell .attr-option.is-active {
            background: #EDF3EF;
            color: #3B554D;
        }

        .product-form-shell .attr-empty {
            padding: 10px 11px;
            color: #87978F;
            font-size: 12px;
            line-height: 1.8;
        }

        @media (max-width: 640px) {
            .product-form-shell .attr-row {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
    @if (session('message'))
        <div class="modal fixed right-4 top-4 z-50 flex items-center gap-3 rounded-xl border border-[#DCE8DF] bg-white px-5 py-4 text-sm font-bold text-[#4C6B62] shadow-xl sm:right-8 sm:top-8">
            <span class="flex size-7 items-center justify-center rounded-full bg-[#EDF3EF]">✓</span>
            {{ session('message') }}
        </div>
    @endif

    <div class="product-form-shell w-full rounded-2xl bg-blue-900/3 p-3 pb-10 sm:p-5">
        <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <span class="mb-2 inline-flex rounded-full bg-[#e8eeff] px-3 py-1 text-[11px] font-bold text-[#4C6B62]">
                    مدیریت اجاره کتاب / کتاب‌ها
                </span>
                <h2 class="text-2xl font-bold tracking-tight text-[#344B43] sm:text-3xl">افزودن کتاب جدید</h2>
                <p class="mt-2 text-xs leading-6 text-[#718078]">اطلاعات کتاب، دسته‌بندی‌ها و تصاویر را تکمیل کنید.</p>
            </div>
            <span class="text-xs text-[#87978F]">فیلدهای ستاره‌دار الزامی هستند <b class="text-[#D96F7D]">*</b></span>
        </div>

        <form action="{{ route('dBook.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 items-start gap-5 xl:grid-cols-3">
                <div class="min-w-0 space-y-5 xl:col-span-2">
                    <section class="pf-card">
                        <div class="pf-card-head">
                            <div>
                                <h3 class="pf-card-title">اطلاعات پایه کتاب</h3>
                                <p class="pf-card-desc">مشخصات اصلی کتاب را وارد کنید.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="pf-field sm:col-span-2">
                                <label for="title">عنوان کتاب <span class="text-[#D96F7D]">*</span></label>
                                <input type="text" name="title" id="title" value="{{ old('title') }}"
                                    placeholder="عنوان کتاب را وارد کنید" required>
                                @error('title') <span class="pf-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="pf-field">
                                <label for="barcode">بارکد</label>
                                <input type="text" name="barcode" id="barcode" value="{{ old('barcode') }}"
                                    placeholder="بارکد کتاب">
                                @error('barcode') <span class="pf-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="pf-field">
                                <label for="publication_id">انتشارات</label>
                                <select name="publication_id" id="publication_id">
                                    <option value="">انتخاب انتشارات</option>
                                    @foreach ($publications as $publication)
                                        <option value="{{ $publication->id }}" @selected(old('publication_id') == $publication->id)>
                                            {{ $publication->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('publication_id') <span class="pf-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="pf-field">
                                <label for="writer_id">نویسنده</label>
                                <select name="writer_id" id="writer_id">
                                    <option value="">انتخاب نویسنده</option>
                                    @foreach ($writers as $writer)
                                        <option value="{{ $writer->id }}" @selected(old('writer_id') == $writer->id)>
                                            {{ $writer->fullName }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('writer_id') <span class="pf-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="pf-field">
                                <label for="translator_id">مترجم</label>
                                <select name="translator_id" id="translator_id">
                                    <option value="">انتخاب مترجم</option>
                                    @foreach ($translators as $translator)
                                        <option value="{{ $translator->id }}" @selected(old('translator_id') == $translator->id)>
                                            {{ $translator->fullName }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('translator_id') <span class="pf-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </section>

                    <section class="pf-card">
                        <div class="pf-card-head">
                            <div>
                                <h3 class="pf-card-title">دسته‌بندی کتاب</h3>
                                <p class="pf-card-desc">می‌توانید یک کتاب را در چند دسته‌بندی قرار دهید.</p>
                            </div>
                            {{-- <button type="button" id="open-category-modal" class="pf-btn pf-btn-soft">＋ دسته جدید</button> --}}
                        </div>

                        <div class="overflow-hidden rounded-xl border border-[#E8E3DA] bg-white">
                            <div class="flex items-center justify-between border-b border-[#f8f9fb] bg-[#f8f9fb] px-3 py-2.5">
                                <span class="text-xs font-bold text-[#465F56]">همه دسته‌بندی‌ها</span>
                                <span id="category-result-count" class="text-[11px] text-[#87978F]">
                                    {{ $categories->count() }} دسته‌بندی
                                </span>
                            </div>

                            <div class="max-h-74 overflow-y-auto p-2">
                                <div class="sticky top-0 z-10 mb-3 flex items-center gap-2 rounded-xl border border-[#f8f9fb] bg-[#f8f9fb] px-3 py-2.5">
                                    <input type="search" id="category-search" autocomplete="off"
                                        class="!border-0 !bg-transparent !p-0 !shadow-none !ring-0"
                                        placeholder="جست‌وجوی دسته‌بندی..." aria-label="جست‌وجوی دسته‌بندی">
                                    <button type="button" id="clear-category-search"
                                        class="hidden text-xs text-[#87978F]">پاک کردن</button>
                                </div>

                                <div id="category-tree" class="space-y-1">
                                    @php
                                        $selectedCategories = old('category_ids', []);
                                        $renderCategories = function ($items, $level = 0) use (&$renderCategories, $selectedCategories) {
                                            foreach ($items as $category) {
                                                $hasChildren = !empty($category['children']);
                                                $isChecked = in_array($category['id'], $selectedCategories);
                                    @endphp
                                        <div data-category-node data-category-title="{{ mb_strtolower($category['name']) }}"
                                            class="rounded-lg" style="margin-right: {{ $level * 16 }}px">
                                            <div class="flex items-center gap-2 rounded-lg px-2 py-2 hover:bg-[#f8f9fb]">
                                                @if ($hasChildren)
                                                    <button type="button" data-category-toggle aria-expanded="false"
                                                        class="flex size-6 items-center justify-center text-[#87978F]">
                                                        <svg data-category-arrow class="size-4 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                            <path d="m9 18 6-6-6-6"/>
                                                        </svg>
                                                    </button>
                                                @else
                                                    <span class="w-6"></span>
                                                @endif
                                                <label data-category-option class="flex flex-1 items-center gap-2 cursor-pointer">
                                                    <input type="checkbox" class="category-checkbox" value="{{ $category['id'] }}"
                                                        @checked($isChecked)>
                                                    <span class="flex-1 text-xs text-[#465F56]">{{ $category['name'] }}</span>
                                                    <span class="category-check-indicator {{ $isChecked ? '' : 'hidden' }} text-[#4C6B62]">✓</span>
                                                </label>
                                            </div>
                                            @if ($hasChildren)
                                                <div data-category-children class="hidden mr-3 border-r border-[#E8E3DA] pr-2">
                                                    @php $renderCategories($category['children'], $level + 1); @endphp
                                                </div>
                                            @endif
                                        </div>
                                    @php
                                            }
                                        };
                                        $renderCategories($categoriesData);
                                    @endphp
                                </div>

                                <p id="category-no-results" class="hidden px-3 py-8 text-center text-xs text-[#87978F]">
                                    دسته‌بندی‌ای با این عبارت پیدا نشد.
                                </p>
                            </div>
                        </div>

                        <div id="selected-category-chips" class="mt-3 flex flex-wrap gap-2"></div>

                        <select id="category_ids" name="category_ids[]" multiple hidden>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(in_array($category->id, old('category_ids', [])))>
                                    {{ $category->title }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_ids') <span class="pf-error">{{ $message }}</span> @enderror
                    </section>

                    <section class="pf-card">
                        <div class="pf-card-head">
                            <div>
                                <h3 class="pf-card-title">معرفی کتاب</h3>
                                <p class="pf-card-desc">خلاصه و توضیحات کامل کتاب را وارد کنید.</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label for="summary">خلاصه کتاب</label>
                                <textarea rows="3" name="summary" id="summary" placeholder="خلاصه‌ای از کتاب...">{{ old('summary') }}</textarea>
                                @error('summary') <span class="pf-error">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="editor">توضیحات کتاب</label>
                                <textarea name="description" id="editor" rows="5" placeholder="توضیحات کامل کتاب...">{!! old('description') !!}</textarea>
                                @error('description') <span class="pf-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </section>
                </div>

                <aside class="min-w-0 space-y-5 xl:col-span-1">
                    <section class="pf-card">
                        <div class="pf-card-head">
                            <div>
                                <h3 class="pf-card-title">موجودی کتاب</h3>
                                <p class="pf-card-desc">تعداد نسخه‌های قابل اجاره را مشخص کنید.</p>
                            </div>
                        </div>
                        <div>
                            <label for="count">تعداد موجودی</label>
                            <div class="flex items-center gap-2">
                                <button type="button" class="flex size-10 flex-none items-center justify-center rounded-xl bg-[#4C6B62] text-lg text-white hover:bg-[#3B554D]" onclick="calculate('+')">＋</button>
                                <input type="number" min="0" value="{{ old('count', 0) }}" name="count" id="count" dir="ltr" class="text-center">
                                <button type="button" class="flex size-10 flex-none items-center justify-center rounded-xl bg-[#4C6B62] text-lg text-white hover:bg-[#3B554D]" onclick="calculate('-')">−</button>
                            </div>
                            @error('count') <span class="pf-error">{{ $message }}</span> @enderror
                        </div>
                    </section>

                    <section class="pf-card">
                        <div class="pf-card-head">
                            <div>
                                <h3 class="pf-card-title">تصاویر کتاب</h3>
                                <p class="pf-card-desc">تصویر اصلی و تصاویر تکمیلی را بارگذاری کنید.</p>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label for="mainImage">تصویر اصلی</label>
                                <input type="file" name="mainImage" id="mainImage" accept="image/*">
                                @error('mainImage') <span class="pf-error">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="gallery">گالری تصاویر</label>
                                <input type="file" name="gallery[]" id="gallery" accept="image/*" multiple>
                                <p class="pf-hint mt-2">تصاویر تکمیلی کتاب را انتخاب کنید.</p>
                                @error('gallery') <span class="pf-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </section>

                    <section class="pf-card">
                        <div class="pf-card-head">
                            <div>
                                <h3 class="pf-card-title">قیمت‌گذاری</h3>
                                <p class="pf-card-desc">قیمت کتاب را به تومان وارد کنید.</p>
                            </div>
                        </div>
                        <div>
                            <label for="primary_price">قیمت کتاب <span class="text-[#D96F7D]">*</span></label>
                            <input type="number" name="primary_price" id="primary_price" min="0"
                                value="{{ old('primary_price') }}" placeholder="مبلغ به تومان" required>
                            @error('primary_price') <span class="pf-error">{{ $message }}</span> @enderror
                        </div>
                    </section>
                </aside>
            </div>

            <div class="flex flex-col-reverse gap-3 rounded-2xl border border-[#E9E2D9] bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-5">
                <p class="text-xs leading-6 text-[#87978F]">قبل از ثبت، اطلاعات و تصاویر کتاب را بررسی کنید.</p>
                <button type="submit" class="pf-btn pf-btn-primary w-full px-8 py-3 sm:w-auto cursor-pointer">
                    ثبت کتاب <span>←</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        function calculate(state) {
            const count = document.getElementById('count');
            if (!count) return;
            if (state === '+') count.value = Number(count.value || 0) + 1;
            if (state === '-' && Number(count.value) > 0) count.value = Number(count.value) - 1;
        }
    </script>
    <script>
        window.CATEGORIES = @json($categoriesData);
        document.addEventListener('DOMContentLoaded', function () {

        

            const categoryTree = document.getElementById('category-tree');
            const categorySearch = document.getElementById('category-search');
            const clearSearch = document.getElementById('clear-category-search');
            const selectedChips = document.getElementById('selected-category-chips');
            const hiddenSelect = document.getElementById('category_ids');
            const resultCount = document.getElementById('category-result-count');
            const noResults = document.getElementById('category-no-results');

            // const checkboxes = categoryTree.querySelectorAll('.category-checkbox');
            // هر بار چک‌باکس‌ها را دوباره پیدا می‌کند، حتی آن‌هایی که بعداً اضافه شده‌اند
            const checkboxes = {
                forEach: callback => categoryTree.querySelectorAll('.category-checkbox').forEach(callback)
            };

            // باز و بسته کردن دسته‌بندی‌ها
            categoryTree.addEventListener('click', function (event) {

                const button = event.target.closest('[data-category-toggle]');

                if (!button) {
                    return;
                }

                const node = button.closest('[data-category-node]');
                const children = node.querySelector('[data-category-children]');
                const arrow = button.querySelector('[data-category-arrow]');

                children.classList.toggle('hidden');

                const isOpen = !children.classList.contains('hidden');

                arrow.classList.toggle('rotate-180', isOpen);

                button.setAttribute('aria-expanded', isOpen);

            });

            // هماهنگ کردن Select مخفی با checkboxها
            function updateHiddenSelect() {

                checkboxes.forEach(function (checkbox) {

                    const option = hiddenSelect.querySelector(
                        'option[value="' + checkbox.value + '"]'
                    );

                    if (option) {
                        option.selected = checkbox.checked;
                    }

                });

                hiddenSelect.dispatchEvent(
                    new Event('change', { bubbles: true })
                );

            }

            // بروزرسانی علامت انتخاب
            function updateIndicators() {

                checkboxes.forEach(function (checkbox) {

                    const label = checkbox.closest('label');

                    const indicator = label.querySelector(
                        '.category-check-indicator'
                    );

                    indicator.classList.toggle('hidden', !checkbox.checked);

                });

            }

            // بروزرسانی چیپ‌های انتخاب‌شده
            function updateChips() {

                selectedChips.innerHTML = '';

                checkboxes.forEach(function (checkbox) {

                    if (!checkbox.checked) {
                        return;
                    }

                    const node = checkbox.closest('[data-category-node]');

                    const title = node.dataset.categoryTitle;

                    const chip = document.createElement('span');

                    chip.className =
                        'inline-flex items-center gap-2 rounded-lg bg-[#f8f9fb] px-2.5 py-1.5 text-xs font-medium text-[#465F56]';

                    const name = document.createElement('span');

                    name.textContent = title;

                    const removeButton = document.createElement('button');

                    removeButton.type = 'button';
                    removeButton.dataset.categoryId = checkbox.value;
                    removeButton.textContent = '×';

                    removeButton.className =
                        'font-bold text-[#87978F] hover:text-red-500';

                    chip.appendChild(name);
                    chip.appendChild(removeButton);

                    selectedChips.appendChild(chip);

                });

            }

            // بروزرسانی اطلاعات انتخاب‌ها
            function updateSelection() {

                updateHiddenSelect();

                updateIndicators();

                updateChips();

            }

            // حذف انتخاب از طریق چیپ
            selectedChips.addEventListener('click', function (event) {

                const button = event.target.closest('[data-category-id]');

                if (!button) {
                    return;
                }

                const categoryId = button.dataset.categoryId;

                checkboxes.forEach(function (checkbox) {

                    if (checkbox.value === categoryId) {
                        checkbox.checked = false;
                    }

                });

                updateSelection();

            });

            // تغییر checkboxها
            categoryTree.addEventListener('change', function (event) {

                if (event.target.classList.contains('category-checkbox')) {
                    updateSelection();
                }

            });

            // جست‌وجوی دسته‌بندی‌ها
            function filterCategory(node, searchText) {

                const title = node.dataset.categoryTitle;

                const isMatch = title.includes(searchText);

                const childrenBox = node.querySelector(
                    ':scope > [data-category-children]'
                );

                let childMatch = false;

                if (childrenBox) {

                    const children = childrenBox.querySelectorAll(
                        ':scope > [data-category-node]'
                    );

                    children.forEach(function (child) {

                        const found = filterCategory(child, searchText);

                        if (found) {
                            childMatch = true;
                        }

                    });

                }

                const shouldShow = isMatch || childMatch;

                node.hidden = !shouldShow;

                if (childrenBox) {

                    const button = node.querySelector(
                        ':scope > div [data-category-toggle]'
                    );

                    const arrow = button
                        ? button.querySelector('[data-category-arrow]')
                        : null;

                    if (searchText !== '' && childMatch) {

                        childrenBox.classList.remove('hidden');

                        if (button) {
                            button.setAttribute('aria-expanded', 'true');
                        }

                        if (arrow) {
                            arrow.classList.add('rotate-180');
                        }

                    } else if (searchText === '') {

                        childrenBox.classList.add('hidden');

                        if (button) {
                            button.setAttribute('aria-expanded', 'false');
                        }

                        if (arrow) {
                            arrow.classList.remove('rotate-180');
                        }

                    }

                }

                return shouldShow;

            }

            // اجرای جست‌وجو
            function searchCategories() {

                const searchText = categorySearch.value.trim().toLowerCase();

                let totalResults = 0;

                const rootCategories = categoryTree.querySelectorAll(
                    ':scope > [data-category-node]'
                );

                rootCategories.forEach(function (category) {

                    filterCategory(category, searchText);

                });

                checkboxes.forEach(function (checkbox) {

                    const node = checkbox.closest('[data-category-node]');

                    if (node.dataset.categoryTitle.includes(searchText)) {
                        totalResults++;
                    }

                });

                resultCount.textContent = totalResults + ' دسته‌بندی';

                noResults.classList.toggle('hidden', totalResults !== 0);

                clearSearch.classList.toggle('hidden', searchText === '');

            }

            // تایپ در جست‌وجو
            categorySearch.addEventListener('input', searchCategories);

            // پاک کردن جست‌وجو
            clearSearch.addEventListener('click', function () {

                categorySearch.value = '';

                searchCategories();

                categorySearch.focus();

            });

            // اجرای اولیه
            updateSelection();

            searchCategories();

        });
    </script>
    <script src="{{ asset('js/numberFormat.js') }}"></script>
    {{-- @include('admin.product.categoryCreatePopup') --}}
@endsection
