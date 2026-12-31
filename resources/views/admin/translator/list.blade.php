
@extends('admin.app.dashboard')

@section('title', 'طبابوک | لیست مترجمان')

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

        /* کارت اصلی */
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

        /* هدر جدول */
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
            white-space: nowrap;
        }

        .dark .vafadar-table-header th {
            color: #C5C0B8;
        }

        /* ردیف‌ها */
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

        /* بج شناسه */
        .vafadar-translator-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: bold;
            background: #EAF0EC;
            color: #4C6B62;
            border: 1px solid #D6E2DB;
        }

        .dark .vafadar-translator-badge {
            background: #34483F;
            color: #C5D8CC;
            border-color: #526A5D;
        }

        /* تصویر مترجم */
        .vafadar-thumb {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid var(--metronic-border);
            transition: all 0.3s ease;
        }

        .vafadar-thumb:hover {
            transform: scale(1.1);
            border-color: var(--metronic-primary-light);
            box-shadow: 0 4px 12px rgba(76,107,98,0.15);
        }

        /* دکمه‌های عملیات */
        .vafadar-action-group {
            display: flex;
            align-items: center;
            justify-content: center;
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

        /* شمارنده */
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

        /* جستجو */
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

        /* اسکرول جدول */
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

        /* حالت خالی */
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

        /* دکمه افزودن */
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

        /* ریسپانسیو */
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
                padding: 8px;
                font-size: 12px;
            }

            .vafadar-table-header th {
                padding: 8px;
                font-size: 9px;
            }

            .vafadar-action-btn {
                padding: 6px 8px;
            }

            .vafadar-counter {
                font-size: 11px;
                padding: 4px 10px;
            }
        }
    </style>

    @if (session('success'))
        <div
            class="modal py-5 px-8 rounded-lg shadow-lg bg-green-100 fixed top-10 right-10 z-5 flex justify-center items-center transition-all duration-300">
            <span class="font-bold text-sm text-green-500"> {{ session('success') }} </span>
        </div>
    @endif
    @if (session('message'))
        <div
            class="modal py-5 px-8 rounded-lg shadow-lg bg-slate-100 fixed top-10 right-10 z-5 flex justify-center items-center transition-all duration-300">
            <span class="font-bold text-sm text-slate-500"> {{ session('message') }} </span>
        </div>
    @endif


    <div class="w-full">

        {{-- هدر صفحه --}}
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">

            <div>
                <h2 class="text-xl font-bold" style="color: var(--metronic-dark);">
                    لیست نویسندگان
                </h2>

                <p class="text-sm mt-1" style="color: var(--metronic-text-dark);">
                    مدیریت نویسندگان و اطلاعات آن‌ها
                </p>
            </div>

            <div class="flex items-center gap-3 flex-wrap">

                <a href="{{ route('translator.create') }}" class="vafadar-add-btn">

                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>

                    مترجم جدید

                </a>

            </div>

        </div>


        {{-- کارت جدول --}}
        <div class="vafadar-table-card">

            {{-- نوار جستجو --}}
            <div class="p-4 border-b" style="border-color: var(--metronic-border);">

                <div class="vafadar-search-wrap">

                    <svg class="search-icon w-5 h-5" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="M21 21l-4.35-4.35"/>
                    </svg>

                    <input
                        type="text"
                        id="searchtranslator"
                        placeholder="جستجوی مترجم..."
                        class="vafadar-search"
                    >

                </div>

            </div>


            {{-- جدول نویسندگان --}}
            <div class="vafadar-table-wrap overflow-x-auto rounded-2xl border border-[#E8E2D9] bg-white">

    <table class="w-full min-w-[520px]" id="translatorTable">

        <thead class="bg-[#FBF6EF]">
            <tr>
                <th class="px-5 py-4 text-right text-xs font-bold text-[#7B8495] w-24">
                    تصویر
                </th>

                <th class="px-5 py-4 text-right text-xs font-bold text-[#7B8495]">
                    نام مترجم
                </th>

                <th class="px-5 py-4 text-center text-xs font-bold text-[#7B8495] w-64">
                    عملیات
                </th>
            </tr>
        </thead>

        <tbody id="translatorTableBody" class="divide-y divide-[#F1EAE0]">

            @forelse($translators as $translator)

                <tr
                    class="group transition-colors duration-200 hover:bg-[#FCFAF6]"
                    data-id="{{ $translator->id }}"
                    data-name="{{ $translator->fullName }}"
                    data-bio="{{ $translator->bio }}"
                >

                    {{-- تصویر --}}
                    <td class="px-5 py-4">

                        <div class="w-12 h-12 rounded-xl overflow-hidden border border-[#E8E2D9] bg-[#FBF6EF] shadow-sm">

                            <img
                                class="w-full h-full object-cover"
                                src="{{ $translator->image ? asset('storage/' . $translator->image) : asset('assets/img/defaultPicture.jpg') }}"
                                alt="{{ $translator->fullName }}"
                            >

                        </div>

                    </td>

                    {{-- نام مترجم --}}
                    <td class="px-5 py-4">

                        <div class="flex flex-col gap-1">

                            <span class="text-sm font-bold text-[#29251F]">
                                {{ $translator->fullName }}
                            </span>

                            <span class="text-[11px] text-[#9A9CAE]">
                                شناسه مترجم: {{ $translator->id }}
                            </span>

                        </div>

                    </td>

                    {{-- عملیات --}}
                    <td class="px-5 py-4">

                        <div class="flex items-center justify-center gap-2">

                            {{-- مشاهده --}}
                            @can('access', ['list_translator'])

                                <a
                                    href="{{ route('translator.adminSingle', ['translator' => $translator->id]) }}"
                                    class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold text-[#4C6B62] bg-[#EDF3F0] hover:bg-[#DDEAE4] transition-all duration-200"
                                    title="مشاهده مترجم"
                                >

                                    <svg class="w-4 h-4" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>

                                    <span>مشاهده</span>

                                </a>

                            @endcan

                            {{-- ویرایش --}}
                            @can('access', ['edit_translator'])

                                <a
                                    href="{{ route('translator.edit', ['translator' => $translator->id]) }}"
                                    class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold text-[#A47732] bg-[#FBF3E5] hover:bg-[#F5E8D0] transition-all duration-200"
                                    title="ویرایش مترجم"
                                >

                                    <svg class="w-4 h-4" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>

                                    <span>ویرایش</span>

                                </a>

                            @endcan

                            {{-- حذف --}}
                            @can('access', ['delete_translator'])

                                <a
                                    href="{{ route('translator.delete', ['translator' => $translator->id]) }}"
                                    class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold text-[#C45D62] bg-[#FCEEEF] hover:bg-[#F8DDE0] transition-all duration-200"
                                    title="حذف مترجم"
                                    onclick="return confirm('آیا از حذف مترجم «{{ $translator->fullName }}» مطمئن هستید؟')"
                                >

                                    <svg class="w-4 h-4" viewBox="0 0 24 24"
                                         fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path d="M3 6h18"/>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    </svg>

                                    <span>حذف</span>

                                </a>

                            @endcan

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="3" class="px-5 py-16">

                        <div class="flex flex-col items-center justify-center text-center">

                            <div class="w-16 h-16 rounded-2xl bg-[#FBF6EF] flex items-center justify-center mb-4">

                                <svg class="w-8 h-8 text-[#95ADA2]" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="1.4">

                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M5 21v-2a7 7 0 0 1 14 0v2"/>

                                </svg>

                            </div>

                            <h3 class="text-sm font-bold text-[#29251F] mb-2">
                                هیچ مترجم‌ای یافت نشد
                            </h3>

                            <p class="text-xs text-[#7B8495]">
                                برای شروع، روی دکمه «مترجم جدید» کلیک کنید.
                            </p>

                        </div>

                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>

</div>
            

        </div>

    </div>


    {{-- جستجوی نویسندگان --}}
    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('searchtranslator');

            const table = document.getElementById('translatorTable');

            const rows = table.querySelectorAll('tbody tr');

            searchInput.addEventListener('input', function () {

                const query = this.value.toLowerCase().trim();

                rows.forEach(function (row) {

                    const name = row.getAttribute('data-name')?.toLowerCase() || '';

                    const bio = row.getAttribute('data-bio')?.toLowerCase() || '';

                    const id = row.getAttribute('data-id') || '';

                    const match =
                        name.includes(query) ||
                        bio.includes(query) ||
                        id.includes(query);

                    row.style.display = match ? '' : 'none';

                });

            });

        });

    </script>

@endsection
