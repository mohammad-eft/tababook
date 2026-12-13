@extends('app.document')
@section('title', 'طبابوک | صفحه یافت نشد')
@section('content')

    <style>

        body {
            background: #FBF6EF;
        }

        .book {
            transform: rotate(-8deg);
            box-shadow: 12px 15px 0 #DCE6DF;
        }

        .float {
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        .dot {
            animation: pulse 2.5s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: .35; transform: scale(.9); }
            50% { opacity: 1; transform: scale(1.1); }
        }
    </style>

<!-- Main -->
<main class="flex-1 flex items-center justify-center px-5 py-10 sm:py-16">
    <div class="max-w-6xl w-full mx-auto grid grid-cols-1 lg:grid-cols-2 items-center gap-12 lg:gap-16">

        <!-- Illustration -->
        <div class="relative flex items-center justify-center order-1 lg:order-1">

            <div class="absolute w-64 h-64 sm:w-80 sm:h-80 rounded-full bg-[#E8E2D9] opacity-60"></div>
            <div class="absolute top-4 right-10 size-3 rounded-full bg-[#EA9CA1] dot"></div>
            <div class="absolute bottom-10 left-8 size-4 rounded-full bg-[#B4A0D4] dot"></div>
            <div class="absolute top-12 left-16 size-2 rounded-full bg-[#95ADA2] dot"></div>

            <div class="relative float w-64 h-72 sm:w-80 sm:h-80 flex items-center justify-center">

                <!-- Book -->
                <div class="book relative w-48 h-60 sm:w-56 sm:h-64 rounded-l-2xl rounded-r-md bg-[#4C6B62] border-r-[7px] border-[#354F46] flex flex-col items-center justify-center text-white overflow-hidden">
                    <div class="absolute top-0 right-0 w-3/4 h-full bg-white/5"></div>

                    <div class="relative z-10 text-center">
                        <div class="text-6xl sm:text-7xl font-black tracking-tight">404</div>
                        <div class="w-12 h-1 bg-[#EA9CA1] mx-auto my-4 rounded-full"></div>
                        <div class="text-sm font-bold">فصل گمشده!</div>
                    </div>

                    <div class="absolute bottom-5 left-5 text-white/20 text-5xl font-black">ط</div>
                </div>

                <!-- Bookmark -->
                <div class="absolute top-4 right-[29%] w-7 h-16 bg-[#EA9CA1]"
                     style="clip-path: polygon(0 0,100% 0,100% 100%,50% 75%,0 100%)"></div>

                <!-- Small book -->
                <div class="absolute -bottom-1 -right-2 w-16 h-20 rounded-lg bg-[#B4A0D4] border-b-4 border-[#9A86BD] rotate-12 shadow-lg"></div>

                <!-- Pencil -->
                <div class="absolute bottom-7 -left-3 w-3 h-28 rounded-full bg-[#E7B85C] rotate-[-30deg] shadow-md">
                    <div class="absolute -bottom-2 left-0 w-3 h-4 bg-[#D6B69A]"
                         style="clip-path: polygon(0 0,100% 0,50% 100%)"></div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="text-center lg:text-right order-2 lg:order-2">

                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#EA9CA1]/20 text-[#B96F78] text-xs sm:text-sm font-bold mb-6">
                    <span class="size-2 rounded-full bg-[#EA9CA1]"></span>
                    اوه! انگار این صفحه گم شده
                </span>

            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-black text-[#4C6B62] leading-tight">
                ۴۰۴
            </h1>

            <h2 class="text-xl sm:text-2xl font-extrabold mt-4 leading-relaxed">
                این صفحه توی قفسه‌هامون نیست!
            </h2>

            <p class="text-sm sm:text-base text-[#7B8495] leading-8 mt-4 max-w-md mx-auto lg:mx-0">
                شاید آدرس رو اشتباه وارد کردی یا این صفحه جابه‌جا شده.
                نگران نباش، کلی کتاب و دنیای تازه منتظرته!
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3 mt-8">
                <a href="{{ url('/') }}"
                   class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-[#4C6B62] text-white text-sm font-bold shadow-lg shadow-[#4C6B62]/20 hover:bg-[#3A554D] hover:-translate-y-1 transition duration-300">
                    برگشت به صفحه اصلی
                </a>

                <button onclick="history.back()"
                        class="w-full sm:w-auto px-8 py-3.5 rounded-xl border border-[#D9E2DC] bg-white text-[#4C6B62] text-sm font-bold hover:bg-[#F3F6F2] transition">
                    صفحه قبلی
                </button>
            </div>

            <div class="mt-10 pt-6 border-t border-[#E8E2D9] flex items-center justify-center lg:justify-start gap-2 text-xs text-[#95ADA2]">
                <span>با عشق، برای دنیای یادگیری</span>
                <span class="text-[#EA9CA1]">♥</span>
                <span class="font-bold text-[#4C6B62]">طبابوک</span>
            </div>

        </div>
    </div>
</main>

@endsection