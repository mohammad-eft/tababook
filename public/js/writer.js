// تصاویر آپلود شده توسط کاربر
let uploadedImages = [];

window.productEditor = Jodit.make('#editor', {
    height: 500,
    direction: 'rtl',
    language: 'fa',

    uploader: {
        url: api + 'writer/uploadImage',
        format: 'json',

        isSuccess: function (resp) {
            return resp.success;
        },

        getMessage: function (resp) {
            return resp.message || '';
        },

        process: function (resp) {
            return {
                files: resp.data.files,
                path: '',
                baseurl: '',
                error: resp.error,
                message: resp.message
            };
        },

        defaultHandlerSuccess: function (data) {

            const files = data.files || [];

            files.forEach(function (file) {

                // مسیر تصویر را نگه می‌داریم
                uploadedImages.push({
                    url: file.url,
                    path: file.path
                });

                // نمایش تصویر داخل ویرایشگر
                this.selection.insertImage(file.url, null, null);

            }, this);
        },

        defaultHandlerError: function (error) {
            console.error(error);
        }
    }
});


// بررسی تصاویر بعد از تغییر محتوای ویرایشگر
window.productEditor.events.on('change', function () {

    const editor = window.productEditor;

    // تصاویر فعلی داخل ویرایشگر
    const images = editor.editor.querySelectorAll('img');

    const currentImages = [];

    images.forEach(function (image) {
        currentImages.push(image.getAttribute('src'));
    });

    // بررسی تصاویر آپلود شده
    uploadedImages = uploadedImages.filter(function (file) {

        // آیا تصویر هنوز داخل ویرایشگر وجود دارد؟
        if (currentImages.includes(file.url)) {
            return true;
        }

        // تصویر حذف شده؛ درخواست حذف از سرور
        $.ajax({
            url: api + 'writer/deleteImage',
            type: "POST",

            data: {
                path: file.path,
            },

            success: function (response) {
                console.log('تصویر از Storage حذف شد.');
            },

            error: function (xhr) {
                console.error('خطا در حذف تصویر:', xhr.responseText);
            }
        });

        // حذف تصویر از لیست تصاویر آپلود شده
        return false;
    });

});