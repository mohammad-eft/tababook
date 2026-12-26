
<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" type="text/css">
    <link rel="icon" href="{{ asset('img/faveicon.png') }}">
    <title>ثبت نام | طبابوک</title>
    <script src="{{ asset('js/jquery.js') }}"></script>
    <script src="{{ asset('js/tailwind.js') }}"></script>

    <style>
        :root {
            --primary: #4C6B62;
            --primary-dark: #3A554D;
            --primary-soft: #95ADA2;
            --cream: #FBF6EF;
            --pink: #EA9CA1;
            --lavender: #B4A0D4;
            --ink: #29251F;
            --muted: #7B8495;
            --border: #E8E2D9;
        }

        body {
            /*background-color: var(--cream);*/
            color: var(--ink);
        }

        input {
            transition: all 0.3s ease;
            color: var(--primary-dark) !important;
        }

        input::placeholder {
            color: #9CA3AF !important;
            opacity: 1;
        }

        input:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(76, 107, 98, 0.12) !important;
            outline: none !important;
        }

        input:focus::placeholder {
            color: var(--primary-soft) !important;
            opacity: 0.8;
        }

        input:focus + span svg,
        .group:focus-within span svg {
            color: var(--primary) !important;
        }

        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-background-clip: text;
            -webkit-text-fill-color: var(--primary-dark) !important;
            transition: background-color 5000s ease-in-out 0s;
            box-shadow: inset 0 0 20px 20px var(--cream) !important;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.8s ease-out;
        }

        .bg-purple-gradient {
            background: linear-gradient(135deg, #95ADA2 0%, #4C6B62 55%, #3A554D 100%);
        }

        .btn-purple {
            background: linear-gradient(to left, #4C6B62, #95ADA2);
            transition: all 0.3s ease;
        }

        .btn-purple:hover {
            background: linear-gradient(to left, #3A554D, #4C6B62);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(76, 107, 98, 0.25);
        }

        .btn-purple:disabled {
            background: linear-gradient(to left, #D6DDD9, #B9C6BF);
            transform: none;
            box-shadow: none;
            cursor: not-allowed;
        }

        .footer-purple {
            background: linear-gradient(to right, #3A554D, #4C6B62, #3A554D);
        }

        .closeButtonXmark:hover svg path {
            fill: var(--primary) !important;
        }

        #signupForm input:not([type="checkbox"]) {
            background-color: #FBF6EF;
        }

        #signupForm input[type="checkbox"] {
            accent-color: var(--primary);
        }

        #signupButton {
            background: linear-gradient(to left, #3A554D, #4C6B62);
            transition: all 0.3s ease;
        }

        #signupButton:hover:not(:disabled) {
            background: linear-gradient(to left, #30483F, #3A554D);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(76, 107, 98, 0.25);
        }

        #signupButton:disabled {
            background: #AABAB2;
            box-shadow: none;
            transform: none;
            cursor: not-allowed;
        }

        #countDown {
            background-color: var(--primary);
            transition: all 0.3s ease;
        }

        #countDown:hover:not(:disabled) {
            background-color: var(--primary-dark);
        }

        #countDown:disabled {
            background-color: rgba(76, 107, 98, 0.5);
            cursor: not-allowed;
        }

        #rules > div {
            border-color: var(--border);
        }

        #rules > div > div:first-child {
            background-color: var(--primary-dark);
        }

        #rules .rules-content {
            scrollbar-width: thin;
            scrollbar-color: var(--primary-soft) var(--cream);
        }

        #loader {
            z-index: 999999;
        }

        #message {
            z-index: 999999;
        }

        @media (max-width: 767px) {
            body {
                padding-bottom: 55px;
            }
        }
    </style>
</head>

<body class="">

<div class="absolute -top-5 invisible opacity-0 right-1/2 translate-x-1/2 w-2/3 z-999999 transition-all duration-500 ease-in-out"
     id="message"></div>

