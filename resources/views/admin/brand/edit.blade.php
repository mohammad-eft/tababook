@extends('admin.app.dashboard')
@section('title', 'طبابوک | ویرایش برند')
@section('content')
<style>
    /* ===== پالت رنگی طبابوک ===== */
    :root {
        --tababook-primary: #4C6B62;
        --tababook-primary-dark: #3B554D;
        --tababook-primary-light: #95ADA2;
        --tababook-bg-content: #FBF6EF;
        --tababook-bg-form: #FFFFFF;
        --tababook-bg-soft: #FBF6EF;
        --tababook-border: #E9E2D9;
        --tababook-border-soft: #F0EAE2;
        --tababook-text: #87978F;
        --tababook-text-strong: #465F56;
        --tababook-text-hover: #4C6B62;
        --tababook-accent: #EA9CA1;
        --tababook-accent-soft: #F5E8E6;
        --tababook-danger: #D96F7D;

        --shadow-sm: 0 5px 22px rgba(76, 107, 98, 0.07);
        --shadow-md: 0 8px 30px rgba(76, 107, 98, 0.10);
        --shadow-lg: 0 12px 40px rgba(76, 107, 98, 0.14);
    }

    /* ===== کانتینر اصلی ===== */
    .vafadar-brand-edit {
        background: var(--tababook-bg-content);
        min-height: 100vh;
        padding: 30px 20px;
    }

    /* ===== عنوان صفحه ===== */
    .vafadar-page-title {
        font-size: 24px;
        font-weight: 700;
        color: #344B43;
        text-align: center;
        margin-bottom: 30px;
        position: relative;
        padding-bottom: 12px;
    }
    .vafadar-page-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(135deg, var(--tababook-primary), var(--tababook-primary-dark));
        border-radius: 4px;
    }

    /* ===== تصویر ===== */
    .vafadar-image-box {
        width: 200px;
        height: 100px;
        border-radius: 12px;
        overflow: hidden;
        border: 2px solid var(--tababook-border);
        position: relative;
        transition: all 0.3s ease;
        padding: 10px;
        background: var(--tababook-bg-soft);
    }
    .vafadar-image-box:hover {
        border-color: var(--tababook-primary);
        box-shadow: var(--shadow-sm);
    }
    .vafadar-image-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* ===== کارت فرم ===== */
    .vafadar-brand-form {
        background: var(--tababook-bg-form);
        border: 1px solid var(--tababook-border);
        border-radius: 20px;
        box-shadow: var(--shadow-sm);
        padding: 30px 35px 35px;
        max-width: 900px;
        margin: 0 auto;
        transition: all 0.3s ease;
    }
    .vafadar-brand-form:hover {
        box-shadow: var(--shadow-md);
    }

    /* ===== گرید فیلدها ===== */
    .vafadar-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
    }

    /* ===== فیلدها ===== */
    .vafadar-label {
        color: var(--tababook-text-strong);
        font-size: 12px;
        font-weight: 600;
        display: block;
        margin-bottom: 5px;
        padding-right: 4px;
        transition: all 0.3s ease;
    }

    .vafadar-input {
        width: 100%;
        padding: 12px 16px;
        background: var(--tababook-bg-soft);
        border: 1.5px solid var(--tababook-border);
        border-radius: 12px;
        color: #344B43;
        font-size: 13px;
        transition: all 0.3s ease;
        outline: none;
    }
    .vafadar-input::placeholder {
        color: #A6ADA6;
        font-size: 12px;
    }
    .vafadar-input:hover {
        border-color: var(--tababook-primary-light);
    }
    .vafadar-input:focus {
        border-color: var(--tababook-primary);
        box-shadow: 0 0 0 4px rgba(76, 107, 98, 0.08);
        background: var(--tababook-bg-form);
    }

    /* ===== خطا ===== */
    .vafadar-error {
        color: var(--tababook-danger);
        font-size: 12px;
        margin-top: 4px;
        display: block;
        padding-right: 4px;
    }

    /* ===== توگل ===== */
    .vafadar-toggle-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .vafadar-toggle-wrapper .vafadar-label {
        margin-bottom: 0;
    }

    .vafadar-toggle-track {
        width: 52px;
        height: 30px;
        padding: 2px;
        border-radius: 50px;
        background: #EFE8DF;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
        border: 1.5px solid var(--tababook-border);
        cursor: pointer;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.04);
        flex-shrink: 0;
    }
    .vafadar-toggle-track.active {
        background: var(--tababook-primary);
        border-color: var(--tababook-primary);
    }

    .vafadar-toggle-dot {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #ffffff;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    .vafadar-toggle-track.active .vafadar-toggle-dot {
        transform: translateX(-22px);
    }

    /* ===== دکمه ثبت ===== */
    .vafadar-submit-btn {
        padding: 12px 32px;
        background: linear-gradient(135deg, var(--tababook-primary), var(--tababook-primary-dark));
        border: none;
        border-radius: 12px;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 16px rgba(76, 107, 98, 0.15);
    }
    .vafadar-submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(76, 107, 98, 0.25);
    }
    .vafadar-submit-btn:active {
        transform: translateY(0) scale(0.97);
    }

    /* ===== فوتر فرم ===== */
    .vafadar-form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 28px;
        padding-top: 20px;
        border-top: 1px solid var(--tababook-border-soft);
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 768px) {
        .vafadar-form-grid {
            /* grid-template-columns: 1fr; */
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .vafadar-brand-form {
            padding: 20px 18px 24px;
            margin: 0 10px;
        }
        .vafadar-page-title {
            font-size: 20px;
        }
        .vafadar-form-footer {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
        }
        .vafadar-submit-btn {
            width: 100%;
            justify-content: center;
        }
        .vafadar-toggle-group {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 12px !important;
        }
    }

    @media (max-width: 480px) {
        .vafadar-brand-form {
            padding: 14px 12px 18px;
        }
        .vafadar-input {
            padding: 10px 14px;
            font-size: 12px;
        }
        .vafadar-page-title {
            font-size: 17px;
        }
        .vafadar-toggle-track {
            width: 46px;
            height: 26px;
        }
        .vafadar-toggle-dot {
            width: 20px;
            height: 20px;
        }
        .vafadar-toggle-track.active .vafadar-toggle-dot {
            transform: translateX(-20px);
        }
        .vafadar-submit-btn {
            padding: 10px 20px;
            font-size: 13px;
        }
    }
</style>

<div class="vafadar-brand-edit">

    <!-- ===== عنوان ===== -->
    <h1 class="vafadar-page-title"> ویرایش برند</h1>

    <!-- ===== فرم ===== -->
    <form action="{{route('brand.update',['brand'=>$brand->id])}}" method="POST" id='form' class="vafadar-brand-form" enctype='multipart/form-data'>
        @csrf

        <!-- ===== گرید فیلدها ===== -->
        <div class="vafadar-form-grid">

            <!-- عنوان -->
            <div>
                <label class="vafadar-label" for="title"> عنوان</label>
                <input type="text" id="title" value="{{$brand->title}}" placeholder="عنوان برند را وارد کنید" name='title' class="vafadar-input">
                @error('title') <span class="vafadar-error">{{$message}}</span> @enderror
            </div>

            <!-- لوگو -->
            <div>
                <label class="vafadar-label" for="logo_path"> لوگو</label>
                <input type="file" id="logo_path" placeholder="=لوگو را وارد کنید" name='logo_path' class="vafadar-input">
            </div>

            <!-- توضیحات -->
            <div>
                <label class="vafadar-label" for="description"> توضیحات</label>
                <input type="text" id="description" value="{{$brand->description}}" placeholder="توضیحات برند را وارد کنید" name='description' class="vafadar-input">
            </div>


                <div class="vafadar-image-box col-span-2">
                    @if($brand->logo_path!=null)
                        <img src="{{asset('storage/'.$brand->logo_path)}}" alt="{{$brand->title}}">
                    @else
                        <img class="" src="{{asset('assets/img/defaultPicture.jpg')}}" alt="{{$brand->title}}">
                    @endif
                </div>
            <!-- ===== توگل‌ها ===== -->
            <div class="col-span-2">
                <div class="flex gap-8 justify-start items-center flex-wrap vafadar-toggle-group">

                    <!-- نمایش در خانه -->
                    <div class="vafadar-toggle-wrapper">
                        <span class="vafadar-label"> نمایش در خانه</span>
                        <div class="vafadar-toggle-track {{$brand->show_in_home == 1 ? 'active' : ''}}" onclick="toggleState(this)">
                            <div class="vafadar-toggle-dot"></div>
                        </div>
                        <input type="number" name='show_in_home' value="{{$brand->show_in_home}}" class="absolute invisible">
                    </div>

                    <!-- فعال -->
                    <div class="vafadar-toggle-wrapper">
                        <span class="vafadar-label"> فعال</span>
                        <div class="vafadar-toggle-track {{$brand->is_active == 1 ? 'active' : ''}}" onclick="toggleState(this)">
                            <div class="vafadar-toggle-dot"></div>
                        </div>
                        <input type="number" name='is_active' value="{{$brand->is_active}}" class="absolute invisible">
                    </div>

                </div>

            </div>

        </div>

        <!-- ===== فوتر ===== -->
        <div class="vafadar-form-footer">
            <button type="submit" class="vafadar-submit-btn">
                <span> ذخیره تغییرات</span>
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M5 13l4 4L19 7"/>
                </svg>
            </button>
            <span class="text-xs text-[#87978F]">* تمامی فیلدها ضروری هستند</span>
        </div>

    </form>

</div>

<script>
    function toggleState(el) {
        let input = el.parentElement.querySelector('input[type="number"]');

        if (el.classList.contains('active')) {
            el.classList.remove('active');
            if (input) input.value = 0;
        } else {
            el.classList.add('active');
            if (input) input.value = 1;
        }
    }
</script>

@endsection