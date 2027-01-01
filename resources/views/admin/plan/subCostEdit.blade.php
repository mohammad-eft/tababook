
```blade
@extends('admin.app.dashboard')

@section('title', 'طبابوک | ویرایش پلن اجاره')

@section('content')

<div class="subscription-page w-11/12 mx-auto py-6">

    {{-- عنوان صفحه --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-[#1B302A]">
                ویرایش پلن اجاره
            </h1>
            <p class="text-sm text-[#87978F] mt-2">
                اطلاعات پلن موردنظر را ویرایش کنید.
            </p>
        </div>

        <a href="{{ route('debt.index') }}"
           class="flex items-center gap-2 px-4 py-2.5 rounded-xl border border-[#E5EAE7] text-[#4C6B62] hover:bg-[#F5F8F6] transition">
            <span>→</span>
            بازگشت به لیست پلن‌ها
        </a>
    </div>

    {{-- فرم ویرایش --}}
    <div class="bg-white rounded-2xl border border-[#E9EEEB] shadow-sm p-6 md:p-8">

        <form action="{{ route('debt.update', $subscriptionCost->id) }}"
              method="POST">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- عنوان پلن --}}
                <div>
                    <label for="title"
                           class="block text-sm font-bold text-[#354B42] mb-2">
                        عنوان پلن
                    </label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title', $subscriptionCost->title) }}"
                        placeholder="مثلاً اشتراک شش ماهه"
                        class="w-full rounded-xl border border-[#DCE5DF] bg-[#FAFCFB] px-4 py-3 text-sm text-[#263B32] outline-none transition focus:border-[#4C6B62] focus:ring-2 focus:ring-[#4C6B62]/10"
                        required
                    >

                    @error('title')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- هزینه پلن --}}
                <div>
                    <label for="cost"
                           class="block text-sm font-bold text-[#354B42] mb-2">
                        هزینه اشتراک (تومان)
                    </label>

                    <input
                        type="number"
                        name="cost"
                        id="cost"
                        value="{{ old('cost', $subscriptionCost->cost) }}"
                        placeholder="مثلاً ۲۰۰۰۰۰۰"
                        min="0"
                        class="w-full rounded-xl border border-[#DCE5DF] bg-[#FAFCFB] px-4 py-3 text-sm text-[#263B32] outline-none transition focus:border-[#4C6B62] focus:ring-2 focus:ring-[#4C6B62]/10"
                        required
                    >

                    @error('cost')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- پیش‌نمایش اطلاعات --}}
            <div class="mt-8 rounded-xl bg-[#F6F9F7] border border-[#E6EDE8] p-5">
                <p class="text-sm font-bold text-[#4C6B62] mb-4">
                    پیش‌نمایش پلن
                </p>

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-[#E8F0EB] flex items-center justify-center text-[#4C6B62] text-xl">
                            ◷
                        </div>

                        <div>
                            <p id="previewTitle" class="font-bold text-[#263B32]">
                                {{ $subscriptionCost->title }}
                            </p>
                            <p class="text-xs text-[#87978F] mt-1">
                                پلن اجاره کتاب
                            </p>
                        </div>
                    </div>

                    <div class="text-left">
                        <span id="previewCost" class="text-lg font-bold text-[#4C6B62]">
                            {{ number_format($subscriptionCost->cost) }}
                        </span>
                        <span class="text-xs text-[#87978F]">تومان</span>
                    </div>
                </div>
            </div>

            {{-- دکمه‌ها --}}
            <div class="flex items-center justify-end gap-3 mt-8 pt-6 border-t border-[#EEF1EF]">

                <a href="{{ route('debt.index') }}"
                   class="px-5 py-3 rounded-xl text-sm font-bold text-[#718078] bg-[#F1F4F2] hover:bg-[#E8EDEA] transition">
                    انصراف
                </a>

                <button type="submit"
                        class="px-6 py-3 rounded-xl text-sm font-bold text-white bg-[#4C6B62] hover:bg-[#3B554D] transition shadow-sm">
                    ذخیره تغییرات
                </button>

            </div>

        </form>
    </div>
</div>

<script>
    const titleInput = document.getElementById('title');
    const costInput = document.getElementById('cost');

    const previewTitle = document.getElementById('previewTitle');
    const previewCost = document.getElementById('previewCost');

    titleInput.addEventListener('input', function () {
        previewTitle.textContent = this.value || 'عنوان پلن';
    });

    costInput.addEventListener('input', function () {
        const value = Number(this.value);

        previewCost.textContent = this.value
            ? value.toLocaleString('en-US')
            : '۰';
    });
</script>

@endsection