<div class="w-full flex justify-center items-center flex-row-reverse">

    <div class="lg:w-1/2">
        <img class="hidden lg:block w-full h-dvh object-cover" src="{{ asset('img/login.jpg') }}" alt="طبابوک">
    </div>

    <!-- بخش فرم ثبت نام -->
    <div class="w-full bg-white flex justify-center md:px-5 mt-5 lg:w-1/2">
        <div class="flex flex-col items-center justify-center w-full animate-fadeIn">

            <h1 class="md:text-2xl font-bold text-[#29251F] text-base">ثبت نام</h1>

            <p class="text-[#7B8495] text-sm mb-4">
                برای ایجاد حساب اطلاعات زیر را وارد کنید
            </p>

            <div class="w-10/12 md:w-1/2 mx-auto flex flex-col">

                <form action="{{ route('user.store') }}"
                      class="w-full flex flex-col items-center my-2 gap-3 md:gap-4"
                      method="post" id="signupForm">

                    @csrf

                    <!-- فیلد شماره تلفن -->
                    <div class="relative w-full group @error('phoneNumber') mb-5 @enderror">

                            <span
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#4C6B62] transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                            </span>

                        <input type="number" min="0"
                               class="w-full pr-10 pl-4 py-3 rounded-xl border-2 @error('phoneNumber') border-red-500 @enderror border-[#E8E2D9] focus:border-[#4C6B62] focus:ring-0 focus:outline-none transition-all duration-300 hover:border-[#4C6B62]/30 bg-[#FBF6EF]/50"
                               name="phoneNumber"
                               id="phoneNumber"
                               placeholder="شماره تلفن"
                               value="{{ old('phoneNumber') }}"
                               required>

                        @error('phoneNumber')
                        <span class="text-red-500 text-sm absolute bg-white right-3 -bottom-6">
                                    {{ $message }}
                                </span>
                        @enderror

                    </div>

                    <!-- فیلد کلمه عبور -->
                    <div class="relative w-full group @error('password') mb-5 @enderror">

                            <span
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#4C6B62] transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                    </path>
                                </svg>
                            </span>

                        <input type="password"
                               class="w-full pr-10 pl-4 py-3 rounded-xl border-2 @error('password') border-red-500 @enderror border-[#E8E2D9] focus:border-[#4C6B62] focus:ring-0 focus:outline-none transition-all duration-300 hover:border-[#4C6B62]/30 bg-[#FBF6EF]/50"
                               name="password"
                               id="password"
                               placeholder="کلمه عبور"
                               required
                               value="{{ old('password') }}">

                        @error('password')
                        <span class="text-red-500 text-sm absolute bg-white right-3 -bottom-6">
                                    {{ $message }}
                                </span>
                        @enderror

                    </div>

                    <!-- فیلد کد تایید -->
                    <div class="relative w-full group @error('password') mb-5 @enderror flex gap-3">

                        <div class="w-3/4">

                                <span
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#4C6B62] transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                        </path>
                                    </svg>
                                </span>

                            <input type="number"
                                   class="w-full pr-10 pl-4 py-3 rounded-xl border-2 @error('code') border-red-500 @enderror border-[#E8E2D9] focus:border-[#4C6B62] focus:ring-0 focus:outline-none transition-all duration-300 hover:border-[#4C6B62]/30 bg-[#FBF6EF]/50"
                                   name="code"
                                   id="code"
                                   placeholder="کد ارسال شده"
                                   required
                                   value="{{ old('code') }}">

                            @error('code')
                            <span class="text-red-500 text-sm absolute bg-white right-3 -bottom-6">
                                        {{ $message }}
                                    </span>
                            @enderror

                        </div>

                        <button type="button" id="countDown"
                                class="w-1/4 text-sm rounded-xl bg-[#4C6B62] text-white cursor-pointer"
                                onclick="sendCode(this)">
                            ارسال کد
                        </button>

                    </div>

                    <!-- چک‌باکس قوانین -->
                    <div
                            class="w-full flex gap-3 items-center mt-2 p-3 bg-[#95ADA2]/15 rounded-xl border border-[#E8E2D9]">

                        <input type="checkbox" name="rules" value="1"
                               class="w-5 h-5 rounded border-gray-300 text-[#4C6B62] focus:ring-[#4C6B62]/50"
                               onchange="checkRule()" id="rule">

                        <label for="rule" class="text-sm text-[#7B8495] cursor-pointer">
                            <span>قوانین و مقررات را </span>

                            <span
                                    class="text-[#4C6B62] font-bold hover:text-[#3A554D] cursor-pointer transition-colors"
                                    onclick="rules('open')">
                                    مطالعه
                                </span>

                            <span> کردم و می‌پذیرم</span>
                        </label>

                    </div>

                    <!-- modal قوانین -->
                    <div class="fixed w-full h-dvh bg-black/50 top-0 right-0 opacity-0 invisible transition-all duration-500 backdrop-blur-xs z-50"
                         id="rules">

                        <div
                                class="w-2/3 h-5/6 lg:h-2/3 bg-white mx-auto mt-10 lg:mt-20 rounded-2xl transition-all duration-300 delay-200 opacity-0 scale-75 relative shadow-2xl border-2 border-[#4C6B62]/30">

                            <div
                                    class="w-full py-4 text-center text-lg font-bold sticky top-0 right-0 bg-[#3A554D] text-white rounded-t-2xl">
                                قوانین و مقررات
                            </div>

                            <div class="rules-content h-5/6 overflow-y-auto px-5 py-3">

                                <p class="p-5 text-justify text-xs leading-loose lg:text-base text-[#29251F]">
                                    لورم ایپسوم متن ساختگی با تولید سادگی نامفهوم از صنعت چاپ، و با استفاده از
                                    طراحان گرافیک است، و برای شرایط فعلی تکنولوژی مورد نیاز، و کاربردهای متنوع با
                                    هدف بهبود ابزارهای کاربردی می باشد، کتابهای زیادی در شصت و سه درصد گذشته حال
                                    و آینده، شناخت فراوان جامعه و متخصصان را می طلبد، تا با نرم افزارها شناخت
                                    بیشتری را برای طراحان رایانه ای علی الخصوص طراحان خلاقی، و فرهنگ پیشرو در
                                    زبان فارسی ایجاد کرد، در این صورت می توان امید داشت که تمام و دشواری موجود
                                    در ارائه راهکارها، و شرایط سخت تایپ به پایان رسد و زمان مورد نیاز شامل
                                    حروفچینی دستاوردهای اصلی، و جوابگوی سوالات پیوسته اهل دنیای موجود طراحی
                                    اساسا مورد استفاده قرار گیرد.
                                </p>

                            </div>

                            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2">

                                    <span
                                            class="px-6 py-2 bg-[#4C6B62] hover:bg-[#3A554D] text-white rounded-xl cursor-pointer transition-all duration-300 shadow-lg shadow-[#4C6B62]/20 text-sm font-medium"
                                            onclick="rules('close')">
                                        متوجه شدم
                                    </span>

                            </div>

                            <span
                                    class="absolute p-2 border border-[#E8E2D9] rounded-full bg-white text-gray-400 hover:text-[#4C6B62] cursor-pointer top-3 left-3 transition-all duration-300 hover:border-[#95ADA2] shadow-md closeButtonXmark"
                                    onclick="rules('close')">

                                    <svg xmlns="http://www.w3.org/2000/svg" class="size-5" viewBox="0 0 384 512">
                                        <path fill="currentColor"
                                              d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z" />
                                    </svg>

                                </span>

                        </div>
                    </div>
                    <!-- rules end -->

                    <!-- دکمه ثبت نام -->
                    <button type="submit"
                            class="w-full text-center text-white p-3.5 rounded-xl font-medium text-lg mt-4 cursor-pointer shadow-lg shadow-[#4C6B62]/20 disabled:opacity-50 disabled:cursor-not-allowed"
                            id="signupButton" disabled onclick="checkAuth(event)">
                        ثبت نام
                    </button>

                    <!-- لینک ورود -->
                    <div class="w-full text-center mt-2">

                            <span class="text-sm text-[#7B8495]">
                                قبلاً ثبت نام کرده‌اید؟

                                <a href="{{ route('login') }}"
                                   class="text-[#4C6B62] font-bold hover:text-[#3A554D] transition-colors mr-1">
                                    وارد شوید
                                </a>
                            </span>

                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<!-- لودر -->
