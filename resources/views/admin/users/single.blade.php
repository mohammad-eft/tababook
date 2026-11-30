@extends('admin.app.dashboard')
@section('title')
طبابوک | {{ $user->name.' '.$user->family }}
@endsection
@section('content')
        <div class="w-full">
            <div class="flex flex-col border-none rounded-[18px]">
                <div class="block lg:flex flex-row justify-between gap-8">
                    <div class="flex flex-col xm:flex-row lg:flex-row gap-5 py-3 rounded-full">

                        <div class="flex flex-col justify-end">
                            <div class="div1 text-center lg:text-start">
                                <strong class="text-[#344B43] text-lg font-bold">{{ $user->name }} {{ $user?->family }}</strong>
                            </div>
                            <div class="div2 hidden">
                                <ul class="flex flex-col lg:flex-row gap-3 text-[#87978F]">
                                    <li>
                                        <a href="">توسعه دهنده</a>
                                    </li>
                                    <li>
                                        <a href="">منطقه زندگی</a>
                                    </li>
                                    <li>
                                        <a href="">max@kt.com</a>
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

            <div class="pt-3 mt-4 lg:mt-8">
                {{-- @dd($user); --}}
                <div class="rounded-[18px] lg:p-5 p-2 mb-3 lg:mb-5 bg-white border border-[#E9E2D9] shadow-[0_5px_22px_rgba(76,107,98,0.07)]">
                    <h1 class="lg:text-xl mt-5 font-bold mx-2 text-[#344B43]">جزییات پروفایل </h1>
                    <div class='flex gap-2 '>
                        @can('access',['edit_user'])
                            <li class="flex justify-center">
                                <a href="{{ route('user.edit', [$user]) }}"
                                    class="w-fit flex flex-row items-center gap-2 justify-center bg-[#4C6B62] hover:bg-[#3B554D] p-1.5 rounded-lg border border-[#3B554D] transition-colors shadow-[0_3px_8px_rgba(76,107,98,0.18)]"
                                    title="ویرایش">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 512 512">
                                        <path fill="white" d="M441 58.9L453.1 71c9.4 9.4 9.4 24.6 0 33.9L424 134.1 377.9 88 407 58.9c9.4-9.4 24.6-9.4 33.9 0zM209.8 256.2L344 121.9 390.1 168 255.8 302.2c-2.9 2.9-6.5 5-10.4 6.1l-58.5 16.7 16.7-58.5c1.1-3.9 3.2-7.5 6.1-10.4zM373.1 25L175.8 222.2c-8.7 8.7-15 19.4-18.3 31.1l-28.6 100c-2.4 8.4-.1 17.4 6.1 23.6s15.2 8.5 23.6 6.1l100-28.6c11.8-3.4 22.5-9.7 31.1-18.3L487 138.9c28.1-28.1 28.1-73.7 0-101.8L474.9 25C446.8-3.1 401.2-3.1 373.1 25zM88 64C39.4 64 0 103.4 0 152V424c0 48.6 39.4 88 88 88H360c48.6 0 88-39.4 88-88V312c0-13.3-10.7-24-24-24s-24 10.7-24 24V424c0 22.1-17.9 40-40 40H88c-22.1 0-40-17.9-40-40V152c0-22.1 17.9-40 40-40H200c13.3 0 24-10.7 24-24s-10.7-24-24-24H88z"/>
                                    </svg>
                                    <span class='text-white font-bold'>ویرایش</span>
                                </a>
                            </li>
                        @endcan
                        @can('access',['delete_user'])
                            <li class="flex justify-center">
                                <a href="{{ route('user.delete', [$user]) }}"
                                    class="w-fit flex flex-row items-center gap-2 justify-center bg-[#FBEAEC] hover:bg-[#D96F7D] p-1.5 rounded-lg border border-[#F2DCDD] transition-colors group"
                                    title="حذف">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" viewBox="0 0 448 512">
                                        <path fill="#D96F7D" class="group-hover:fill-white transition-colors" d="M170.5 51.6L151.5 80h145l-19-28.4c-1.5-2.2-4-3.6-6.7-3.6H177.1c-2.7 0-5.2 1.3-6.7 3.6zm147-26.6L354.2 80H368h48 8c13.3 0 24 10.7 24 24s-10.7 24-24 24h-8V432c0 44.2-35.8 80-80 80H112c-44.2 0-80-35.8-80-80V128H24c-13.3 0-24-10.7-24-24S10.7 80 24 80h8H80 93.8l36.7-55.1C140.9 9.4 158.4 0 177.1 0h93.7c18.7 0 36.2 9.4 46.6 24.9zM80 128V432c0 17.7 14.3 32 32 32H336c17.7 0 32-14.3 32-32V128H80zm80 64V400c0 8.8-7.2 16-16 16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16zm80 0V400c0 8.8-7.2 16-16 16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16zm80 0V400c0 8.8-7.2 16-16 16s-16-7.2-16-16V192c0-8.8 7.2-16 16-16s16 7.2 16 16z"/>
                                    </svg>
                                    <span class='text-[#D96F7D] group-hover:text-white font-bold transition-colors'>حذف</span>
                                </a>
                            </li>
                        @endcan
                    </div>
                    <div class="w-full h-px bg-[#F0EAE2] my-5 "></div>
                    <div class="flex gap-7 sm:hidden">
                        <div class="flex w-full flex-col">
                            <label class="p-2.5 text-[#87978F] font-semibold text-sm">نام کامل</label>
                            <span class="p-2.5 text-[#344B43]"><strong>{{ $user->name}}
                                    {{ $user?->family }}</strong></span>
                                @if($user->name==null && $user->family==null)
                                    <span class="p-2.5 text-[#344B43]"><strong> بدون نام </strong></span>
                                @endif
                            <span class="p-2.5 text-[#344B43]">فائوس</span>
                            <label class="p-2.5 text-[#87978F] font-semibold text-sm">شماره تلفن</label>
                            <span class="p-2.5 text-[#465F56]">{{ $user->phoneNumber }}<mark
                                    class="mx-2 text-[#4C6B62] bg-[#EDF3EF] px-1.5 py-0.5 rounded-md border border-[#D5E2D9] text-xs font-bold">تایید
                                    شده</mark></span>
                            <label class="p-2.5 text-[#87978F] font-semibold text-sm">ایمیل</label>
                            <span class="p-2.5 text-[#465F56]">{{ $user->email ?? 'ثبت نشده' }}</span>
                            <label class="p-2.5 text-[#87978F] font-semibold text-sm">نقش</label>
                            <span class="p-2.5">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-[#EDF3EF] text-[#4C6B62] border border-[#D5E2D9]">{{ $user->roles[0]->fa_title}}</span>
                            </span>

                        </div>
                    </div>

                    <div class="sm:grid sm:grid-cols-2 sm:gap-2 hidden">
                        <div class="flex w-full flex-col">
                            <label class="p-2.5 text-[#87978F] font-semibold text-sm">نام کامل</label>
                            <label class="p-2.5 text-[#87978F] font-semibold text-sm">شماره تلفن</label>
                            <label class="p-2.5 text-[#87978F] font-semibold text-sm">نقش</label>
                            <label class="p-2.5 text-[#87978F] font-semibold text-sm">ایمیل</label>
                            {{-- <label class="p-2.5 text-gray-400">کشور </label>
                    <label class="p-2.5 text-gray-400">ارتباط</label> --}}
                        </div>
                        <div class="flex w-full flex-col">
                            <span class="p-2.5 text-[#344B43]"><strong>{{ $user->name }}
                                    {{ $user?->family }}</strong></span>
                                @if($user->name==null && $user->family==null)
                                    <span class="p-2.5 text-[#344B43]"><strong> بدون نام </strong></span>
                                @endif
                            {{-- <span class="p-2.5 text-gary-600">فائوس</span> --}}
                            <span class="p-2.5 text-[#465F56]">{{ $user->phoneNumber }}<mark
                                    class="mx-2 text-[#4C6B62] bg-[#EDF3EF] px-1.5 py-0.5 rounded-md border border-[#D5E2D9] text-xs font-bold">تایید
                                    شده</mark></span>
                            <span class="p-2.5">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-[#EDF3EF] text-[#4C6B62] border border-[#D5E2D9]">{{ $user->roles[0]->fa_title}}</span>
                            </span>
                            <span class="p-2.5 text-[#465F56]">{{ $user->email ?? 'ثبت نشده' }}</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
@endsection