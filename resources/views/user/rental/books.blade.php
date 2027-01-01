@extends('app.document')

@section('title', 'طبابوک | کتابخانه اجاره')

@section('content')

<div dir="rtl" class="min-h-screen bg-[#FBF8F3] pb-20">

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-[#344B43]">
        <div class="absolute -left-20 -top-24 h-72 w-72 rounded-full bg-white/5"></div>
        <div class="absolute -bottom-32 right-1/4 h-80 w-80 rounded-full bg-[#C6A77D]/10"></div>

        <div class="relative mx-auto flex w-11/12 max-w-7xl flex-col items-center py-16 text-center md:py-20">

            <span class="mb-5 rounded-full border border-white/20 px-5 py-2 text-xs text-[#E6D8C5]">
                کتابخانه اجاره طبابوک
            </span>

            <h1 class="max-w-3xl text-3xl font-extrabold leading-[1.8] text-white md:text-5xl">
                کتاب مورد علاقه‌ات رو
                <span class="text-[#D9BD94]">انتخاب کن.</span>
            </h1>

            <p class="mt-5 max-w-xl text-sm leading-8 text-white/70 md:text-base">
                از میان کتاب‌های موجود انتخاب کن و تجربه تازه‌ای از کتاب‌خوانی داشته باش.
            </p>

        </div>
    </section>


    {{-- Books --}}
    <section class="mx-auto w-11/12 max-w-7xl pt-16">

        <div class="mb-10 flex flex-wrap items-center justify-between gap-4">

            <div>
                <span class="text-xs font-bold tracking-widest text-[#A68A65]">
                    RENTAL LIBRARY
                </span>

                <h2 class="mt-2 text-2xl font-extrabold text-[#344B43]">
                    کتاب‌های قابل اجاره
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    کتاب مورد نظرت رو از بین کتاب‌های موجود انتخاب کن.
                </p>
            </div>

            <div class="rounded-xl bg-white px-5 py-3 shadow-sm">
                <span class="text-xs text-slate-500">تعداد کتاب‌ها:</span>
                <span class="mr-1 font-extrabold text-[#344B43]">
                    {{ $books->count() }}
                </span>
            </div>

        </div>


        @if($books->isNotEmpty())

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                @foreach($books as $book)

                    @php
                        $mainMedia = $book->media->firstWhere('is_main', 1)
                            ?? $book->media->first();

                        $isAvailable = $book->count > 0;
                    @endphp

                    <div class="group flex flex-col overflow-hidden rounded-3xl border border-[#E8E0D5] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                        {{-- Image --}}
                        <div class="relative flex h-64 items-center justify-center overflow-hidden bg-[#F7F4EE] p-5">

                            @if($mainMedia)
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::url($mainMedia->media_path) }}"
                                    alt="{{ $book->title }}"
                                    class="h-full w-full object-contain transition duration-500 group-hover:scale-105"
                                >
                            @else
                                <div class="flex flex-col items-center gap-3 text-[#A6A196]">
                                    <span class="text-5xl">📚</span>
                                    <span class="text-xs">تصویری ثبت نشده</span>
                                </div>
                            @endif

                            {{-- Availability Badge --}}
                            <div class="absolute right-4 top-4">
                                @if($isAvailable)
                                    <span class="rounded-full bg-[#EDF1EC] px-3 py-1.5 text-[10px] font-bold text-[#4C6B62]">
                                        موجود
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-50 px-3 py-1.5 text-[10px] font-bold text-red-600">
                                        ناموجود
                                    </span>
                                @endif
                            </div>

                        </div>


                        {{-- Book Information --}}
                        <div class="flex flex-1 flex-col p-5">

                            <h3 class="line-clamp-1 text-base font-extrabold text-[#344B43]">
                                {{ $book->title }}
                            </h3>


                            <div class="mt-4 space-y-3 text-xs text-slate-500">

                                @if($book->writer)
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-[#4C6B62]">نویسنده:</span>
                                        <span>{{ $book->writer->title }}</span>
                                    </div>
                                @endif

                                @if($book->translator)
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-[#4C6B62]">مترجم:</span>
                                        <span>{{ $book->translator->title }}</span>
                                    </div>
                                @endif

                                @if($book->publication)
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-[#4C6B62]">انتشارات:</span>
                                        <span>{{ $book->publication->title }}</span>
                                    </div>
                                @endif

                            </div>


                            {{-- Categories --}}
                            @if($book->categories->isNotEmpty())
                                <div class="mt-4 flex flex-wrap gap-2">
                                    @foreach($book->categories as $category)
                                        <span class="rounded-lg bg-[#EDF1EC] px-2.5 py-1.5 text-[10px] text-[#4C6B62]">
                                            {{ $category->title }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif


                            {{-- Summary --}}
                            <p class="mt-4 line-clamp-3 text-xs leading-7 text-slate-500">
                                {{ $book->summary ?: $book->description }}
                            </p>


                            <div class="mt-auto">

                                {{-- Price --}}
                                <div class="mt-5 flex items-center justify-between border-t border-[#F0ECE5] pt-4">

                                    <span class="text-xs text-slate-500">
                                        قیمت کتاب
                                    </span>

                                    <div>
                                        <span class="font-extrabold text-[#344B43]">
                                            {{ number_format($book->primary_price) }}
                                        </span>

                                        <span class="text-[10px] text-slate-500">
                                            تومان
                                        </span>
                                    </div>

                                </div>


                                {{-- Stock --}}
                                <div class="mt-4 flex items-center justify-between rounded-xl bg-[#F8F6F1] px-4 py-3">

                                    <span class="text-xs text-slate-500">
                                        وضعیت موجودی
                                    </span>

                                    @if($isAvailable)
                                        <span class="text-xs font-bold text-[#4C6B62]">
                                            {{ $book->count }} نسخه موجود
                                        </span>
                                    @else
                                        <span class="text-xs font-bold text-red-500">
                                            فعلاً ناموجود
                                        </span>
                                    @endif

                                </div>


                                {{-- Rent Button --}}
                                <div class="mt-5">

                                    @if($isAvailable)

                                        <button
                                            type="button"
                                            class="w-full rounded-xl bg-[#4C6B62] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#344B43]"
                                        >
                                            اجاره این کتاب
                                            <span class="mr-2">←</span>
                                        </button>

                                    @else

                                        <button
                                            type="button"
                                            disabled
                                            class="w-full cursor-not-allowed rounded-xl bg-gray-100 px-5 py-3.5 text-sm font-bold text-gray-400"
                                        >
                                            ناموجود
                                        </button>

                                    @endif

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="rounded-3xl border border-dashed border-[#D8D0C5] bg-white px-6 py-20 text-center">

                <div class="text-5xl">📚</div>

                <h3 class="mt-5 text-lg font-extrabold text-[#344B43]">
                    هنوز کتابی ثبت نشده است.
                </h3>

                <p class="mt-3 text-sm text-slate-500">
                    به‌زودی کتاب‌های قابل اجاره در این بخش قرار می‌گیرند.
                </p>

            </div>

        @endif

    </section>

</div>

@endsection