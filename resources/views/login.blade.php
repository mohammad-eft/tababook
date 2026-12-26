
<!doctype html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="icon" href="{{ asset('img/faveicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="{{ asset('js/jquery.js') }}"></script>
    <script src="{{ asset('js/tailwind.js') }}"></script>

    <title>ورود | طبابوک</title>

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

        * {
            box-sizing: border-box;
        }

        body {
            background: #fff;
            color: var(--ink);
        }

        input {
            transition: all 0.3s ease;
            color: var(--primary) !important;
        }

        input::placeholder {
            color: #9ca3af !important;
            opacity: 1;
        }

        input:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(76, 107, 98, 0.12) !important;
            color: var(--primary-dark) !important;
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
            -webkit-text-fill-color: var(--primary) !important;
            transition: background-color 5000s ease-in-out 0s;
            box-shadow: inset 0 0 20px 20px var(--cream) !important;
        }

        input:not([type="checkbox"]) {
            background-color: var(--cream);
        }

        input[type="checkbox"] {
            accent-color: var(--primary);
        }

        input[type="checkbox"]:focus {
            box-shadow: none !important;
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
            background: linear-gradient(to left, #3A554D, #4C6B62);
            transition: all 0.3s ease;
        }

        .btn-purple:hover {
            background: linear-gradient(to left, #30483F, #3A554D);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(76, 107, 98, 0.25);
        }

        .footer-purple {
            background: linear-gradient(to right, #3A554D, #4C6B62, #3A554D);
        }

        ::selection {
            background: var(--primary-soft);
            color: white;
        }

        #loader {
            z-index: 999999;
            backdrop-filter: blur(5px);
        }

        #message {
            z-index: 999999;
        }

        @media (max-width: 767px) {
            body {
                min-height: 100dvh;
                padding-bottom: 48px;
            }

            #loginForm {
                gap: 1.25rem;
            }
        }
    </style>
</head>

<body>

<div class="absolute -top-5 invisible opacity-0 right-1/2 translate-x-1/2 w-2/3 z-999999 transition-all duration-500 ease-in-out"
     id="message"></div>

<div class="w-full min-h-dvh flex justify-center items-center flex-row-reverse">

    <!-- تصویر -->
    <div class="hidden md:flex md:w-6/12 items-center justify-center">
        <img class="w-full max-w-2xl object-cover h-dvh"
             src="{{ asset('img/login.jpg') }}"
             alt="ورود به طبابوک">
    </div>

    <!-- فرم ورود -->
    <div class="w-full md:w-6/12 bg-white min-h-dvh flex flex-col justify-center items-center px-4 py-8 lg:w-1/2">

        <div class="w-full flex flex-col items-center justify-center lg:w-115 md:w-10/12 px-4 animate-fadeIn">

            <!-- لوگو و عنوان -->
            <div class="flex flex-col items-center mb-8">

                <div class="size-16 flex items-center justify-center mb-5">
                    <img src="{{ asset('img/faveicon.png') }}" class="w-full">
                </div>

                <h1 class="text-2xl md:text-3xl font-bold text-[#29251F] mb-2">
                    ورود به حساب کاربری
                </h1>

                <p class="text-[#7B8495] text-sm">
                    برای ورود اطلاعات خود را وارد کنید
                </p>

            </div>

            <div class="flex flex-col w-full">

                <form action="{{ route('user.check') }}"
                      class="flex flex-col items-center my-2 gap-4 w-full"
                      id="loginForm"
                      method="post">

                    @csrf

                    <!-- شماره تلفن -->
                    <div class="relative w-full group @error('phoneNumber') mb-5 @enderror">

                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#4C6B62] transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                </path>
                            </svg>
                        </span>

                        <input type="number"
                               class="w-full pr-10 pl-4 py-3 rounded-xl border-2 @error('phoneNumber') border-red-500 @enderror border-[#E8E2D9] focus:border-[#4C6B62] focus:ring-0 focus:outline-none transition-all duration-300 hover:border-[#95ADA2] bg-[#FBF6EF]"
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

                    <!-- بخش کد یا رمز عبور -->
                    <div class="w-full" id="loginWay">

                        <div class="relative w-full group @error('code') mb-5 @enderror flex gap-3">

                            <div class="w-3/4">

                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#4C6B62] transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                        </path>
                                    </svg>
                                </span>

                                <input type="text"
                                       inputmode="numeric"
                                       autocomplete="one-time-code"
                                       class="w-full pr-10 pl-4 py-3 rounded-xl border-2 @error('code') border-red-500 @enderror border-[#E8E2D9] focus:border-[#4C6B62] focus:ring-0 focus:outline-none transition-all duration-300 hover:border-[#95ADA2] bg-[#FBF6EF]"
                                       name="code"
                                       id="code"
                                       placeholder="کد ارسال شده">

                                @error('code')
                                <span class="text-red-500 text-sm absolute bg-white right-3 -bottom-6">
                                    {{ $message }}
                                </span>
                                @enderror

                            </div>

                            <button type="button"
                                    id="countDown"
                                    class="w-1/4 text-sm rounded-xl bg-[#4C6B62] hover:bg-[#3A554D] text-white cursor-pointer transition-all"
                                    onclick="sendCode(this)">
                                ارسال کد
                            </button>

                        </div>

                    </div>

                    <!-- گزینه‌های اضافی -->
                    <div class="w-full flex items-center justify-between mt-2">

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox"
                                   class="w-4 h-4 rounded border-gray-300 text-[#4C6B62] focus:ring-0">

                            <span class="text-sm text-[#7B8495]">
                                مرا به خاطر بسپار
                            </span>
                        </label>

                        <button type="button"
                                class="text-sm text-[#4C6B62] hover:text-[#3A554D] transition-colors font-medium cursor-pointer"
                                onclick="loginWithPassKey(this)">
                            ورود با رمز عبور
                        </button>

                    </div>

                    <!-- دکمه ورود -->
                    <button type="submit"
                            id="submitBtn"
                            class="bg-[#4C6B62] hover:bg-[#3A554D] w-full text-center text-white p-3.5 rounded-xl font-medium text-lg mt-4 cursor-pointer shadow-lg shadow-[#4C6B62]/15 transition-all duration-300">
                        ورود به حساب
                    </button>

                    <!-- ثبت نام -->
                    <div class="w-full text-center mt-4">

                        <span class="text-gray-600 text-sm">
                            حساب کاربری ندارید؟

                            <a href="{{ route('signup') }}"
                               class="text-[#4C6B62] font-bold hover:text-[#3A554D] transition-colors mr-1">
                                ثبت نام کنید!
                            </a>
                        </span>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- Loader -->
