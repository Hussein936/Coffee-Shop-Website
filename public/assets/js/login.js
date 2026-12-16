// انتظار تحميل محتوى صفحة HTML بالكامل قبل تنفيذ الكود
document.addEventListener("DOMContentLoaded", () => {

 // الوصول إلى حقل إدخال كلمة المرور باستخدام الـ ID
 const passwordInput = document.querySelector("#login-password");

 // الوصول إلى زر إظهار وإخفاء كلمة المرور باستخدام الـ Class
 const toggleButton = document.querySelector(".password-toggle");

 // التأكد من وجود حقل كلمة المرور والزر في الصفحة
 // لو أحدهما غير موجود، يتم إيقاف تنفيذ الكود
 if (!passwordInput || !toggleButton) return;

 // إضافة Event Listener لمراقبة الضغط على زر إظهار كلمة المرور
 toggleButton.addEventListener("click", () => {

     // التحقق من نوع الحقل الحالي
     // true إذا كان النوع password، و false إذا كان text
     const isPassword = passwordInput.type === "password";

     // تغيير نوع الحقل بناءً على حالته الحالية
     // لو password يتحول إلى text لإظهار الكلمة
     // ولو text يتحول إلى password لإخفاء الكلمة
     passwordInput.type = isPassword ? "text" : "password";

     // تحديث aria-pressed لتوضيح حالة الزر لقارئات الشاشة
     // String() تحول القيمة من Boolean إلى String
     toggleButton.setAttribute("aria-pressed", String(isPassword));

     // تحديث aria-label حسب حالة كلمة المرور
     // لو الكلمة ظاهرة يكون النص Hide password
     // ولو الكلمة مخفية يكون النص Show password
     toggleButton.setAttribute(
         "aria-label",
         isPassword ? "Hide password" : "Show password"
     );

 });
});