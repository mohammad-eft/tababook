
@extends('app.document')

@section('title', 'جزئیات پیام ارتباط با ما')

@section('content')

    <div class="w-full min-h-screen bg-[#fbf6ef] py-6 lg:py-10" dir="rtl">

        <div class="w-11/12 max-w-5xl mx-auto">

            {{-- Header --}}
            <div class="flex items-center justify-between gap-3 mb-6">

                <div>
                  

                    <h1 class="text-xl lg:text-2xl font-black text-[#354e46] mt-2">
                        جزئیات پیام شما
                    </h1>

                
                </div>

                <a href="{{ route('contactUs.create') }}"
                    class="shrink-0 flex items-center gap-2 px-4 py-3 rounded-xl bg-white border border-[#e8e2d9] text-[#4c6b62] hover:bg-[#eaf1ed] transition-all text-xs sm:text-sm font-bold">

                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 19l-7-7 7-7" />
                    </svg>

                    بازگشت
                </a>

            </div>

            {{-- Message Card --}}
            <div class="bg-white rounded-2xl border border-[#eee8df] shadow-sm overflow-hidden">

                {{-- Card Header --}}
                <div class="p-5 lg:p-7 bg-gradient-to-l from-[#f8f5ef] to-white border-b border-[#f0ece6]">

                    <div class="flex items-center gap-4">

                        <div class="size-14 lg:size-16 rounded-2xl bg-[#fce9ed] flex items-center justify-center shrink-0">
                            <svg class="size-7 lg:size-8 text-[#d8798b]" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                    d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z" />
                            </svg>
                        </div>

                        <div class="min-w-0">
                            <span class="text-xs text-gray-400 block mb-2">
                                پیام ارتباط با ما
                            </span>

                            <h2 class="text-base lg:text-lg font-black text-[#354e46] break-words">
                                {{ $contactUs->title }}
                            </h2>
                        </div>

                    </div>

                </div>

                {{-- Card Body --}}
                <div class="p-5 lg:p-8">

                    <div class="flex flex-col gap-7">

                        {{-- Title --}}
                        <div>
                            <div class="flex items-center gap-2 mb-3">
                                <span class="size-7 rounded-lg bg-[#eaf1ed] flex items-center justify-center">
                                    <svg class="size-4 text-[#4c6b62]" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M4 6h16M4 12h10M4 18h7" />
                                    </svg>
                                </span>

                                <h3 class="text-sm font-bold text-[#354e46]">
                                    عنوان پیام
                                </h3>
                            </div>

                            <div class="bg-[#fbf6ef] rounded-xl p-4 text-sm text-gray-700 leading-7">
                                {{ $contactUs->title }}
                            </div>
                        </div>

                        {{-- Description --}}
                        <div>
                            <div class="flex items-center gap-2 mb-3">
                                <span class="size-7 rounded-lg bg-[#f2edf9] flex items-center justify-center">
                                    <svg class="size-4 text-[#9479bd]" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M8 10h8M8 14h5m-9 6l2.5-3H19a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </span>

                                <h3 class="text-sm font-bold text-[#354e46]">
                                    متن پیام شما
                                </h3>
                            </div>

                            <div class="bg-[#faf9fc] border border-[#eee9f5] rounded-xl p-4 lg:p-5 text-sm text-gray-600 leading-8 whitespace-pre-line break-words">
                                {{ $contactUs->description }}
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div>
                            <div class="flex items-center gap-2 mb-3">
                                <span class="size-7 rounded-lg bg-[#fce9ed] flex items-center justify-center">
                                    <svg class="size-4 text-[#d8798b]" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M3 5a2 2 0 012-2h3l2 5-2 1a11 11 0 005 5l1-2 5 2v3a2 2 0 01-2 2A16 16 0 013 5z" />
                                    </svg>
                                </span>

                                <h3 class="text-sm font-bold text-[#354e46]">
                                    شماره تماس
                                </h3>
                            </div>

                            <div class="bg-[#fbf6ef] rounded-xl p-4 flex items-center justify-between gap-3">

                                <span class="text-sm text-gray-700 font-bold" dir="ltr">
                                    {{ $contactUs->phoneNumber }}
                                </span>

                                <span class="text-xs text-[#95ADA2]">
                                    شماره ثبت‌شده
                                </span>

                            </div>
                        </div>

                    </div>

                </div>

                {{-- Footer --}}
               

            </div>

        </div>

    </div>

@endsection
