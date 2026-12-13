
@extends('app.document')

@section('title', 'ارتباط با ما')

@section('content')
    @php
        $contacts = Auth::user()->contactUs;
    @endphp

    <div class="w-full min-h-screen bg-[#fbf6ef] py-6 lg:py-10" dir="rtl">

        <div class="w-11/12 max-w-7xl mx-auto">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5 mb-8">

                <div>
                  

                    <h1 class="text-xl sm:text-2xl font-black text-[#354e46]">
                        پیام‌های ارتباط با ما
                    </h1>

                   
                </div>

                <a href="{{ route('contactUs.create') }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-[#4c6b62] hover:bg-[#3c594f] text-white text-sm font-bold transition-all shadow-sm">

                    <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 19l-7-7 7-7" />
                    </svg>

                    بازگشت
                </a>

            </div>

            {{-- Main Content --}}
            <div class="bg-white rounded-2xl border border-[#eee8df] shadow-sm overflow-hidden">

                {{-- Toolbar --}}
                <form action="{{ route('contactUs.deleteAll') }}" method="POST"
                    id="contactForm" class="w-full">

                    @csrf

                    <div class="p-4 sm:p-5 border-b border-[#f0ece6] flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                        <div>
                            <h2 class="font-bold text-[#354e46] text-sm sm:text-base">
                                فهرست پیام‌ها
                            </h2>
                            
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-4">

                            <label class="flex items-center gap-2 cursor-pointer text-xs sm:text-sm text-gray-600">
                                <input type="checkbox" id="all" onchange="checkAll()"
                                    class="size-4 accent-[#4c6b62] cursor-pointer rounded">
                                انتخاب همه
                            </label>

                            <button type="submit"
                                onclick="return confirm('آیا از حذف پیام‌های انتخاب‌شده اطمینان دارید؟')"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-xs sm:text-sm font-bold transition-all">

                                <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16" />
                                </svg>

                                حذف انتخاب‌شده‌ها
                            </button>

                        </div>
                    </div>

                    {{-- Desktop Table --}}
                    <div class="hidden lg:block overflow-x-auto">

                        <table class="w-full text-sm text-center">

                            <thead class="bg-[#f8f5ef] text-[#4c6b62]">
                                <tr>
                                    <th class="px-4 py-4 w-12">انتخاب</th>
                                    <th class="px-4 py-4 w-16">ردیف</th>
                                    <th class="px-4 py-4">عنوان</th>
                                    <th class="px-4 py-4">توضیحات</th>
                                    <th class="px-4 py-4">شماره تماس</th>
                                    <th class="px-4 py-4 w-40">عملیات</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-[#f1ede7]">

                                @forelse($contacts as $i => $contactUs)

                                    <tr class="hover:bg-[#fcfaf6] transition-colors">

                                        <td class="px-4 py-5">
                                            <input type="checkbox" name="allContactUs[]"
                                                value="{{ $contactUs->id }}"
                                                class="check size-4 accent-[#4c6b62] cursor-pointer">
                                        </td>

                                        <td class="px-4 py-5 text-gray-400 font-medium">
                                            {{ $i + 1 }}
                                        </td>

                                        <td class="px-4 py-5">
                                            <span class="font-bold text-[#354e46]">
                                                {{ $contactUs->title }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-5 max-w-xs">
                                            <p class="text-gray-500 text-xs leading-7 line-clamp-2">
                                                {{ $contactUs->description }}
                                            </p>
                                        </td>

                                        <td class="px-4 py-5">
                                            <span class="text-gray-600 font-medium" dir="ltr">
                                                {{ $contactUs->phoneNumber }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-5">
                                            <div class="flex items-center justify-center gap-2">

                                                <a href="{{ route('contactUs.show', [$contactUs]) }}"
                                                    title="مشاهده"
                                                    class="size-9 rounded-lg bg-[#eaf1ed] text-[#4c6b62] hover:bg-[#4c6b62] hover:text-white flex items-center justify-center transition-all">
                                                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                            d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z" />
                                                        <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                                                    </svg>
                                                </a>

                                                <a href="{{ route('contactUs.edit', [$contactUs]) }}"
                                                    title="ویرایش"
                                                    class="size-9 rounded-lg bg-[#f2edf9] text-[#9479bd] hover:bg-[#9479bd] hover:text-white flex items-center justify-center transition-all">
                                                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                            d="M16.862 4.487l1.687-1.688a2.12 2.12 0 013 3l-12.75 12.75a4.5 4.5 0 01-1.897 1.13L4 20.25l.57-2.902a4.5 4.5 0 011.13-1.897L16.862 4.487z" />
                                                    </svg>
                                                </a>

                                                <a href="{{ route('contactUs.delete', [$contactUs]) }}"
                                                    onclick="return confirm('از حذف این پیام اطمینان دارید؟')"
                                                    title="حذف"
                                                    class="size-9 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white flex items-center justify-center transition-all">
                                                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                            d="M6 7h12m-11 0l.8 13h8.4L17 7M9 7V4h6v3m-5 4v5m4-5v5" />
                                                    </svg>
                                                </a>

                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6" class="py-16">
                                            <div class="flex flex-col items-center justify-center">

                                                <div class="size-20 rounded-full bg-[#f8f5ef] flex items-center justify-center mb-4">
                                                    <svg class="size-9 text-[#95ADA2]" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1.5"
                                                            d="M3 8l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                                                    </svg>
                                                </div>

                                                <h3 class="font-bold text-[#354e46]">
                                                    هنوز پیامی ثبت نشده!
                                                </h3>

                                        

                                            </div>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    {{-- Mobile Cards --}}
                    <div class="lg:hidden divide-y divide-[#f1ede7]">

                        @forelse($contacts as $i => $contactUs)

                            <div class="p-4 sm:p-5 hover:bg-[#fcfaf6] transition-colors">

                                <div class="flex items-start gap-3">

                                    <input type="checkbox" name="allContactUs[]"
                                        value="{{ $contactUs->id }}"
                                        class="check size-4 mt-1 accent-[#4c6b62] cursor-pointer">

                                    <div class="flex-1 min-w-0">

                                        <div class="flex items-start justify-between gap-2">

                                            <div class="min-w-0">
                                                <span class="text-[10px] text-gray-400">
                                                    پیام شماره {{ $i + 1 }}
                                                </span>

                                                <h3 class="font-bold text-[#354e46] text-sm mt-1 break-words">
                                                    {{ $contactUs->title }}
                                                </h3>
                                            </div>

                                            <span class="shrink-0 text-[10px] bg-[#eaf1ed] text-[#4c6b62] rounded-full px-2.5 py-1">
                                                پیام
                                            </span>

                                        </div>

                                        <p class="text-xs text-gray-500 leading-7 mt-3 break-words">
                                            {{ $contactUs->description }}
                                        </p>

                                        <div class="flex items-center gap-2 text-xs text-gray-500 mt-3">
                                            <svg class="size-4 text-[#95ADA2]" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="1.8"
                                                    d="M3 5a2 2 0 012-2h3l2 5-2 1a11 11 0 005 5l1-2 5 2v3a2 2 0 01-2 2A16 16 0 013 5z" />
                                            </svg>

                                            <span dir="ltr">{{ $contactUs->phoneNumber }}</span>
                                        </div>

                                        <div class="flex items-center gap-2 mt-4 pt-3 border-t border-[#f1ede7]">

                                            <a href="{{ route('contactUs.show', [$contactUs]) }}"
                                                class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg bg-[#eaf1ed] text-[#4c6b62] text-xs font-bold">
                                                مشاهده
                                            </a>

                                            <a href="{{ route('contactUs.edit', [$contactUs]) }}"
                                                class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg bg-[#f2edf9] text-[#9479bd] text-xs font-bold">
                                                ویرایش
                                            </a>

                                            <a href="{{ route('contactUs.delete', [$contactUs]) }}"
                                                onclick="return confirm('از حذف این پیام اطمینان دارید؟')"
                                                class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg bg-red-50 text-red-500 text-xs font-bold">
                                                حذف
                                            </a>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        @empty

                            <div class="py-14 text-center">
                                <p class="text-sm font-bold text-[#354e46]">
                                    هنوز پیامی ثبت نشده است.
                                </p>
                               
                            </div>

                        @endforelse

                    </div>

                </form>

            </div>

            <p class="text-center text-[11px] text-gray-400 mt-5">
                مدیریت پیام‌های کاربران طبابوک
            </p>

        </div>

    </div>

    <script src="{{ asset('assets/js/checkAll.js') }}"></script>
@endsection
