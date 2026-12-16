// الوصول إلى نموذج إنشاء الحساب باستخدام الـ ID
const signupForm = document.querySelector("#signup-form");

// إضافة Event Listener لمراقبة عملية إرسال النموذج
signupForm.addEventListener("submit", function (event) {

    // الحصول على القيمة التي أدخلها المستخدم في حقل كلمة المرور
    const password = document.querySelector("#signup-password").value;

    // الحصول على القيمة التي أدخلها المستخدم في حقل تأكيد كلمة المرور
    const confirmPassword = document.querySelector("#confirm-password").value;

    // الوصول إلى مربع الاختيار الخاص بالموافقة على الشروط والأحكام
    const termsCheckbox = document.querySelector("#terms-checkbox");

    // التحقق من تطابق كلمة المرور مع كلمة المرور المؤكدة
    if (password !== confirmPassword) {

        // منع إرسال النموذج إذا كانت كلمتا المرور غير متطابقتين
        event.preventDefault();

        // عرض رسالة تنبيه للمستخدم
        alert("Passwords do not match!");

        // إيقاف تنفيذ باقي الكود داخل الدالة
        return;
    }

    // التحقق مما إذا كان المستخدم لم يحدد مربع الموافقة على الشروط
    if (!termsCheckbox.checked) {

        // منع إرسال النموذج
        event.preventDefault();

        // عرض رسالة تطلب من المستخدم الموافقة على الشروط والأحكام
        alert("Please agree to the Terms & Conditions.");

        // إيقاف تنفيذ باقي الكود داخل الدالة
        return;
    }

    // إذا تطابقت كلمتا المرور وتمت الموافقة على الشروط
    // فلن يتم منع إرسال النموذج

});