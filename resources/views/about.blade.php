@extends('app.document')
@section('title', 'درباره ما')
@section('content')
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        vazir: ['Ketabyar', 'Tahoma', 'Arial', 'sans-serif']
                    },
                    colors: {
                        brand: '#0b8f4d',
                        brandDark: '#08733e',
                        cream: '#f7f2e9',
                        softGreen: '#edf6ed'
                    },
                    boxShadow: {
                        soft: '0 12px 40px rgba(20, 60, 35, .08)'
                    }
                }
            }
        }
    </script>
    <style>
        @font-face { font-family: Ketabyar; src: url("assets/fonts/NotoKufiArabic-Regular.ttf") format("truetype"); font-weight: bold; font-display: swap; }
        @font-face { font-family: Ketabyar; src: url("assets/fonts/NotoKufiArabic-Medium.ttf") format("truetype"); font-weight: bold; font-display: swap; }
        @font-face { font-family: Ketabyar; src: url("assets/fonts/NotoKufiArabic-Bold.ttf") format("truetype"); font-weight: bold; font-display: swap; }
        @font-face { font-family: Ketabyar; src: url("assets/fonts/NotoKufiArabic-ExtraBold.ttf") format("truetype"); font-weight: bold; font-display: swap; }
    </style>
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: Vazirmatn, Tahoma, Arial, sans-serif; }
        .container-x { width: min(1180px, calc(100% - 32px)); margin-inline: auto; }
        .glass { background: rgba(255,255,255,.76); backdrop-filter: blur(12px); }
        .line-title::after {
            content: ""; display: block; width: 46px; height: 3px;
            background: #0b8f4d; border-radius: 99px; margin: 10px auto 0;
        }
        .hero-image { min-height: 420px; }
        @media (max-width: 768px) {
            .hero-image { min-height: 280px; }
        }
    </style>


<div class="bg-white text-slate-800">


<!-- Header -->


<main>
    
<!-- Hero -->
<section id="about" class="bg-cream overflow-hidden py-12 sm:py-16 lg:py-20">
    <div class="container-x">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-16 items-center">

            <!-- Right: About Text -->
            <div class="order-2 lg:order-1 text-right">

                

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-[1.7] text-slate-900">
                    درباره ما
                </h1>

                <h2 class="mt-4 text-xl sm:text-2xl font-bold text-brand leading-relaxed">
                    {{ $aboutUs->title }}
                </h2>

                <p class="mt-6 text-sm sm:text-base leading-9 text-slate-600 text-justify whitespace-pre-line">
                    {{ $aboutUs->description }}
                </p>

                <div class="mt-8 flex items-center gap-3">
                    <span class="w-12 h-1 rounded-full bg-brand"></span>
                    <span class="w-3 h-1 rounded-full bg-brand/30"></span>
                    <span class="w-2 h-1 rounded-full bg-brand/20"></span>
                </div>

            </div>


            <!-- Left: Image -->
            <div class="order-1 lg:order-2 relative">

                <div class="relative rounded-[30px] overflow-hidden bg-softGreen p-3 sm:p-4 shadow-soft">

                    @if($aboutUs->image)

                        <div class="relative overflow-hidden rounded-[22px] h-[300px] sm:h-[400px] lg:h-[460px]">

                            <img
                                src="{{ asset('storage/' . $aboutUs->image) }}"
                                alt="{{ $aboutUs->image_title }}"
                                class="w-full h-full object-cover"
                            >

                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>

                            <!-- Image Text -->
                            <div class="absolute bottom-0 right-0 left-0 p-6 sm:p-8 text-white">

                                @if($aboutUs->image_title)
                                    <h3 class="text-xl sm:text-2xl font-bold leading-relaxed">
                                        {{ $aboutUs->image_title }}
                                    </h3>
                                @endif

                                @if($aboutUs->image_subtitle)
                                    <p class="mt-2 text-sm sm:text-base text-white/90 leading-7">
                                        {{ $aboutUs->image_subtitle }}
                                    </p>
                                @endif

                            </div>

                        </div>

                    @else

                        <div class="h-[300px] sm:h-[400px] lg:h-[460px] rounded-[22px] bg-[#E3EDE0] flex items-center justify-center">
                            <span class="text-slate-500 text-sm">تصویری برای نمایش ثبت نشده است.</span>
                        </div>

                    @endif

                </div>

                <!-- Decorative Element -->
                <div class="absolute -bottom-4 -left-4 w-20 h-20 rounded-3xl bg-brand/10 -z-10"></div>

            </div>

        </div>

    </div>
</section>


   
</main>

<!-- Footer -->


</div>
<script>
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    menuBtn.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
</script>

@endsection

