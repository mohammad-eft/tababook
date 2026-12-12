@extends('app.document')

@section('title', 'طبابوک | سبد خرید')

@section('content')

    <!-- Header -->
    

    <main class="max-w-5xl mx-auto px-4 py-4 lg:py-8">

        <h1 class="text-lg lg:text-2xl font-bold text-[#4c6b62] mb-3 lg:mb-6">
            سبد خرید
        </h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-3" id="cartItemsBlock">

            </div>

            <aside class="lg:col-span-1 hidden" id="totalBlock">
                <div class="bg-[#FBF6EF] rounded-2xl p-5 shadow-md shadow-[#4c6b62]/10 border border-[#D5DFE4] lg:sticky lg:top-6">

                    <h2 class="font-bold text-[#4c6b62] mb-4">
                        خلاصه سفارش
                    </h2>

                    <div class="space-y-2.5 text-sm discountBlock">

                        <div class="justify-between text-[#ed8a9c] hidden">
                            <span>تخفیف</span>
                            <span class="in-fa" id="discountEl">0</span>
                        </div>

                    </div>

                    <div class="border-t border-dashed border-[#D5DFE4] my-4"></div>

                    <div class="flex justify-between items-center mb-5">

                        <span class="font-bold text-[#4c6b62]">
                            مبلغ قابل پرداخت
                        </span>

                        <div class="text-left">
                            <p class="font-bold text-lg text-[#4c6b62] in-fa" id="totalPriceEl">
                                0
                            </p>

                            <p class="text-xs text-[#8c908e]">
                                تومان
                            </p>
                        </div>

                    </div>

                    <a href="{{ route('checkout') }}"
                        class="w-full block text-center bg-[#A2DDCE] hover:brightness-110 text-[#4c6b62] font-bold py-3 rounded-xl transition-all duration-200 shadow-sm shadow-[#66827a]/15 hover:shadow-md hover:shadow-[#66827a]/20 active:scale-[0.98]">
                        تکمیل خرید
                    </a>

                   
                </div>
            </aside>

        </div>
    </main>

    <script>
        window.currentPage = 'cart'
    </script>

    <script src="{{ asset('js/cartPage.js') }}"></script>

@endsection