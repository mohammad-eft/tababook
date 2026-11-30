@extends('admin.app.dashboard')
@section('title', 'طبابوک | ایجاد نقش')
@section('content')
<style>
    /* ===== پالت رنگی طبابوک ===== */
    :root {
        --tababook-primary: #4C6B62;
        --tababook-primary-dark: #3B554D;
        --tababook-primary-light: #95ADA2;
        --tababook-bg-content: #FBF6EF;
        --tababook-bg-form: #FFFFFF;
        --tababook-bg-soft: #F5EFE6;
        --tababook-border: #E9E2D9;
        --tababook-border-soft: #F0EAE2;
        --tababook-text: #87978F;
        --tababook-text-dark: #465F56;
        --tababook-text-strong: #344B43;
        --tababook-danger: #D96F7D;
        --tababook-danger-soft: #FBEAEC;
        --tababook-accent: #EA9CA1;
        --tababook-accent-soft: #F5E8E6;
        --tababook-sage-soft: #EDF3EF;
        --tababook-sage-border: #D5E2D9;

        --shadow-sm: 0 5px 22px rgba(76, 107, 98, 0.07);
        --shadow-md: 0 8px 30px rgba(76, 107, 98, 0.10);
        --shadow-lg: 0 12px 40px rgba(76, 107, 98, 0.14);
    }

    /* ===== کارت اصلی ===== */
    .vafadar-form-card {
        background: var(--tababook-bg-form);
        border: 1px solid var(--tababook-border);
        border-radius: 24px;
        box-shadow: var(--shadow-sm);
        transition: all 0.3s ease;
        overflow: hidden;
        margin: 0 auto;
    }
    .vafadar-form-card:hover {
        box-shadow: var(--shadow-md);
    }

    /* ===== هدر فرم ===== */
    .vafadar-form-header {
        background: linear-gradient(135deg, #FBF6EF, #F5E8E6);
        border-bottom: 2px solid var(--tababook-border);
        padding: 20px 28px;
    }

    .vafadar-form-header h1 {
        color: var(--tababook-text-strong);
        font-size: 18px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .vafadar-form-header .header-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--tababook-primary), var(--tababook-primary-dark));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        box-shadow: 0 4px 12px rgba(76, 107, 98, 0.25);
    }

    .vafadar-form-header .sub-text {
        color: var(--tababook-text);
        font-size: 14px;
        margin-top: 4px;
        margin-right: 52px;
    }

    /* ===== فیلدها ===== */
    .vafadar-label {
        color: var(--tababook-text-dark);
        font-size: 12px;
        font-weight: 600;
        display: block;
        margin-bottom: 5px;
        padding-right: 4px;
    }

    .vafadar-input {
        width: 100%;
        padding: 11px 16px;
        background: var(--tababook-bg-soft);
        border: 1.5px solid var(--tababook-border);
        border-radius: 12px;
        color: var(--tababook-text-strong);
        font-size: 14px;
        transition: all 0.3s ease;
        outline: none;
    }
    .vafadar-input::placeholder {
        color: var(--tababook-text);
    }
    .vafadar-input:hover {
        border-color: var(--tababook-primary-light);
    }
    .vafadar-input:focus {
        border-color: var(--tababook-primary);
        box-shadow: 0 0 0 4px rgba(76, 107, 98, 0.08);
        background: var(--tababook-bg-form);
    }

    /* ===== بخش دسترسی‌ها ===== */
    .vafadar-permisions-box {
        background: var(--tababook-bg-soft);
        border: 1.5px solid var(--tababook-border);
        border-radius: 12px;
        padding: 8px 4px;
        max-height: 160px;
        overflow-y: auto;
        transition: all 0.3s ease;
    }
    .vafadar-permisions-box:hover {
        border-color: var(--tababook-primary-light);
    }

    .vafadar-permisions-box::-webkit-scrollbar {
        width: 4px;
    }
    .vafadar-permisions-box::-webkit-scrollbar-track {
        background: transparent;
    }
    .vafadar-permisions-box::-webkit-scrollbar-thumb {
        background: var(--tababook-primary-light);
        border-radius: 10px;
    }

    .vafadar-permision-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 12px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        margin: 1px 0;
    }
    .vafadar-permision-item:hover {
        background: var(--tababook-sage-soft);
        transform: translateX(4px);
    }

    .vafadar-permision-item span {
        color: var(--tababook-text-strong);
        font-size: 13px;
        cursor: pointer;
        user-select: none;
        transition: all 0.2s ease;
    }
    .vafadar-permision-item:hover span {
        color: var(--tababook-primary);
    }

    .vafadar-checkbox {
        width: 17px;
        height: 17px;
        accent-color: var(--tababook-primary);
        cursor: pointer;
        border-radius: 5px;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }
    .vafadar-checkbox:hover {
        transform: scale(1.1);
    }

    /* ===== دکمه ثبت ===== */
    .vafadar-btn {
        width: 100%;
        padding: 13px 24px;
        background: linear-gradient(135deg, var(--tababook-primary), var(--tababook-primary-dark));
        border: none;
        border-radius: 12px;
        color: #fff;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 5px 12px rgba(76, 107, 98, 0.18);
    }
    .vafadar-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(76, 107, 98, 0.25);
    }
    .vafadar-btn:active {
        transform: translateY(0) scale(0.97);
    }

    .vafadar-btn svg {
        width: 18px;
        height: 18px;
        fill: #fff;
        transition: transform 0.3s ease;
    }
    .vafadar-btn:hover svg {
        transform: translateX(4px);
    }

    /* ===== بخش‌های فرم ===== */
    .vafadar-form-section {
        padding: 20px 28px;
    }
    .vafadar-form-section:last-of-type {
        border-bottom: none;
    }

    .vafadar-section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
    }
    .vafadar-section-title svg {
        width: 18px;
        height: 18px;
        fill: var(--tababook-primary);
    }
    .vafadar-section-title span {
        color: var(--tababook-text-dark);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .vafadar-section-title .line {
        flex: 1;
        height: 1.5px;
        background: var(--tababook-border);
    }

    /* ===== فوتر ===== */
    .vafadar-form-footer {
        padding: 16px 28px;
        background: var(--tababook-bg-soft);
        border-top: 1px solid var(--tababook-border);
        text-align: center;
    }
    .vafadar-form-footer span {
        color: var(--tababook-text);
        font-size: 11px;
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 640px) {
        .vafadar-form-header {
            padding: 16px 20px;
        }
        .vafadar-form-header h1 {
            font-size: 16px;
        }
        .vafadar-form-section {
            padding: 16px 20px;
        }
        .vafadar-form-footer {
            padding: 12px 20px;
        }
        .vafadar-input {
            padding: 10px 14px;
            font-size: 13px;
        }
        .vafadar-permision-item {
            padding: 6px 10px;
        }
        .vafadar-permision-item span {
            font-size: 12px;
        }
        .vafadar-btn {
            padding: 12px 20px;
            font-size: 14px;
        }
    }

    /* ===== انیمیشن ===== */
    @keyframes fadeSlideUp {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-in {
        animation: fadeSlideUp 0.4s ease forwards;
        opacity: 0;
    }
    .animate-in:nth-child(1) { animation-delay: 0.05s; }
    .animate-in:nth-child(2) { animation-delay: 0.1s; }
    .animate-in:nth-child(3) { animation-delay: 0.15s; }
    .animate-in:nth-child(4) { animation-delay: 0.2s; }
    .animate-in:nth-child(5) { animation-delay: 0.25s; }
</style>

<div class="w-full flex justify-center py-6 px-4">
    <div class="w-full vafadar-form-card">

        <!-- ===== هدر ===== -->
        <div class="vafadar-form-header">
            <h1>
                <span class="header-icon">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </span>
                ایجاد نقش جدید
            </h1>
            <p class="sub-text">نقش کاربری را با دسترسی‌های مشخص تعریف کنید</p>
        </div>

        <!-- ===== فرم ===== -->
        <form action="{{route('role.store')}}" method="post">
            @csrf

            <!-- ===== بخش اطلاعات نقش ===== -->
            <div class="vafadar-form-section animate-in">
                <div class="vafadar-section-title">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                    </svg>
                    <span>اطلاعات نقش</span>
                    <div class="line"></div>
                </div>

                <div class="space-y-4 grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <div>
                        <label class="vafadar-label"> عنوان فارسی</label>
                        <input type="text" name="fa_title" placeholder="مثلاً مدیر_سیستم" class="vafadar-input">
                    </div>
                    <div>
                        <label class="vafadar-label"> عنوان انگلیسی</label>
                        <input type="text" name="en_title" placeholder="مثلاً admin" class="vafadar-input">
                    </div>
                </div>
            </div>

            <!-- ===== بخش دسترسی‌ها ===== -->
            <div class="vafadar-form-section animate-in">
                <div class="vafadar-section-title">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                    </svg>
                    <span>دسترسی‌های نقش</span>
                    <div class="line"></div>
                </div>

                <div class="vafadar-permisions-box">
                    @foreach($permisions as $permision)
                    <label class="vafadar-permision-item">
                        <span>{{$permision->fa_title}}</span>
                        <input type="checkbox" name="permisions[]" value="{{$permision->id}}" class="vafadar-checkbox">
                    </label>
                    @endforeach
                </div>
                <p class="text-xs text-[#87978F] mt-2 pr-1">* برای انتخاب چند دسترسی، گزینه‌های مورد نظر را علامت بزنید</p>
            </div>

            <!-- ===== دکمه ثبت ===== -->
            <div class="vafadar-form-section animate-in">
                <button type="submit" class="vafadar-btn">
                    <span>ایجاد نقش</span>
                    <svg viewBox="0 0 24 24">
                        <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                    </svg>
                </button>
            </div>

        </form>

        <!-- ===== فوتر ===== -->
        <div class="vafadar-form-footer">
            <span>© ۱۴۰۳ · تمام حقوق محفوظ است</span>
        </div>

    </div>
</div>

@endsection