<div class="fixed w-full h-dvh top-0 right-0 bg-black/50 transition-all duration-300 flex justify-center items-center invisible opacity-0"
     id="loader">

    <div class="w-11/12 lg:w-1/3 p-5 rounded-2xl bg-white flex flex-col items-center justify-center gap-4 lg:gap-8 shadow-xl">

        <div class="size-16 rounded-full border-4 border-[#95ADA2] border-t-4 border-t-white animate-spin"></div>

        <span class="lg:text-lg font-bold text-[#4C6B62]">
            لطفا شکیبا باشید ...
        </span>

    </div>

</div>

<!-- فوتر موبایل -->
<footer class="md:hidden">

    <div class="bg-[#3A554D] w-full h-12 fixed bottom-0 right-0 flex flex-row gap-4 justify-center items-center text-white shadow-lg z-50">

        <div class="flex items-center gap-2">
            <span class="text-sm">
                طبابوک
            </span>
        </div>

        <a href="tel:09147794595"
           class="text-sm hover:underline flex items-center gap-1">

            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                </path>
            </svg>

            <b>09147794595</b>

        </a>

    </div>

</footer>

<script>
    let message = document.getElementById('message')
    let submitBtn = document.getElementById('submitBtn')
    let loginForm = document.getElementById('loginForm')
    let phoneNumber = document.getElementById('phoneNumber')
    let password = document.getElementById('password')
    let loginWay = document.getElementById('loginWay')
    let code = document.getElementById('code')
    let link = "{{ url('/') }}/"

    function loader(status) {
        let loaderElement = document.getElementById('loader');

        if (!loaderElement) return;

        if (status === 'open') {
            loaderElement.classList.remove('invisible', 'opacity-0');
            loaderElement.classList.add('visible', 'opacity-100');
        } else if (status === 'close') {
            loaderElement.classList.remove('visible', 'opacity-100');
            loaderElement.classList.add('invisible', 'opacity-0');
        }
    }

    function loginToAccount(e, way) {
        e.preventDefault();

        password = document.getElementById('password');
        code = document.getElementById('code');

        if (phoneNumber.value == '') {
            openMessage('وارد کردن شماره تلفن الزامی است');
            return;
        }

        if (way == 'code' && (!code || code.value == '')) {
            openMessage('وارد کردن کد ارسال شده الزامی است');
            return;
        }

        if (way == 'password' && (!password || password.value == '')) {
            openMessage('وارد کردن رمز عبور الزامی است');
            return;
        }

        loader('open');

        if (way == 'code') {

            $.ajax({
                url: link + 'api/checkCode',
                type: "POST",
                dataType: "json",
                data: {
                    phoneNumber: phoneNumber.value,
                    code: code.value
                },
                success: function (response) {
                    if (response) {
                        loginForm.submit();
                    } else {
                        loader('close');
                        openMessage('کد وارد شده نامعتبر است');
                    }
                },
                error: function () {
                    loader('close');
                    openMessage('خطا در بارگیری اطلاعات');
                }
            });

        } else if (way == 'password') {

            $.ajax({
                url: link + 'api/checkPassKey',
                type: "POST",
                dataType: "json",
                data: {
                    phoneNumber: phoneNumber.value,
                    password: password.value
                },
                success: function (data) {
                    loader('close');

                    if (data.response === "correct") {
                        loginForm.submit();
                    }

                    if (data.response === "userNotFound") {
                        openMessage('ابتدا ثبت نام کنید');
                        setTimeout(() => {
                            location.assign("{{ route('home') }}")
                        }, 3000)
                    }

                    if (data.response === "incorrectPassword") {
                        openMessage('رمز عبور نامعتبر')
                    }

                    if (data.response === "passwordNull") {
                        location.assign("{{ url('/setPassword') }}/" + data.userId)
                    }
                },
                error: function () {
                    loader('close');
                    openMessage('خطا در دریافت اطلاعات');
                }
            });

        }
    }

    function loginWithActivationCode(el) {
        loginWay.innerHTML = ''

        submitBtn.setAttribute('onclick', 'loginToAccount(event, "code")')

        el.setAttribute('onclick', 'loginWithPassKey(this)')
        el.innerText = "ورود با رمز عبور"

        let element = document.createElement('div')

        element.classList = 'relative w-full group flex gap-3'

        element.innerHTML = `
            <div class="w-3/4">
                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#4C6B62] transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </span>

                <input type="text"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    class="w-full pr-10 pl-4 py-3 rounded-xl border-2 border-[#E8E2D9] focus:border-[#4C6B62] focus:ring-0 focus:outline-none transition-all duration-300 hover:border-[#95ADA2] bg-[#FBF6EF]"
                    name="code"
                    id="code"
                    placeholder="کد ارسال شده">
            </div>

            <button type="button"
                id="countDown"
                class="w-1/4 text-sm rounded-xl bg-[#4C6B62] hover:bg-[#3A554D] text-white cursor-pointer transition-all"
                onclick="sendCode(this)">
                ارسال کد
            </button>
        `

        loginWay.appendChild(element)
    }

    function loginWithPassKey(el) {
        loginWay.innerHTML = ''

        submitBtn.setAttribute('onclick', 'loginToAccount(event, "password")')

        el.setAttribute('onclick', 'loginWithActivationCode(this)')
        el.innerText = 'ورود با رمز یکبار مصرف'

        let element = document.createElement('div')

        element.classList = 'relative w-full group'

        element.innerHTML = `
            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-[#4C6B62] transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </span>

            <input type="password"
                class="w-full pr-10 pl-4 py-3 rounded-xl border-2 border-[#E8E2D9] focus:border-[#4C6B62] focus:ring-0 focus:outline-none transition-all duration-300 hover:border-[#95ADA2] bg-[#FBF6EF]"
                name="password"
                id="password"
                placeholder="کلمه عبور">
        `

        loginWay.appendChild(element)
    }

    function sendCode(el) {

        el.innerHTML = "<div class='size-8 mx-auto border-2 border-white border-t-transparent rounded-full animate-spin'></div>"

        if (phoneNumber.value == '') {
            el.innerHTML = 'ارسال کد'
            openMessage('پر کردن همه فیلد ها الزامیه')

            setTimeout(function () {
                closeMessage()
            }, 2000)

        } else {

            $.ajax({
                url: link + "api/sendActivationCode",
                type: "POST",
                dataType: "json",
                data: {
                    'phoneNumber': phoneNumber.value
                },

                success: function (response) {

                    if (!response) {

                        el.innerHTML = 'ارسال کد'
                        openMessage('کاربر قبلا با این شماره ثبت نام نکرده است')

                        setTimeout(function () {
                            closeMessage()
                        }, 2000)

                    } else {
                        counter()
                    }
                },

                error: function () {
                    el.innerHTML = 'ارسال کد'
                    openMessage('خطا در دریافت داده!')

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
        countDown.classList.remove('hover:bg-purple-500')
        countDown.classList.add('hover:bg-[#3A554D]')
        countDown.classList.remove('bg-purple-500')
        countDown.classList.add('bg-[#95ADA2]')

        countDown.setAttribute('disabled', true)
        countDown.setAttribute('dir', 'ltr')

        let count = 120

        let result = setInterval(() => {

            let minute = Math.floor(count / 60)
            let seconds = count % 60

            count -= 1

            if (count < 0) {

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}"
                    }
                })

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
                        countDown.classList.add('bg-[#4C6B62]')
                        countDown.classList.remove('bg-[#95ADA2]')
                        countDown.classList.add('cursor-pointer')
                        countDown.classList.add('hover:bg-[#3A554D]')
                        countDown.removeAttribute('disabled')
                        countDown.removeAttribute('dir')

                        countDown.innerText = "ارسال مجدد"
                    },

                    error: function () {
                        openMessage('خطا در دریافت اطلاعات!')
                    }
                })

                clearInterval(result)
            }

            countDown.innerText =
                minute.toString().padStart(2, "0") + " : " +
                seconds.toString().padStart(2, "0");

        }, 1000)
    }

    function openMessage(content) {

        message.innerHTML = ''

        let element = document.createElement('div')

        element.classList = 'bg-white rounded-xl flex items-center justify-center shadow-lg border border-[#E8E2D9]'

        element.innerHTML = `
            <div class="p-3">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="size-4 fill-gray-800 cursor-pointer"
                    onclick="closeMessage()"
                    viewBox="0 0 384 512">
                    <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 24.6 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"/>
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

</body>
</html>
