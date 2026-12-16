<!-- العنصر الرئيسي الذي يحتوي على صفحة إنشاء الحساب -->
<main class="login-page signup-page">

  <!-- الكارت الذي يحتوي على جميع عناصر نموذج إنشاء الحساب -->
  <div class="login-card signup-card">

    <!-- الجزء العلوي من الكارت ويحتوي على العنوان والوصف -->
    <div class="login-card-header">

      <!-- عنوان الصفحة -->
      <h2>Create Account</h2>

      <!-- وصف مختصر يشجع المستخدم على الانضمام -->
      <p>Join our coffee community today!</p>

    </div>

    <!-- نموذج إنشاء الحساب -->
    <!-- id يُستخدم للوصول إلى الفورم من خلال JavaScript -->
    <!-- action="#" يحدد وجهة إرسال البيانات الحالية -->
    <!-- method="POST" يحدد طريقة إرسال البيانات -->
    <form id="signup-form" action="#" method="POST">

      <!-- مجموعة حقل الاسم بالكامل -->
      <div class="form-group">

        <!-- label يحدد اسم الحقل ويرتبط بالـ input عن طريق for و id -->
        <label for="signup-name">Full Name</label>

        <!-- حقل إدخال الاسم -->
        <input
          type="text"
          id="signup-name"
          name="name"
          placeholder="Enter your full name"
          required>
      </div>

      <!-- مجموعة حقل البريد الإلكتروني -->
      <div class="form-group">

        <!-- عنوان حقل البريد الإلكتروني -->
        <label for="signup-email">Email Address</label>

        <!-- حقل إدخال البريد الإلكتروني -->
        <!-- type="email" يساعد المتصفح على التحقق من صيغة البريد -->
        <input
          type="email"
          id="signup-email"
          name="email"
          placeholder="Enter your email"
          required>
      </div>

      <!-- مجموعة حقل كلمة المرور -->
      <div class="form-group">

        <!-- عنوان حقل كلمة المرور -->
        <label for="signup-password">Password</label>

        <!-- حقل إدخال كلمة المرور -->
        <!-- type="password" يخفي الأحرف أثناء الكتابة -->
        <input
          type="password"
          id="signup-password"
          name="password"
          placeholder="Create a password"
          required>
      </div>

      <!-- مجموعة حقل تأكيد كلمة المرور -->
      <div class="form-group">

        <!-- عنوان حقل تأكيد كلمة المرور -->
        <label for="confirm-password">Confirm Password</label>

        <!-- حقل إعادة إدخال كلمة المرور للتأكد من تطابقها -->
        <input
          type="password"
          id="confirm-password"
          name="confirm_password"
          placeholder="Confirm your password"
          required>
      </div>

      <!-- قسم الموافقة على الشروط والأحكام -->
      <div class="signup-terms">

        <label>

          <!-- مربع اختيار يجب تحديده قبل إرسال النموذج -->
          <input type="checkbox" id="terms-checkbox" required>

          <!-- النص المرتبط بمربع الاختيار -->
          I agree to the Terms & Conditions

        </label>
      </div>

      <!-- زر إرسال نموذج إنشاء الحساب -->
      <button type="submit" class="login-submit">
        Create Account
      </button>

    </form>

    <!-- الجزء السفلي من الكارت ويحتوي على رابط تسجيل الدخول -->
    <div class="signup-footer">

      <p>
        <!-- نص يظهر للمستخدم الذي لديه حساب بالفعل -->
        Already have an account?

        <!-- رابط ينقل المستخدم إلى صفحة تسجيل الدخول -->
        <a href="?page=login">Sign In</a>
      </p>

    </div>

  </div>

</main>