<div class="fixed w-full h-dvh top-0 right-0 bg-black/50 transition-all duration-300 flex justify-center items-center invisible opacity-0"
     id="loader">

    <div
            class="w-11/12 lg:w-1/3 p-5 rounded-xl bg-white flex flex-col items-center justify-center gap-4 lg:gap-8">

        <div
                class="size-16 rounded-full border-4 border-[#4C6B62] border-t-4 border-t-white animate-spin">
        </div>

        <span class="lg:text-lg font-bold text-[#3A554D]">
                لطفا شکیبا باشید ...
            </span>

    </div>
</div>

<!-- فوتر موبایل -->
<footer class="md:hidden">

    <div
            class="footer-purple w-full h-12 fixed bottom-0 flex flex-row gap-4 justify-center items-center text-white shadow-lg">

        <div class="flex items-center gap-2">
            <span class="text-sm font-medium">طبابوک</span>
        </div>

        <a href="tel:09147794595"
           class="text-sm hover:underline flex items-center gap-1">

            <svg class="w-4 h-4" fill="none" stroke="#FBF6EF" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                </path>
            </svg>

            <b>09147794595</b>

        </a>
    </div>
</footer>

<!-- فوتر دسکتاپ -->
<div class="hidden md:block fixed bottom-4 left-4">

    <a href="tel:09147794595"
       class="flex items-center gap-2 bg-white px-4 py-2 rounded-full shadow-lg hover:shadow-xl transition-shadow border border-[#E8E2D9]">

        <div class="w-8 h-8 bg-[#95ADA2]/20 rounded-full flex items-center justify-center">

            <svg class="w-4 h-4 text-[#4C6B62]" fill="none" stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                </path>
            </svg>

        </div>

        <span class="text-[#29251F] font-medium">09147794595</span>

    </a>
