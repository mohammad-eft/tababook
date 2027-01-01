
@extends('app.document')

@section('title', 'طبابوک | پلن‌های اجاره کتاب')

@section('content')

<div dir="rtl" class="min-h-screen bg-[#FBF8F3] pb-20">

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-[#344B43]">
        <div class="absolute -left-20 -top-24 h-72 w-72 rounded-full bg-white/5"></div>
        <div class="absolute -bottom-32 right-1/4 h-80 w-80 rounded-full bg-[#C6A77D]/10"></div>

        <div class="relative mx-auto flex w-11/12 max-w-7xl flex-col items-center py-16 text-center md:py-24">

            <span class="mb-5 rounded-full border border-white/20 px-5 py-2 text-xs text-[#E6D8C5]">
                تجربه‌ای متفاوت از کتاب‌خوانی
            </span>

            <h1 class="max-w-3xl text-3xl font-extrabold leading-[1.8] text-white md:text-5xl">
                کتاب‌های بیشتری بخوان،
                <span class="text-[#D9BD94]">هوشمندانه‌تر هزینه کن.</span>
            </h1>

            <p class="mt-5 max-w-xl text-sm leading-8 text-white/70 md:text-base">
                با انتخاب یکی از پلن‌های اجاره طبابوک،
                دنیای تازه‌ای از کتاب‌ها رو تجربه کن.
            </p>

            <a href="#plans"
               class="mt-8 rounded-xl bg-[#D9BD94] px-8 py-3.5 text-sm font-bold text-[#344B43] transition hover:bg-white">
                مشاهده پلن‌ها
            </a>

        </div>
    </section>


    {{-- Plans --}}
    <section id="plans" class="mx-auto w-11/12 max-w-6xl pt-16 md:pt-20">

        <div class="mb-12 text-center">
            <span class="text-xs font-bold tracking-widest text-[#A68A65]">
                RENTAL PLANS
            </span>

            <h2 class="mt-3 text-2xl font-extrabold text-[#344B43] md:text-3xl">
                پلن مناسب خودت رو انتخاب کن
            </h2>

            <p class="mt-3 text-sm text-slate-500">
                مدت و هزینه اشتراک رو متناسب با نیازت انتخاب کن.
            </p>
        </div>


        @if($plans->isNotEmpty())

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">

                @foreach($plans as $plan)

                    <div class="group relative flex flex-col overflow-hidden rounded-3xl border border-[#E8E0D5] bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                        <div class="mb-6 flex items-center justify-between">

                            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-[#EDF1EC] text-[#4C6B62]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     width="25" height="25" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor"
                                     stroke-width="1.7" stroke-linecap="round"
                                     stroke-linejoin="round">
                                    <path d="M12 7v14"/>
                                    <path d="M3 18V5a2 2 0 0 1 2-2h4a3 3 0 0 1 3 3 3 3 0 0 1 3-3h4a2 2 0 0 1 2 2v13"/>
                                    <path d="M3 18a2 2 0 0 0 2 2h4a3 3 0 0 1 3 3 3 3 0 0 1 3-3h4a2 2 0 0 0 2-2"/>
                                </svg>
                            </div>

                            <span class="rounded-full bg-[#F7F3ED] px-3 py-1.5 text-[11px] font-semibold text-[#9A805F]">
                                پلن اجاره
                            </span>

                        </div>


                        <h3 class="text-xl font-extrabold text-[#344B43]">
                            {{ $plan->title }}
                        </h3>

                        <p class="mt-2 text-xs leading-6 text-slate-500">
                            انتخابی برای تجربه کتاب‌خوانی بیشتر
                        </p>


                        <div class="my-7 rounded-2xl bg-[#F8F6F1] p-5">

                            <span class="text-xs text-slate-500">
                                هزینه اشتراک
                            </span>

                            <div class="mt-2 flex items-baseline gap-2">
                                <span class="text-3xl font-extrabold tracking-tight text-[#344B43]">
                                    {{ number_format($plan->cost) }}
                                </span>

                                <span class="text-xs text-slate-500">
                                    تومان
                                </span>
                            </div>

                        </div>


                        <div class="mb-7 space-y-3">

                            <div class="flex items-center gap-2.5 text-xs text-slate-600">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#EDF1EC] text-[#4C6B62]">✓</span>
                                دسترسی به بخش اجاره کتاب
                            </div>

                            <div class="flex items-center gap-2.5 text-xs text-slate-600">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#EDF1EC] text-[#4C6B62]">✓</span>
                                امکان انتخاب کتاب‌های موجود
                            </div>

                            <div class="flex items-center gap-2.5 text-xs text-slate-600">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#EDF1EC] text-[#4C6B62]">✓</span>
                                مدیریت اعتبار اجاره
                            </div>

                        </div>


                        <div class="mt-auto">

                            <button type="button"
                                class="w-full rounded-xl bg-[#4C6B62] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#344B43]">
                                انتخاب این پلن
                                <span class="mr-2">←</span>
                            </button>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="rounded-3xl border border-dashed border-[#D8D0C5] bg-white px-6 py-16 text-center">
                <h3 class="text-lg font-bold text-[#344B43]">
                    در حال حاضر پلنی برای اجاره ثبت نشده است.
                </h3>
                <p class="mt-3 text-sm text-slate-500">
                    به‌زودی پلن‌های اجاره کتاب در دسترس شما قرار می‌گیرند.
                </p>
            </div>

        @endif

    </section>


    {{-- Information --}}
    <section class="mx-auto mt-16 w-11/12 max-w-6xl">

        <div class="flex flex-col items-center justify-between gap-6 rounded-3xl bg-[#EDEFE9] p-7 md:flex-row md:p-10">

            <div>
                <h3 class="text-xl font-extrabold text-[#344B43]">
                    چطور از اعتبار اجاره استفاده می‌کنی؟
                </h3>

                <p class="mt-3 max-w-2xl text-sm leading-8 text-slate-600">
                    بعد از خرید پلن، اعتبار اجاره در حساب کاربری شما فعال می‌شه
                    و می‌تونی کتاب‌های موردنظرت رو از بین کتاب‌های موجود انتخاب کنی.
                </p>
            </div>

            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white text-3xl text-[#4C6B62]">
                📚
            </div>

        </div>

    </section>

</div>

@endsection
