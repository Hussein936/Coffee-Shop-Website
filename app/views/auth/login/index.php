<!-- تحميل ملف CSS المسؤول عن تنسيق صفحات تسجيل الدخول وإنشاء الحساب -->
<link rel="stylesheet" href="/Coffee-Shop-Website/public/assets/css/auth.css">

<!-- العنصر الرئيسي الذي يحتوي على صفحة تسجيل الدخول -->
<main class="login-page">

  <!-- القسم الخاص بكارت تسجيل الدخول -->
  <!-- aria-labelledby يربط القسم بالعنوان الموجود داخله لتحسين إمكانية الوصول -->
  <section class="login-card" aria-labelledby="login-title">

    <!-- شعار الموقع، وعند الضغط عليه ينتقل المستخدم إلى الصفحة الرئيسية -->
    <a class="login-brand" href="/Coffee-Shop-Website/public/" aria-label="Coffee Shop home">

      <!-- أيقونة فنجان القهوة -->
      <!-- aria-hidden="true" لإخفاء الأيقونة عن قارئات الشاشة -->
      <span class="login-brand-icon" aria-hidden="true">☕</span>

      <!-- اسم الموقع -->
      <span>Coffee Shop</span>
    </a>

    <!-- العنوان الرئيسي لصفحة تسجيل الدخول -->
    <h1 id="login-title">Welcome Back!</h1>

    <!-- وصف مختصر يوضح للمستخدم وظيفة تسجيل الدخول -->
    <p class="login-subtitle">
      Sign in to manage your table reservations and coffee orders.
    </p>

    <!-- نموذج تسجيل الدخول -->
    <!-- action="#" يحدد وجهة إرسال النموذج الحالية -->
    <!-- method="post" يحدد طريقة إرسال البيانات -->
    <form class="login-form" action="#" method="post">

      <!-- مجموعة حقل البريد الإلكتروني -->
      <div class="login-field">

        <!-- عنوان حقل البريد الإلكتروني -->
        <label for="login-email">Email Address</label>

        <!-- حاوية تجمع الأيقونة وحقل إدخال البريد الإلكتروني -->
        <div class="login-input-wrap">

          <!-- SVG لرسم أيقونة البريد الإلكتروني -->
          <!-- svg عبارة عن رسومات متجهة يمكن التحكم في شكلها باستخدام CSS -->
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="3.5" y="5.5" width="17" height="13" rx="1.5"></rect>
            <path d="m4.5 7 7.5 6 7.5-6"></path>
          </svg>

          <!-- حقل إدخال البريد الإلكتروني -->
          <input
            id="login-email"
            type="email"
            name="email"
            placeholder="guest@coffeeshop.com"
            autocomplete="email"
            required>

        </div>
      </div>

      <!-- مجموعة حقل كلمة المرور -->
      <div class="login-field">

        <!-- عنوان حقل كلمة المرور -->
        <label for="login-password">Password</label>

        <!-- حاوية تجمع أيقونة القفل وحقل كلمة المرور وزر إظهارها -->
        <div class="login-input-wrap">

          <!-- SVG لرسم أيقونة القفل -->
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <rect x="5" y="10" width="14" height="11" rx="1.5"></rect>
            <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
            <path d="M12 14v3"></path>
          </svg>

          <!-- حقل إدخال كلمة المرور -->
          <!-- type="password" يخفي الأحرف أثناء الكتابة -->
          <input
            id="login-password"
            type="password"
            name="password"
            placeholder="Enter your password"
            autocomplete="current-password"
            required>

          <!-- زر إظهار وإخفاء كلمة المرور -->
          <!-- type="button" يمنع الزر من إرسال النموذج -->
          <!-- aria-label يوضح وظيفة الزر لقارئات الشاشة -->
          <!-- aria-pressed يحدد حالة الزر الحالية -->
          <button
            class="password-toggle"
            type="button"
            aria-label="Show password"
            aria-pressed="false">

            <!-- SVG لرسم أيقونة العين -->
            <svg class="eye-icon" viewBox="0 0 24 24" aria-hidden="true">
              <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"></path>
              <circle cx="12" cy="12" r="2.7"></circle>
            </svg>

          </button>
        </div>
      </div>

      <!-- قسم الخيارات الإضافية الخاصة بتسجيل الدخول -->
      <div class="login-options">

        <!-- خيار تذكر بيانات المستخدم -->
        <label class="remember-option">

          <!-- مربع اختيار Remember me -->
          <input type="checkbox" name="remember">

          <!-- النص المرتبط بمربع الاختيار -->
          <span>Remember me</span>
        </label>

        <!-- رابط استعادة كلمة المرور -->
        <a href="#" class="login-text-link">Forgot Password?</a>

      </div>

      <!-- زر إرسال نموذج تسجيل الدخول -->
      <button class="login-submit" type="submit">SIGN IN</button>

    </form>

    <!-- قسم الانتقال إلى صفحة إنشاء حساب جديد -->
    <p class="login-signup">

      <!-- نص يظهر للمستخدم الذي ليس لديه حساب -->
      Don't have an account?

      <!-- رابط الانتقال إلى صفحة Sign Up -->
      <a href="?page=signup">Sign Up</a>

    </p>

  </section>
</main>

<!-- تحميل ملف JavaScript المسؤول عن التفاعلات الخاصة بصفحة تسجيل الدخول -->
<script src="/Coffee-Shop-Website/public/assets/js/login.js"></script>