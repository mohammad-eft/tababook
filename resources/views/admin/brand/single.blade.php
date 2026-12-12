@extends('admin.app.dashboard')
@section('title', 'طبابوک | سینگل برند')
@section('content')
<style>
    /* ===== پالت رنگی طبابوک ===== */
    :root {
        --tababook-primary: #4C6B62;
        --tababook-primary-dark: #3B554D;
        --tababook-primary-light: #95ADA2;
        --tababook-content-bg: #FBF6EF;
        --tababook-form-bg: #FFFFFF;
        --tababook-soft: #F5EFE6;
        --tababook-border: #E9E2D9;
        --tababook-border-soft: #F0EAE2;
        --tababook-text-dark: #344B43;
        --tababook-text-muted: #87978F;
        --tababook-accent: #EA9CA1;
        --tababook-accent-soft: #F5E8E6;
        --tababook-danger: #D96F7D;
        --tababook-danger-soft: #FBEAEC;
    }

    /* ===== استایل‌های جدید با پالت طبابوک ===== */
    .brand-container {
        background: var(--tababook-form-bg);
        border: 1px solid var(--tababook-border);
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 5px 22px rgba(76, 107, 98, 0.07);
        transition: all 0.3s ease;
    }
    .brand-container:hover {
        box-shadow: 0 8px 30px rgba(76, 107, 98, 0.10);
    }

    .brand-item {
        background: var(--tababook-content-bg);
        border: 1px solid var(--tababook-border);
        border-radius: 14px;
        padding: 16px 20px;
        transition: all 0.3s ease;
        min-width: 120px;
    }
    .brand-item:hover {
        border-color: var(--tababook-primary-light);
        box-shadow: 0 4px 12px rgba(76, 107, 98, 0.06);
    }

    .brand-item .label {
        color: var(--tababook-text-muted);
        font-size: 11px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: block;
        margin-bottom: 4px;
    }

    .brand-item .value {
        color: var(--tababook-text-dark);
        font-size: 15px;
        font-weight: bold;
    }

    .brand-item .status-active {
        color: var(--tababook-primary);
        font-weight: bold;
    }

    .brand-item .status-inactive {
        color: var(--tababook-text-muted);
        font-weight: bold;
    }

    .brand-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: bold;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }
    .brand-action-btn:hover {
        transform: translateY(-2px);
    }
    .brand-action-btn:active {
        transform: translateY(0) scale(0.97);
    }

    .brand-action-btn.view {
        background: var(--tababook-soft);
        color: var(--tababook-primary);
        border: 1px solid var(--tababook-border);
    }
    .brand-action-btn.view:hover {
        background: var(--tababook-primary);
        color: #fff;
        border-color: var(--tababook-primary);
        box-shadow: 0 4px 16px rgba(76, 107, 98, 0.2);
    }

    .brand-action-btn.edit {
        background: var(--tababook-primary);
        color: #fff;
        box-shadow: 0 5px 12px rgba(76, 107, 98, 0.18);
    }
    .brand-action-btn.edit:hover {
        background: var(--tababook-primary-dark);
        box-shadow: 0 8px 24px rgba(76, 107, 98, 0.25);
    }

    .brand-action-btn.delete {
        background: var(--tababook-danger-soft);
        color: var(--tababook-danger);
        border: 1px solid #F2DCDD;
    }
    .brand-action-btn.delete:hover {
        background: var(--tababook-danger);
        color: #fff;
        border-color: var(--tababook-danger);
        box-shadow: 0 8px 24px rgba(217, 111, 125, 0.25);
    }

    /* ===== ریسپانسیو ===== */
    @media (max-width: 768px) {
        .brand-container {
            padding: 16px;
        }
        .brand-item {
            padding: 12px 16px;
            min-width: 100px;
        }
        .brand-item .value {
            font-size: 13px;
        }
        .brand-action-btn {
            padding: 8px 16px;
            font-size: 12px;
        }
    }

    @media (max-width: 480px) {
        .brand-container {
            padding: 12px;
        }
        .brand-item {
            padding: 10px 12px;
            min-width: 80px;
        }
        .brand-item .value {
            font-size: 12px;
        }
        .brand-action-btn {
            padding: 6px 12px;
            font-size: 11px;
        }
    }

    /* ===== استایل جدید برای نمایش اطلاعات ===== */
    .brand-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .brand-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 20px;
        border-top: 2px solid var(--tababook-border-soft);
    }
</style>

<div class="flex flex-col gap-4 py-6 px-4">
    <div class="brand-container">
        <div class="brand-grid">
            <div class="brand-item">
                <span class="label"> عنوان</span>
                <span class="value">{{$brand->title}}</span>
            </div>
            <div class="brand-item">
                <span class="label"> لوگو</span>
                <span class="value"><img src="{{asset('storage/'.$brand->logo_path)}}" alt=""></span>
            </div>
            <div class="brand-item">
                <span class="label"> توضیحات</span>
                <span class="value">{{$brand->description}}</span>
            </div>
{{--            <div class="brand-item">--}}
{{--                <span class="label"> نمایش در خانه</span>--}}
{{--                <span class="value">--}}
{{--                    @if($brand->show_in_home !=0)--}}
{{--                        <span class="status-active"> فعال</span>--}}
{{--                    @else--}}
{{--                        <span class="status-inactive"> غیرفعال</span>--}}
{{--                    @endif--}}
{{--                </span>--}}
{{--            </div>--}}
            <div class="brand-item">
                <span class="label"> وضعیت</span>
                <span class="value">
                    @if($brand->is_active !=0)
                        <span class="status-active"> فعال</span>
                    @else
                        <span class="status-inactive"> غیرفعال</span>
                    @endif
                </span>
            </div>

        </div>

        <div class="brand-actions">
            <a href="{{route('brand.edit',['brand'=>$brand->id])}}" class="brand-action-btn edit">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
                ویرایش
            </a>
            <a href="{{route('brand.delete',['brand'=>$brand->id])}}" class="brand-action-btn delete" onclick="return confirm('آیا از حذف برند «{{$brand->title}}» مطمئن هستید؟')">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 6h18"/>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                </svg>
                حذف
            </a>
        </div>
    </div>
</div>

@endsection