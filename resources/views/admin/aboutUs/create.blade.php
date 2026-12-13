@extends('admin.app.dashboard')

@section('title', 'طبابوک | درباره ما')

@section('content')

<div class="w-full h-dvh fixed inset-0 bg-[#4c6b62]/50 backdrop-blur-sm z-[999] flex justify-center items-center invisible opacity-0 transition-all duration-300"
        id="successMessage">

        <div class="w-11/12 sm:w-8/12 lg:w-1/3 p-6 rounded-2xl bg-[#FBF6EF] relative shadow-2xl shadow-[#66827a]/15 border border-[#D5DFE4] transition-all duration-300 whiteBlock scale-80">

            <!-- Close Button -->
            <button onclick="closeMessage()"
                class="absolute cursor-pointer top-4 left-4 text-[#8c908e] hover:text-[#4c6b62] hover:bg-[#f7f2e8] p-2 rounded-full transition">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/>
                </svg>
            </button>

            <!-- Success Icon -->
            <div class="flex justify-center mt-4 mb-5">
                <div class="w-20 h-20 bg-[#bbdfca]/40 rounded-full flex justify-center items-center ring-8 ring-[#bbdfca]/20">
                    <svg class="w-10 h-10 text-[#66827a]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="m5 12 4 4L19 6"/>
                    </svg>
                </div>
            </div>

            <!-- Content -->
            <div class="text-center">

                <h3 class="text-xl sm:text-2xl font-bold text-[#4c6b62] mb-3">
                    عملیات موفقیت‌آمیز بود!
                </h3>

                <p class="text-sm sm:text-base leading-7 text-[#8c908e] mb-6">
                   اطلاعات درباره ما ذخیره شد
                </p>

                <!-- Button -->
                <button onclick="closeMessage()"
                    class="w-full cursor-pointer py-3 rounded-xl bg-[#A2DDCE] hover:brightness-110 text-[#4c6b62] font-bold border border-[#95ADA2]/40 shadow-sm shadow-[#66827a]/10 transition-all duration-300 hover:shadow-md hover:shadow-[#66827a]/15 active:scale-[0.98]">
                    متوجه شدم
                </button>

            </div>

        </div>
    </div>

