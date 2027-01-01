@extends('admin.app.dashboard')

@section('title', 'طبابوک | ایجاد پلن اجاره')

@section('content')
    <style>
        .subscription-create {
            --sc-primary: #4C6B62;
            --sc-primary-dark: #3B554D;
            --sc-border: #E9E2D9;
            --sc-muted: #87978F;
            color: #344B43;
        }

        .subscription-create .sc-card {
            background: #fff;
            border: 1px solid var(--sc-border);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 5px 22px rgba(76, 107, 98, .06);
        }

        .subscription-create .sc-label {
            display: block;
            margin-bottom: 9px;
            color: #465F56;
            font-size: 12px;
            font-weight: 700;
        }

        .subscription-create .sc-input {
            display: block;
            width: 100%;
            min-height: 47px;
            padding: 11px 14px;
            border: 1px solid #E8E3DA;
            border-radius: 11px;
            outline: none;
            background: #FBF6EF;
            color: #344B43;
            font-size: 13px;
            transition: .2s ease;
        }

        .subscription-create .sc-input::placeholder {
            color: #A6AEA9;
        }

        .subscription-create .sc-input:focus {
            border-color: #95ADA2;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(76, 107, 98, .09);
        }

        .subscription-create .sc-hint {
            margin-top: 8px;
            color: var(--sc-muted);
            font-size: 11px;
            line-height: 1.9;
        }

        .subscription-create .sc-btn {
            display: inline-flex;
            min-height: 43px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 19px;
            border-radius: 11px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s ease;
            cursor: pointer;
        }

        .subscription-create .sc-btn-primary {
            background: var(--sc-primary);
            color: #fff;
            box-shadow: 0 5px 12px rgba(76, 107, 98, .15);
        }

        .subscription-create .sc-btn-primary:hover {
            background: var(--sc-primary-dark);
            transform: translateY(-1px);
        }

        .subscription-create .sc-btn-secondary {
            border: 1px solid #E7EAE7;
            background: #F7F9F7;
            color: #65766E;
        }

        .subscription-create .sc-btn-secondary:hover {
            background: #EDF3EF;
        }

        .subscription-create .sc-error {
            margin-top: 7px;
            color: #C65D6D;
            font-size: 11px;
        }

        .subscription-create .sc-preview {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 17px;
            border: 1px dashed #D9E3DC;
            border-radius: 13px;
            background: #FAFCFA;
        }

        .subscription-create .sc-preview-icon {
            display: flex;
            width: 43px;
            height: 43px;
            flex: none;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: #EDF3EF;
            color: var(--sc-primary);
            font-size: 20px;
        }

        @media (max-width: 640px) {
            .subscription-create .sc-card {
                padding: 17px;
                border-radius: 15px;
            }

            .subscription-create .sc-actions {
                flex-direction: column-reverse;
            }

            .subscription-create .sc-actions .sc-btn {
                width: 100%;
            }
        }
    </style>

    <div class="subscription-create space-y-5" dir="rtl">

        {{-- عنوان صفحه --}}
        <div>
            <div class="mb-2 text-xs text-[#87978F]">
                مدیریت / اجاره کتاب / ایجاد پلن
            </div>

            <h1 class="text-xl font-bold text-[#344B43]">
                ایجاد پلن اجاره
            </h1>

            <p class="mt-2 text-xs leading-7 text-[#87978F]">
                اطلاعات پلن جدید اجاره کتاب را وارد کنید.
            </p>
        </div>

        {{-- فرم ایجاد پلن --}}
        <section class="sc-card">
            <div class="mb-6 flex items-center gap-3 border-b border-[#F0EAE2] pb-5">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EDF3EF] text-xl text-[#4C6B62]">
                    ◷
                </div>

                <div>
                    <h2 class="text-sm font-bold text-[#344B43]">
                        اطلاعات پلن
                    </h2>
                    <p class="mt-1 text-[11px] text-[#87978F]">
                        عنوان و هزینه اشتراک را مشخص کنید.
                    </p>
                </div>
            </div>

            <form method="POST" action="{{ route('debt.store') }}" id="subscriptionCreateForm">
                @csrf

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    {{-- عنوان پلن --}}
                    <div>
                        <label for="title" class="sc-label">
                            عنوان پلن <span class="text-[#D96F7D]">*</span>
                        </label>

                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title') }}"
                            class="sc-input"
                            placeholder="مثلاً ۶ ماهه"
                            autocomplete="off"
                        >

                        @error('title')
                            <p class="sc-error">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- هزینه پلن --}}
                    <div>
                        <label for="cost" class="sc-label">
                            هزینه پلن <span class="text-[#D96F7D]">*</span>
                        </label>

                        <div class="relative">
                            <input
                                type="number"
                                id="cost"
                                name="cost"
                                value="{{ old('cost') }}"
                                min="0"
                                step="1000"
                                class="sc-input pl-16"
                                placeholder="مثلاً ۲۰۰۰۰۰۰"
                            >

                            <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[11px] text-[#87978F]">
                                تومان
                            </span>
                        </div>

                        <p class="sc-hint">
                            مبلغ اشتراک را به تومان وارد کنید.
                        </p>

                        @error('cost')
                            <p class="sc-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- پیش‌نمایش ظاهری --}}
                <div class="mt-7">
                    <p class="sc-label mb-3">پیش‌نمایش پلن</p>

                    <div class="sc-preview">
                        <div class="sc-preview-icon">◷</div>

                        <div class="min-w-0 flex-1">
                            <p id="previewTitle" class="text-sm font-bold text-[#344B43]">
                                عنوان پلن
                            </p>
                            <p class="mt-1 text-[11px] text-[#87978F]">
                                مدت و هزینه اشتراک اجاره کتاب
                            </p>
                        </div>

                        <div class="text-left">
                            <p id="previewCost" class="text-sm font-extrabold text-[#4C6B62]">
                                ۰
                            </p>
                            <p class="mt-1 text-[10px] text-[#87978F]">تومان</p>
                        </div>
                    </div>
                </div>

                {{-- دکمه‌ها --}}
                <div class="sc-actions mt-8 flex flex-wrap items-center justify-end gap-3 border-t border-[#F0EAE2] pt-5">
                    <a href="#" class="sc-btn sc-btn-secondary">
                        انصراف
                    </a>

                    <button type="submit" class="sc-btn sc-btn-primary">
                        <span class="text-base leading-none">＋</span>
                        ثبت پلن
                    </button>
                </div>
            </form>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const titleInput = document.getElementById('title');
            const costInput = document.getElementById('cost');
            const previewTitle = document.getElementById('previewTitle');
            const previewCost = document.getElementById('previewCost');

            function updatePreview() {
                previewTitle.textContent = titleInput.value.trim() || 'عنوان پلن';

                const cost = Number(costInput.value);
                previewCost.textContent = costInput.value && Number.isFinite(cost)
                    ? cost.toLocaleString('fa-IR')
                    : '۰';
            }

            titleInput.addEventListener('input', updatePreview);
            costInput.addEventListener('input', updatePreview);
            updatePreview();
        });
    </script>
@endsection
