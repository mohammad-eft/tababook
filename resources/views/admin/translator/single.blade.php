
@extends('admin.app.dashboard')
@section('title')
    طبابوک | {{ $translator->fullName }}
@endsection

@section('content')

<div class="w-full space-y-5">

    {{-- سربرگ صفحه --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-xl font-bold text-[#29251F]">
                اطلاعات مترجم
            </h1>

            <p class="text-xs text-[#7B8495] mt-2">
                مشاهده مشخصات و اطلاعات مترجم
            </p>
        </div>

        <div class="flex items-center gap-2">

            <a href="{{ route('translator.adminList') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-[#E8E2D9] bg-white text-[#29251F] text-xs font-semibold hover:bg-[#FBF6EF] transition">

                <svg class="w-4 h-4" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 12H5"/>
                    <path d="m12 19-7-7 7-7"/>
                </svg>

                بازگشت به لیست

            </a>

            @can('access', ['edit_translator'])

                <a href="{{ route('translator.edit', ['translator' => $translator->id]) }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#4C6B62] text-white text-xs font-semibold hover:bg-[#3A554D] transition">

                    <svg class="w-4 h-4" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 20h9"/>
                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                    </svg>

                    ویرایش مترجم

                </a>

            @endcan

        </div>

    </div>


    {{-- کارت اطلاعات اصلی --}}
    <div class="bg-white border border-[#E8E2D9] rounded-2xl overflow-hidden shadow-sm">

        {{-- بخش بالایی --}}
        <div class="h-28 sm:h-36 bg-gradient-to-l from-[#3A554D] to-[#95ADA2] relative">

            <div class="absolute inset-0 opacity-10"
                 style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 18px 18px;">
            </div>

        </div>


        {{-- اطلاعات پروفایل --}}
        <div class="px-5 sm:px-8 pb-7">

            <div class="flex flex-col sm:flex-row sm:items-end gap-4 -mt-12 relative">

                {{-- تصویر مترجم --}}
                <div class="w-28 h-28 sm:w-32 sm:h-32 rounded-2xl border-4 border-white bg-[#FBF6EF] overflow-hidden shadow-md shrink-0">

                    <img
                        src="{{ $translator->image ? asset('storage/' . $translator->image) : asset('assets/img/defaultPicture.jpg') }}"
                        alt="{{ $translator->fullName }}"
                        class="w-full h-full object-cover"
                    >

                </div>


                {{-- نام و شناسه --}}
                <div class="pb-1 flex-1">

                    <h2 class="text-lg sm:text-xl font-bold text-[#29251F]">
                        {{ $translator->fullName }}
                    </h2>

                    <div class="flex items-center gap-2 mt-2">

                        <span class="text-xs text-[#7B8495]">
                            شناسه مترجم
                        </span>

                        <span class="text-xs font-bold text-[#4C6B62] bg-[#EDF3F0] px-2.5 py-1 rounded-lg">
                            #{{ $translator->id }}
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- بخش بیوگرافی --}}
    <div class="bg-white border border-[#E8E2D9] rounded-2xl shadow-sm overflow-hidden">

        {{-- عنوان بخش --}}
        <div class="px-5 sm:px-7 py-5 border-b border-[#F1EAE0] flex items-center gap-3">

            <div class="w-10 h-10 rounded-xl bg-[#EDF3F0] flex items-center justify-center">

                <svg class="w-5 h-5 text-[#4C6B62]" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 20h9"/>
                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                </svg>

            </div>

            <div>

                <h3 class="text-sm font-bold text-[#29251F]">
                    درباره مترجم
                </h3>

                <p class="text-[11px] text-[#7B8495] mt-1">
                    بیوگرافی و توضیحات ثبت‌شده برای مترجم
                </p>

            </div>

        </div>


        {{-- متن بیوگرافی --}}
        <div class="p-5 sm:p-7">

            @if($translator->bio)

                <div class="translator-bio text-sm text-[#4B4842] leading-8 break-words">
                    {!! $translator->bio !!}
                </div>

            @else

                <div class="flex flex-col items-center justify-center py-10 text-center">

                    <div class="w-14 h-14 rounded-2xl bg-[#FBF6EF] flex items-center justify-center mb-3">

                        <svg class="w-7 h-7 text-[#95ADA2]" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                        </svg>

                    </div>

                    <h4 class="text-sm font-bold text-[#29251F]">
                        بیوگرافی ثبت نشده است
                    </h4>

                    <p class="text-xs text-[#7B8495] mt-2">
                        هنوز توضیحاتی برای این مترجم وارد نشده است.
                    </p>

                </div>

            @endif

        </div>

    </div>


    {{-- عملیات پایین صفحه --}}
    @can('access', ['delete_translator'])

        <div class="flex justify-end">

            <a href="{{ route('translator.delete', ['translator' => $translator->id]) }}"
               onclick="return confirm('آیا از حذف مترجم «{{ $translator->fullName }}» مطمئن هستید؟')"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-semibold text-[#C45D62] bg-[#FCEEEF] hover:bg-[#F8DDE0] transition">

                <svg class="w-4 h-4" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 6h18"/>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                </svg>

                حذف مترجم

            </a>

        </div>

    @endcan

</div>


{{-- استایل محتوای بیوگرافی --}}
<style>

    .translator-bio p {
        margin-bottom: 12px;
    }

    .translator-bio h1,
    .translator-bio h2,
    .translator-bio h3 {
        color: #29251F;
        font-weight: 700;
        margin: 18px 0 10px;
    }

    .translator-bio ul,
    .translator-bio ol {
        padding-right: 25px;
        margin: 12px 0;
    }

    .translator-bio ul {
        list-style: disc;
    }

    .translator-bio ol {
        list-style: decimal;
    }

    .translator-bio img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        margin: 15px 0;
    }

    .translator-bio a {
        color: #4C6B62;
        text-decoration: underline;
    }

    .translator-bio blockquote {
        border-right: 3px solid #95ADA2;
        padding: 10px 15px;
        margin: 15px 0;
        background: #FBF6EF;
        border-radius: 8px;
    }

</style>

@endsection