<div class="w-full px-3 lg:px-6 py-6">

    <div class="bg-white rounded-3xl shadow-lg border border-[#EAE6D9] overflow-hidden">

        {{-- Header --}}
        <div class="bg-[#EAF0E7] px-6 py-6 lg:px-8 flex items-center gap-4 border-b border-[#DCE5D8]">
            <div class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center shadow-sm">
                <svg class="w-7 h-7 text-[#42634F]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 6.5c-4.5 0-8 2.5-8 5.5s3.5 5.5 8 5.5 8-2.5 8-5.5-3.5-5.5-8-5.5Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/>
                </svg>
            </div>

            <div>
                <h1 class="text-xl lg:text-2xl font-black text-[#294A38]">
                    مدیریت صفحه درباره ما
                </h1>
                <p class="text-sm text-[#718574] mt-1">
                    اطلاعات و محتوای معرفی فروشگاه را ویرایش کنید.
                </p>
            </div>
        </div>

        <form action="{{ route('aboutUs.updateOrcreate') }}"
              method="post"
              id="form"
              enctype="multipart/form-data"
              class="p-5 lg:p-8">

            @csrf

            @if($aboutUs)
                <input type="hidden" name="id" value="{{ $aboutUs->id }}">
            @endif

            {{-- Main information --}}
            <div class="rounded-2xl border border-[#E8E2D3] overflow-hidden mb-7">

                <div class="bg-[#F7F4EA] px-5 py-4 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#E9EEDC] flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#647449]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M4 6h16M4 12h16M4 18h10"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-[#354C3C]">اطلاعات اصلی</h2>
                        <p class="text-xs text-[#8B8B76] mt-1">عنوان و توضیحات صفحه درباره ما</p>
                    </div>
                </div>

                <div class="p-5 lg:p-6 grid grid-cols-1 gap-5">

                    <div>
                        <label for="title" class="block text-sm font-bold text-[#405444] mb-2">
                            عنوان صفحه
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            name="title"
                            id="title"
                            value="{{ $aboutUs?->title }}"
                            placeholder="عنوان درباره ما را وارد کنید..."
                            class="w-full rounded-xl border border-[#E2DED1] bg-[#FCFBF7] px-4 py-3 text-sm text-[#354C3C] outline-none transition focus:border-[#6AA28D] focus:ring-2 focus:ring-[#6AA28D]/20"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-[#405444] mb-2">
                            توضیحات صفحه
                        </label>

                        <textarea
                            name="description"
                            rows="7"
                            placeholder="متن معرفی فروشگاه را وارد کنید..."
                            class="w-full rounded-xl border border-[#E2DED1] bg-[#FCFBF7] px-4 py-3 text-sm text-[#354C3C] outline-none resize-y transition focus:border-[#6AA28D] focus:ring-2 focus:ring-[#6AA28D]/20"
                        >{{ $aboutUs?->description }}</textarea>
                    </div>

                </div>
            </div>

            {{-- Image information --}}
            <div class="rounded-2xl border border-[#E5DEC9] overflow-hidden">

                <div class="bg-[#F3F0E3] px-5 py-4 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-[#E8E6D1] flex items-center justify-center">
                        <svg class="w-5 h-5 text-[#7B8050]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M4 5h16v14H4z"/>
                            <circle cx="9" cy="10" r="1.5" stroke-width="1.8"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="m20 15-5-5L5 19"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-[#514F36]">تصویر صفحه</h2>
                        <p class="text-xs text-[#89856B] mt-1">تصویر و متن همراه آن</p>
                    </div>
                </div>

                <div class="p-5 lg:p-6 space-y-5">

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                        <div>
                            <label for="image_title" class="block text-sm font-bold text-[#405444] mb-2">
                                عنوان تصویر
                            </label>

                            <input
                                type="text"
                                name="image_title"
                                id="image_title"
                                value="{{ $aboutUs?->image_title }}"
                                placeholder="عنوان تصویر را وارد کنید..."
                                class="w-full rounded-xl border border-[#E2DED1] bg-[#FCFBF7] px-4 py-3 text-sm text-[#354C3C] outline-none transition focus:border-[#6AA28D] focus:ring-2 focus:ring-[#6AA28D]/20"
                            >
                        </div>

                        <div>
                            <label for="image_subtitle" class="block text-sm font-bold text-[#405444] mb-2">
                                زیرعنوان تصویر
                            </label>

                            <input
                                type="text"
                                name="image_subtitle"
                                id="image_subtitle"
                                value="{{ $aboutUs?->image_subtitle }}"
                                placeholder="زیرعنوان تصویر را وارد کنید..."
                                class="w-full rounded-xl border border-[#E2DED1] bg-[#FCFBF7] px-4 py-3 text-sm text-[#354C3C] outline-none transition focus:border-[#6AA28D] focus:ring-2 focus:ring-[#6AA28D]/20"
                            >
                        </div>

                    </div>

                    <div>
                        <label for="image" class="block text-sm font-bold text-[#405444] mb-2">
                            انتخاب تصویر
                        </label>

                        <div class="rounded-2xl border-2 border-dashed border-[#B8C5A5] bg-[#F8F7EF] p-5 lg:p-7">

                            <div class="flex flex-col lg:flex-row items-center gap-5">

                                <div class="w-full lg:w-1/3">
                                    @if($aboutUs?->image)
                                        <img
                                            src="{{ asset('storage/' . $aboutUs->image) }}"
                                            alt="تصویر درباره ما"
                                            class="w-full max-h-52 object-contain rounded-xl"
                                        >
                                    @else
                                        <div class="h-40 rounded-xl bg-[#EAEBDD] flex flex-col items-center justify-center gap-3">
                                            <svg class="w-12 h-12 text-[#87936B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M4 5h16v14H4z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="m4 16 5-5 4 4 3-3 4 4"/>
                                            </svg>
                                            <span class="text-xs text-[#81876C]">پیش‌نمایش تصویر</span>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex-1 text-center lg:text-right">
                                    <p class="text-sm font-bold text-[#405444] mb-2">
                                        تصویر موردنظر خود را انتخاب کنید
                                    </p>

                                    <p class="text-xs text-[#898B78] mb-4">
                                        فرمت‌های مجاز: JPG، PNG و WEBP
                                    </p>

                                    <input
                                        type="file"
                                        name="image"
                                        id="image"
                                        accept="image/*"
                                        class="block w-full text-sm text-[#69745E]
                                        file:ml-4 file:rounded-lg file:border-0
                                        file:bg-[#647B58] file:px-4 file:py-2.5
                                        file:text-sm file:font-bold file:text-white
                                        hover:file:bg-[#506747] file:cursor-pointer"
                                    >
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Submit --}}
            <div class="flex justify-end mt-7">
                <button
                    class="flex items-center justify-center gap-2 rounded-xl bg-[#294A38] hover:bg-[#1E3F34] text-white font-bold text-sm px-9 py-3.5 shadow-md shadow-[#294A38]/20 transition duration-200 cursor-pointer"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7"/>
                    </svg>
                    ذخیره 
                </button>
            </div>

        </form>
    </div>
</div>
@session('success')
<script>
    function openMessage(){
            document.getElementById('successMessage').classList.remove('invisible', 'opacity-0')
            document.getElementById('successMessage').querySelector('.whiteBlock').classList.remove('scale-80')
        }

        function closeMessage(){
            document.getElementById('successMessage').classList.add('invisible', 'opacity-0')
            document.getElementById('successMessage').querySelector('.whiteBlock').classList.add('scale-80')
        }
        openMessage()
        setTimeout(()=>{
            closeMessage()
        }, 3000)
</script>
@endsession

@endsection