/* جداکننده هزارگان برای اینپوت‌های عددی؛ کنترلر عدد خام (بدون ویرگول) دریافت می‌کند */
(function () {
    const native = Object.getOwnPropertyDescriptor(HTMLInputElement.prototype, 'value');
    const form = document.querySelector('.product-form-shell form');
    if (!form) return;

    // تبدیل ارقام فارسی/عربی و حذف هر چیزی غیر از عدد
    function clean(text, decimal) {
        const value = String(text ?? '')
            .replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d))
            .replace(/[٠-٩]/g, d => '٠١٢٣٤٥٦٧٨٩'.indexOf(d))
            .replace(/٫/g, '.')
            .replace(/[^\d.]/g, '');
        const [int, ...rest] = value.split('.');
        return decimal && rest.length ? int + '.' + rest.join('') : int;
    }

    function format(raw) {
        const [int, dec] = raw.split('.');
        const grouped = int.replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        return dec === undefined ? grouped : grouped + '.' + dec;
    }

    function enhance(input) {
        const initial = input.value;
        const decimal = /weight/.test(input.name); // فقط وزن اعشار دارد

        input.type = 'text';
        input.inputMode = decimal ? 'decimal' : 'numeric';
        input.dir = 'ltr';
        input.dataset.number = decimal ? 'decimal' : 'integer';

        // بقیه اسکریپت‌ها با input.value عدد بدون ویرگول می‌گیرند
        Object.defineProperty(input, 'value', {
            configurable: true,
            get() { return clean(native.get.call(this), decimal); },
            set(v) { native.set.call(this, format(clean(v, decimal))); }
        });

        input.value = initial;
    }

    const enhanceAll = () => form.querySelectorAll('input[type="number"]').forEach(enhance);

    // فرمت هنگام تایپ، بدون پریدن مکان‌نما (قبل از بقیه لیسنرها)
    document.addEventListener('input', event => {
        const input = event.target;
        if (!input.dataset || !input.dataset.number) return;

        const decimal = input.dataset.number === 'decimal';
        const text = native.get.call(input);
        let left = clean(text.slice(0, input.selectionStart), decimal).length;

        const formatted = format(clean(text, decimal));
        native.set.call(input, formatted);

        let position = 0;
        while (position < formatted.length && left > 0) {
            if (formatted[position] !== ',') left--;
            position++;
        }
        input.setSelectionRange(position, position);
    }, true);

    // موقع ارسال فرم، ویرگول‌ها حذف می‌شوند
    form.addEventListener('formdata', event => {
        form.querySelectorAll('input[data-number]').forEach(input => {
            if (input.name && !input.disabled) event.formData.set(input.name, input.value);
        });
    });

    // اینپوت‌هایی که بعداً ساخته می‌شوند (درخت محصول متغیر)
    new MutationObserver(enhanceAll).observe(form, { childList: true, subtree: true });
    enhanceAll();
})();