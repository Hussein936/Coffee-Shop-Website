<!-- ==== NAVBAR ==== -->

<!-- الحاوية الرئيسية للـ Navbar -->
<div id="navbar-main">

  <!-- إنشاء شريط التنقل باستخدام Bootstrap -->
  <!-- fixed-top يجعل الـ Navbar ثابتًا أعلى الصفحة أثناء الـ Scroll -->
  <nav class="navbar navbar-expand-lg fixed-top" aria-label="Main navigation">

    <!-- container لتحديد عرض المحتوى وتوسيطه -->
    <div class="container">

      <!-- عرض لوجو الموقع -->
      <img
        src="/Coffee-Shop-Website/public/assets/img/logo.png"
        width="221"
        height="46"
        alt="Coffee Shop home">

      <!-- زر القائمة الذي يظهر في الشاشات الصغيرة -->
      <button
        class="navbar-toggler"
        type="button"

        data-bs-toggle="collapse"

        data-bs-target="#navbarNav"

        aria-controls="navbarNav"


        aria-expanded="false"


        aria-label="Toggle navigation">

        <span class="navbar-toggler-icon"></span>
      </button>
      <!-- 
       1-  تفعيل وإغلاق القائمة باستخدام Bootstrap 
       2-  data-bs-toggle يحدد نوع التفاعل (فتح/إغلاق القائمة)
       3- aria-controls يربط الزر بالقائمة التي سيتم التحكم فيها
        4- aria-expanded يوضح حالة القائمة (مفتوحة أو مغلقة)
        5- aria-label يصف وظيفة الزر للمستخدمين الذين يستخدمون قارئات الشاشة
        6- span class="navbar-toggler-icon" تعرض أيقونة القائمة (ثلاثة خطوط أفقية)
        7- عند النقر على الزر، يتم فتح أو إغلاق القائمة المنسدلة للـ Navbar
      -->

      <!-- الجزء القابل للفتح والإغلاق في الـ Navbar -->
      <div class="collapse navbar-collapse" id="navbarNav">

        <!-- قائمة روابط التنقل -->
        <!-- ms-auto تجعل القائمة تتجه إلى أقصى اليمين -->
        <ul class="navbar-nav ms-auto">

          <!-- رابط قسم Welcome في الصفحة الرئيسية -->
          <li class="nav-item">
            <a class="nav-link" href="/Coffee-Shop-Website/public/#home-section">
              Welcome
            </a>
          </li>

          <!-- رابط قسم الخدمات -->
          <li class="nav-item">
            <a class="nav-link" href="/Coffee-Shop-Website/public/#services">
              We Offer
            </a>
          </li>

          <!-- رابط قسم معلومات المتجر -->
          <li class="nav-item">
            <a class="nav-link" href="/Coffee-Shop-Website/public/#about">
              Our Shop
            </a>
          </li>

          <!-- رابط قسم المنتجات المميزة -->
          <li class="nav-item">
            <a class="nav-link" href="/Coffee-Shop-Website/public/#portfolio">
              Special
            </a>
          </li>

          <!-- رابط قسم فريق الطهاة -->
          <li class="nav-item">
            <a class="nav-link" href="/Coffee-Shop-Website/public/#team">
              Chef Team
            </a>
          </li>

          <!-- رابط قسم التواصل -->
          <li class="nav-item">
            <a class="nav-link" href="/Coffee-Shop-Website/public/#contact">
              Get In Touch
            </a>
          </li>

        </ul>

        <!-- قائمة صغيرة تحتوي على رابط صفحة تسجيل الدخول -->
        <nav class="login-navbar">
          <?php if (isset($_SESSION['customer'])): ?>
            <span class="nav-greeting">Hi, <?= htmlspecialchars(explode(' ', $_SESSION['customer']['name'])[0]) ?></span>
            <a href="?page=logout" class="back-home">Logout</a>
          <?php else: ?>
            <a href="?page=login" class="back-home">login</a>
          <?php endif; ?>
        </nav>

      </div>
    </div>
  </nav>
</div>