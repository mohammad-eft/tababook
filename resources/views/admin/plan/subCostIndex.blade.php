@extends('admin.app.dashboard')

@section('title', 'طبابوک | مدیریت پلن‌های اجاره')

@section('content')
    <style>
        .subscription-page {
            --sp-primary: #4C6B62;
            --sp-primary-dark: #3B554D;
            --sp-border: #E9E2D9;
            --sp-muted: #87978F;
            color: #344B43;
        }

        .subscription-page .sp-card {
            background: #fff;
            border: 1px solid var(--sp-border);
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 5px 22px rgba(76, 107, 98, .07);
        }

        .subscription-page .sp-muted {
            color: var(--sp-muted);
        }

        .subscription-page .sp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 42px;
            padding: 10px 16px;
            border-radius: 11px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s ease;
            cursor: pointer;
        }

        .subscription-page .sp-btn-primary {
            background: var(--sp-primary);
            color: #fff;
            box-shadow: 0 5px 12px rgba(76, 107, 98, .16);
        }

        .subscription-page .sp-btn-primary:hover {
            background: var(--sp-primary-dark);
            transform: translateY(-1px);
        }

        .subscription-page .sp-btn-light {
            background: #EDF3EF;
            color: var(--sp-primary);
        }

        .subscription-page .sp-btn-light:hover {
            background: #DCE8DF;
        }

        .subscription-page .sp-input {
            width: 100%;
            min-height: 44px;
            padding: 10px 13px;
            border: 1px solid #E8E3DA;
            border-radius: 11px;
            outline: none;
            background: #FBF6EF;
            color: #465F56;
            font-size: 13px;
            transition: .2s ease;
        }

        .subscription-page .sp-input:focus {
            border-color: #95ADA2;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(76, 107, 98, .10);
        }

        .subscription-page .sp-label {
            display: block;
            margin-bottom: 8px;
            color: #465F56;
            font-size: 12px;
            font-weight: 700;
        }

        .subscription-page .sp-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .subscription-page .sp-table {
            width: 100%;
            min-width: 620px;
            border-collapse: separate;
            border-spacing: 0;
            text-align: right;
        }

        .subscription-page .sp-table th {
            padding: 15px 16px;
            background: #F8F9FB;
            color: #718078;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .subscription-page .sp-table th:first-child {
            border-radius: 0 10px 10px 0;
        }

        .subscription-page .sp-table th:last-child {
            border-radius: 10px 0 0 10px;
        }

        .subscription-page .sp-table td {
            padding: 17px 16px;
            border-bottom: 1px solid #F0EAE2;
            color: #465F56;
            font-size: 12px;
            vertical-align: middle;
        }

        .subscription-page .sp-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .subscription-page .sp-plan-icon {
            display: inline-flex;
            width: 38px;
            height: 38px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #EDF3EF;
            color: var(--sp-primary);
            font-size: 17px;
            flex: none;
        }

        .subscription-page .sp-price {
            color: var(--sp-primary);
            font-weight: 800;
            white-space: nowrap;
        }

        .subscription-page .sp-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 9px;
            transition: .2s;
            cursor: pointer;
        }

        .subscription-page .sp-edit {
            background: #EDF3EF;
            color: #4C6B62;
        }

        .subscription-page .sp-edit:hover {
            background: #DCE8DF;
        }

        .subscription-page .sp-delete {
            background: #FBEAEC;
            color: #C65D6D;
        }

        .subscription-page .sp-delete:hover {
            background: #F6DADD;
        }

        .subscription-page .sp-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(20, 29, 25, .45);
            backdrop-filter: blur(3px);
        }

        .subscription-page .sp-modal-backdrop.is-open {
            display: flex;
        }

        .subscription-page .sp-modal {
            width: 100%;
            max-width: 460px;
            padding: 24px;
            border: 1px solid var(--sp-border);
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .15);
            animation: spModalIn .2s ease-out;
        }

        @keyframes spModalIn {
            from { opacity: 0; transform: translateY(8px) scale(.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .subscription-page .sp-modal-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 17px;
            margin-bottom: 20px;
            border-bottom: 1px solid #F0EAE2;
        }

        .subscription-page .sp-close {
            display: inline-flex;
            width: 32px;
            height: 32px;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #F8F9FB;
            color: #718078;
            cursor: pointer;
            font-size: 19px;
        }

        .subscription-page .sp-empty {
            padding: 42px 15px;
            text-align: center;
            color: var(--sp-muted);
            font-size: 12px;
        }

        @media (max-width: 640px) {
            .subscription-page .sp-card { padding: 16px; border-radius: 15px; }
            .subscription-page .sp-page-head { align-items: stretch; flex-direction: column; }
            .subscription-page .sp-page-head .sp-btn { width: 100%; }
            .subscription-page .sp-modal { padding: 18px; }
        }
    </style>

    <div class="subscription-page space-y-5" dir="rtl">
        {{-- عنوان صفحه --}}
        <div class="sp-page-head flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="mb-2 text-xs text-[#87978F]">مدیریت / اجاره کتاب</div>
                <h1 class="text-xl font-bold text-[#344B43]">مدیریت پلن‌های اجاره</h1>
                <p class="mt-2 text-xs leading-7 text-[#87978F]">
                    پلن‌های اشتراک اجاره کتاب و هزینه هر پلن را مدیریت کنید.
                </p>
            </div>

            <a href="{{ route('debt.create') }}" type="button" id="openCreatePlan" class="sp-btn sp-btn-primary">
                <span class="text-lg leading-none">＋</span>
                افزودن پلن جدید
            </a>
        </div>

        {{-- خلاصه اطلاعات --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="sp-card flex items-center gap-4">
                <div class="sp-plan-icon">▤</div>
                <div>
                    <p class="text-xs sp-muted">تعداد پلن‌ها</p>
                    <p class="mt-1 text-xl font-bold" id="planCount">۲</p>
                </div>
            </div>

            <div class="sp-card flex items-center gap-4">
                <div class="sp-plan-icon">◷</div>
                <div>
                    <p class="text-xs sp-muted">وضعیت مدیریت پلن‌ها</p>
                    <p class="mt-1 text-sm font-bold text-[#4C6B62]">آماده تنظیم</p>
                </div>
            </div>
        </div>

        {{-- جدول پلن‌ها --}}
        <section class="sp-card">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="text-sm font-bold text-[#344B43]">لیست پلن‌های اجاره</h2>
                    <p class="mt-1 text-[11px] leading-6 sp-muted">عنوان و هزینه پلن‌های تعریف‌شده در این بخش نمایش داده می‌شود.</p>
                </div>
                <span class="rounded-lg bg-[#EDF3EF] px-3 py-2 text-[11px] font-bold text-[#4C6B62]">
                    پلن‌های اشتراک
                </span>
            </div>

            <div class="sp-table-wrap">
                <table class="sp-table">
                    <thead>
                        <tr>
                            <th style="width: 70px">ردیف</th>
                            <th>عنوان پلن</th>
                            <th>هزینه</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    
                    <tbody id="plansTableBody">

                        @forelse($subscription_cost as $subCost)
                            <tr data-plan-row>

                                <td class="text-[#87978F]">
                                    {{ $loop->iteration }}
                                </td>

                                <td>
                                    <div class="flex items-center gap-3">
                                        <span class="sp-plan-icon">◷</span>
                                        <span class="font-bold">
                                            {{ $subCost->title }}
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <span class="sp-price">
                                        {{ number_format($subCost->cost) }}
                                    </span>
                                    <span class="text-[10px] text-[#87978F]">
                                        تومان
                                    </span>
                                </td>

                                <td>
                                    <div class="flex items-center gap-2">

                                        {{-- ویرایش --}}
                                        <a href="{{ route('debt.edit', [$subCost->id]) }}"
                                        class="sp-action sp-edit"
                                        aria-label="ویرایش پلن"
                                        title="ویرایش">
                                            ✎
                                        </a>

                                        {{-- حذف --}}
                                        <form action="{{ route('debt.delete', $subCost->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('آیا از حذف این پلن مطمئن هستید؟')">

                                            @csrf
                                           

                                            <button type="submit"
                                                    class="sp-action sp-delete"
                                                    aria-label="حذف پلن"
                                                    title="حذف">
                                                ×
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4">
                                    <div class="sp-empty">
                                        <div class="mb-3 text-3xl">▤</div>
                                        <p class="font-bold text-[#465F56]">
                                            هنوز پلنی ثبت نشده است.
                                        </p>
                                        <p class="mt-2">
                                            برای شروع، اولین پلن اجاره را اضافه کنید.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            <div id="emptyPlans" class="sp-empty hidden">
                <div class="mb-3 text-3xl">▤</div>
                <p class="font-bold text-[#465F56]">هنوز پلنی ثبت نشده است.</p>
                <p class="mt-2">برای شروع، اولین پلن اجاره را اضافه کنید.</p>
            </div>
        </section>

     
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('planModal');
            const form = document.getElementById('planForm');
            const titleInput = document.getElementById('planTitle');
            const costInput = document.getElementById('planCost');
            const tableBody = document.getElementById('plansTableBody');
            const planCount = document.getElementById('planCount');
            const emptyPlans = document.getElementById('emptyPlans');

            let editingRow = null;

            const toPersianNumber = (value) => Number(value).toLocaleString('fa-IR');
            const formatPrice = (value) => Number(value).toLocaleString('en-US');

            function updateRows() {
                const rows = Array.from(tableBody.querySelectorAll('[data-plan-row]'));
                planCount.textContent = toPersianNumber(rows.length);

                rows.forEach((row, index) => {
                    row.querySelector('td:first-child').textContent = toPersianNumber(index + 1);
                });

                emptyPlans.classList.toggle('hidden', rows.length !== 0);
                tableBody.classList.toggle('hidden', rows.length === 0);
            }

            function openModal(row = null) {
                editingRow = row;
                form.reset();

                if (row) {
                    document.getElementById('planModalTitle').textContent = 'ویرایش پلن';
                    document.getElementById('savePlanButton').textContent = 'ذخیره تغییرات';
                    titleInput.value = row.querySelector('td:nth-child(2) .font-bold').textContent.trim();
                    costInput.value = row.querySelector('[data-price]').dataset.price;
                } else {
                    document.getElementById('planModalTitle').textContent = 'افزودن پلن جدید';
                    document.getElementById('savePlanButton').textContent = 'ذخیره پلن';
                }

                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                setTimeout(() => titleInput.focus(), 50);
            }

            function closeModal() {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                editingRow = null;
                form.reset();
            }

            document.getElementById('openCreatePlan').addEventListener('click', () => openModal());
            document.getElementById('closePlanModal').addEventListener('click', closeModal);
            document.getElementById('cancelPlanModal').addEventListener('click', closeModal);

            modal.addEventListener('click', function (event) {
                if (event.target === modal) closeModal();
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
            });

            form.addEventListener('submit', function (event) {
                event.preventDefault();

                const title = titleInput.value.trim();
                const cost = Number(costInput.value);

                if (!title || !Number.isFinite(cost) || cost < 0) return;

                if (editingRow) {
                    editingRow.querySelector('td:nth-child(2) .font-bold').textContent = title;
                    const price = editingRow.querySelector('[data-price]');
                    price.dataset.price = String(cost);
                    price.textContent = formatPrice(cost);
                } else {
                    const row = document.createElement('tr');
                    row.setAttribute('data-plan-row', '');
                    row.innerHTML = `
                        <td class="text-[#87978F]"></td>
                        <td>
                            <div class="flex items-center gap-3">
                                <span class="sp-plan-icon">◷</span>
                                <span class="font-bold"></span>
                            </div>
                        </td>
                        <td><span class="sp-price" data-price=""></span> <span class="text-[10px] text-[#87978F]">تومان</span></td>
                        <td>
                            <div class="flex items-center gap-2">
                                <button type="button" class="sp-action sp-edit" data-edit-plan aria-label="ویرایش پلن" title="ویرایش">✎</button>
                                <button type="button" class="sp-action sp-delete" data-delete-plan aria-label="حذف پلن" title="حذف">×</button>
                            </div>
                        </td>
                    `;

                    row.querySelector('td:nth-child(2) .font-bold').textContent = title;
                    row.querySelector('[data-price]').dataset.price = String(cost);
                    row.querySelector('[data-price]').textContent = formatPrice(cost);
                    tableBody.appendChild(row);
                }

                updateRows();
                closeModal();
            });

            tableBody.addEventListener('click', function (event) {
                const editButton = event.target.closest('[data-edit-plan]');
                const deleteButton = event.target.closest('[data-delete-plan]');
                const row = event.target.closest('[data-plan-row]');

                if (!row) return;

                if (editButton) {
                    openModal(row);
                }

                if (deleteButton) {
                    if (confirm('از حذف این پلن مطمئن هستید؟')) {
                        row.remove();
                        updateRows();
                    }
                }
            });

            updateRows();
        });
    </script>
@endsection