</div>

<!-- دکمه خانه -->
<a href="https://shahrpashm.com"
   class="absolute top-5 right-5 flex items-center gap-2 bg-[#95ADA2]/15 hover:bg-[#95ADA2]/30 text-[#3A554D] px-4 py-2.5 rounded-2xl transition-all duration-300 shadow-sm hover:shadow-md border border-[#95ADA2]/50 backdrop-blur-sm font-medium text-sm group">

    <svg class="w-4 h-4 transition-transform duration-300 group-hover:-translate-x-1"
         fill="none" stroke="currentColor" viewBox="0 0 24 24">

        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0a1 1 0 01-1-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 01-1 1h-2z">
        </path>

    </svg>

    <span>خانه</span>
</a>

<script>
    let link = "{{ url('/') }}/"
    let api = "{{ url('/api') }}/"
    let message = document.getElementById('message')
    let phoneNumber = document.getElementById('phoneNumber')
    let password = document.getElementById('password')
    let signupForm = document.getElementById('signupForm')
    let code = document.getElementById('code')
    let countDown = document.getElementById('countDown')

    function loader(status) {
        if (status === 'open') {
            document.getElementById('loader').classList.remove('invisible', 'opacity-0')
        }

        if (status === 'close') {
            document.getElementById('loader').classList.remove('invisible', 'opacity-0')
        }
    }

    function notify(content) {
        message.querySelector('.message-content').innerHTML = content;
        showMessage('open');

        setTimeout(() => {
            showMessage('close');
        }, 2500);
    }

    function checkAuth(e) {
        e.preventDefault()

        if (phoneNumber.value == '' || password.value == '' || code.value == '') {
            openMessage('پر کردن همه فیلد ها الزامی است')

            setTimeout(function () {
                closeMessage()
            }, 2000)

        } else {
            loader('open')

            $.ajax({
                url: api + "checkAuth",
                type: "POST",
                dataType: "json",
                data: {
                    'phoneNumber': phoneNumber.value,
                    // 'code': code.value
                },

                success: function (data) {
                    loader('close')

                    if (data.flag) {
                        openMessage('کد وارد شده نامعتبر')

                        setTimeout(function () {
                            closeMessage()
                        }, 2000)

                    } else {
                        if (data.user) {
                            openMessage('شما قبلا با این شماره ثبت نام کرده اید')

                            setTimeout(function () {
                                closeMessage()
                            }, 2000)

                            location.assign("{{ route('login') }}")

                        } else {
                            signupForm.submit()
                        }
                    }
                },

                error: function () {
                    openMessage('خطا در دریافت اطلاعات')

                    setTimeout(function () {
                        closeMessage()
                    }, 2000)
                }
            })
        }
    }

    function sendCode(el) {
        el.innerHTML = "<div class='size-8 mx-auto border-2 border-white border-t-[#EA9CA1]/0 rounded-full animate-spin'></div>"

        if (phoneNumber.value == '' || password.value == '') {
            openMessage('پر کردن همه فیلد ها الزامی است')

            setTimeout(function () {
                closeMessage()
            }, 2000)

            el.innerHTML = 'ارسال کد'

        } else {

            $.ajax({
                url: link + "api/sendCode",
                type: "POST",
                dataType: "json",
                data: {
                    'phoneNumber': phoneNumber.value
                },

                success: function (response) {
                    el.innerHTML = 'ارسال کد'

                    console.log('response')
                    console.log(response)
                    console.log(el)

                    if (!response) {
                        openMessage('شما قبلا با این شماره ثبت نام کرده اید')

                        setTimeout(function () {
                            closeMessage()
                        }, 2000)

                    } else {
                        counter()
                    }
                },

                error: function () {
                    el.innerHTML = 'ارسال کد'

                    openMessage('خطا در دریافت اطلاعات')

                    setTimeout(function () {
                        closeMessage()
                    }, 2000)
                }
            })
        }
    }

    function counter() {
        let phoneNumber = document.getElementById('phoneNumber')

        countDown.classList.add('cursor-no-drop')
        countDown.classList.remove('cursor-pointer')
        countDown.classList.add('bg-[#4C6B62]/50')
        countDown.setAttribute('disabled', true)
        countDown.setAttribute('dir', 'ltr')

        let count = 120

        let result = setInterval(() => {

            let minute = Math.floor(count / 60)
            let seconds = count % 60

            count -= 1

            if (count < 0) {

                $.ajax({
                    url: link + 'api/removeActivationCode',
                    type: "POST",
                    dataType: "json",
                    data: {
                        'phoneNumber': phoneNumber.value
                    },

                    success: function (data) {
                        console.log(data)

                        countDown.classList.remove('cursor-no-drop')
                        countDown.classList.remove('bg-[#4C6B62]/50')
                        countDown.classList.add('bg-[#4C6B62]')
                        countDown.classList.add('cursor-pointer')

                        countDown.removeAttribute('disabled')
                        countDown.removeAttribute('dir')

                        countDown.innerText = "ارسال مجدد"
                    },

                    error: function () {
                        openMessage('خطا در دریافت اطلاعات')

                        setTimeout(function () {
                            closeMessage()
                        }, 2000)
                    }
                })

                clearInterval(result)
            }

            countDown.innerText = minute.toString().padStart(2, "0") +
                " : " +
                seconds.toString().padStart(2, "0");

        }, 1000)
    }

    function openMessage(content) {
        message.innerHTML = ''

        let element = document.createElement('div')

        element.classList = 'bg-white rounded-md flex items-center justify-center shadow-md border border-[#E8E2D9]'

        element.innerHTML = `
                <div class="p-3">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="size-4 fill-gray-800 cursor-pointer"
                        onclick="closeMessage()"
                        viewBox="0 0 384 512">
                        <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
                    </svg>
                </div>

                <span class="text-sm text-red-500 py-3 pl-3 pr-0 inline-block">
                    ${content}
                </span>
            `

        message.appendChild(element)

        message.classList.remove('-top-5')
        message.classList.remove('invisible')
        message.classList.remove('opacity-0')
        message.classList.add('top-10')
    }

    function closeMessage() {
        message.classList.remove('top-10')
        message.classList.add('-top-5')
        message.classList.add('invisible')
        message.classList.add('opacity-0')
    }
</script>

<script src="{{ asset('js/rules.js') }}"></script>

</body>

</html>