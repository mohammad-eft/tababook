@extends('admin.app.dashboard')
@section('title', 'طبابوک | ویرایش کاربر')
@section('content')
    <div class="w-full">
        <div class="pb-5 w-full flex justify-center items-center">
            <h1 class="text-xl text-center font-bold lg:text-start text-[#344B43]">کاربر {{ $user->name }}{{ $user->family }}</h1>
        </div>
        </div>
        <div class="pt-3 mt-4 lg:mt-8">

            <form action="{{ route('user.update') }}" method="post"
                class="rounded-[18px] pb-4 bg-white border border-[#E9E2D9] shadow-[0_5px_22px_rgba(76,107,98,0.07)] transition-shadow hover:shadow-[0_8px_30px_rgba(76,107,98,0.10)]" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" value="{{ $user->id }}">
                <div class="border-b border-[#F0EAE2]">
                    <h2 class="text-xl mr-5 text-center lg:text-right py-4 font-bold text-[#344B43]">جزییات پروفایل</h2>
                </div>
                <div class="p-5 px-6">
                    <div class="w-full">
                        <div class="tsble">
                            <div class="flex flex-col lg:flex-row">
                                <div class="w-full lg:w-2/12 text-sm py-4 text-[#465F56] font-semibold">نام کامل</div>
                                <div class="w-full lg:w-10/12 text-sm py-4 flex flex-col lg:flex-row gap-4">
                                    <input
                                        class="w-full lg:w-1/2 p-4 rounded-xl focus:border-none focus:outline-none focus:bg-white focus:shadow-[0_0_0_4px_rgba(76,107,98,0.08)] bg-[#FBF6EF] border border-[#E9E2D9] text-[#465F56] placeholder:text-[#A6ADA6] transition"
                                        type="text" value="{{ $user->name }}" name="name" placeholder="نام"
                                        >
                                    <input
                                        class="w-full lg:w-1/2 p-4 rounded-xl focus:border-none focus:outline-none focus:bg-white focus:shadow-[0_0_0_4px_rgba(76,107,98,0.08)] bg-[#FBF6EF] border border-[#E9E2D9] text-[#465F56] placeholder:text-[#A6ADA6] transition"
                                        type="text" value="{{ $user->family }}" name="family"
                                        placeholder="نام خانوادگی" >
                                </div>
                            </div>
                            <div class="flex flex-col lg:flex-row">
                                <div class="w-full lg:w-2/12 text-sm py-4 text-[#465F56] font-semibold">شماره تلفن</div>
                                <div class="w-full lg:w-10/12 text-sm">
                                    <input
                                        class="w-full lg:w-1/2 p-4 rounded-xl focus:border-none focus:outline-none focus:bg-white focus:shadow-[0_0_0_4px_rgba(76,107,98,0.08)] bg-[#FBF6EF] border border-[#E9E2D9] text-[#465F56] placeholder:text-[#A6ADA6] transition"
                                        type="number" name="phoneNumber" value="{{ $user->phoneNumber }}"
                                        placeholder="شماره تلفن" >
                                        @error('phoneNumber')
                                            <span class="text-[#D96F7D] text-sm absolute bg-white right-3 -bottom-6">{{ $message }}</span>
                                        @enderror
                                </div>
                            </div>
                            <div class="flex flex-col lg:flex-row">
                                <div class="w-full lg:w-2/12 text-sm py-4 text-[#465F56] font-semibold">ایمیل</div>
                                <div class="w-full lg:w-10/12 text-sm py-4">
                                    <input
                                        class="w-full p-4 rounded-xl focus:border-none focus:outline-none focus:bg-white focus:shadow-[0_0_0_4px_rgba(76,107,98,0.08)] bg-[#FBF6EF] border border-[#E9E2D9] text-[#465F56] placeholder:text-[#A6ADA6] transition"
                                        type="email" name="email" value="{{ $user->email }}" placeholder="ایمیل">
                                </div>
                            </div>
                            <div class="flex flex-col lg:flex-row">
                                <div class="w-full lg:w-2/12 text-sm py-4 text-[#465F56] font-semibold">رمز عبور</div>
                                <div class="w-full lg:w-10/12 text-sm py-4">
                                    <input
                                        class="w-full p-4 rounded-xl focus:border-none focus:outline-none focus:bg-white focus:shadow-[0_0_0_4px_rgba(76,107,98,0.08)] bg-[#FBF6EF] border border-[#E9E2D9] text-[#465F56] placeholder:text-[#A6ADA6] transition"
                                        type="password" name="password" placeholder="رمز عبور">
                                        @error('password')
                                            <span class="text-[#D96F7D] text-sm absolute bg-white right-3 -bottom-6">{{ $message }}</span>
                                        @enderror
                                </div>
                            </div>
                            @can('access', ['users'])
                                <div class="flex flex-col lg:flex-row">
                                    <div class="w-full lg:w-2/12 text-sm py-4 text-[#465F56] font-semibold">نقش</div>
                                    <div class="w-full lg:w-10/12 text-sm py-4">
                                        <select
                                            class="w-full p-4 rounded-xl focus:border-none focus:outline-none focus:bg-white focus:shadow-[0_0_0_4px_rgba(76,107,98,0.08)] bg-[#FBF6EF] border border-[#E9E2D9] text-[#465F56] transition cursor-pointer"
                                            name="role">
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}"
                                                    @if ($role->id == $user->roles[0]->id) {{ 'selected' }} @endif>
                                                    {{ $role->fa_title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endcan
                        </div>
                    </div>
                </div>
                <div class="w-full h-10 flex justify-end pl-6 gap-2">
                    <button type="button" onclick="history.back()" class="px-4 py-2 bg-[#F5EFE6] text-[#465F56] border border-[#E9E2D9] rounded-[11px] cursor-pointer font-semibold text-sm transition hover:bg-[#EDE4DA]">لغو</button>
                    <button class="px-4 py-2 bg-[#4C6B62] hover:bg-[#3B554D] rounded-[11px] text-white cursor-pointer font-bold text-sm shadow-[0_5px_12px_rgba(76,107,98,0.18)] transition hover:-translate-y-0.5" type="submit">ذخیره
                        تغییرات</button>
                </div>
            </form>
        </div>
    </div>
@endsection