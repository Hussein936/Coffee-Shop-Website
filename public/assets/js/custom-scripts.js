
'use strict';

/*
 * بنستخدم JavaScript عادي (Vanilla JS) من غير jQuery.
 *
 * الكود مسؤول عن:
 * 1. تحديد الـ Section الحالي في الصفحة وتفعيل اللينك الخاص بيه في Navbar.
 * 2. إغلاق قائمة الـ Navbar في الشاشات الصغيرة بعد الضغط على أي لينك.
 * 3. عرض بيانات المنتج داخل Modal عند الضغط على زر التفاصيل.
 * 4. التحقق من صحة بيانات الـ Forms قبل الإرسال.
 */

// بنستنى لحد ما الـ HTML يتحمل بالكامل قبل تنفيذ أي JavaScript.
document.addEventListener('DOMContentLoaded', () => {

    // =========================================
    // 1. Navbar Active Link
    // =========================================

    /*
     * بنجيب كل الأقسام اللي موجودة في الصفحة.
     */
    const sections = document.querySelectorAll(
        '#home-section, #services, #about, #portfolio, #team, #contact'
    );

    // بنجيب كل اللينكات الموجودة في الـ Navbar.
    const navLinks = document.querySelectorAll(
        '#navbar-main .nav-link'
    );

    /*
     * بنحدد القسم الحالي بناءً على مكانه في الصفحة.
     *
     * بنضيف ارتفاع الـ Navbar إلى scrollY
     * عشان نراعي إن الـ Navbar ثابتة أعلى الشاشة.
     */
    function updateActiveLink() {

        const navbar = document.querySelector('#navbar-main nav');
        const navbarHeight = navbar ? navbar.offsetHeight : 0;

        const currentPosition = window.scrollY + navbarHeight + 1;

        let currentSection = sections[0];

        // الصفحات اللي مفيهاش أقسام (زي صفحة الـ Cart) مفيهاش لينك نشط.
        if (!currentSection) {
            return;
        }

        /*
         * بنلف على الأقسام ونحدد آخر قسم
         * وصلنا لبدايته أثناء النزول في الصفحة.
         */
        sections.forEach((section) => {

            const sectionTop =
                section.getBoundingClientRect().top + window.scrollY;

            if (currentPosition >= sectionTop) {
                currentSection = section;
            }

        });

        /*
         * بنضيف active للينك المرتبط بالقسم الحالي،
         * وبنشيل active من باقي اللينكات.
         */
        navLinks.forEach((link) => {

            const linkHash = new URL(
                link.href,
                window.location.href
            ).hash;

            link.classList.toggle(
                'active',
                linkHash === `#${currentSection.id}`
            );

        });

    }

    // بنحدث اللينك النشط أثناء الـ Scroll.
    window.addEventListener('scroll', updateActiveLink, {
        passive: true
    });

    // بنعيد تحديد اللينك عند تغيير حجم الشاشة.
    window.addEventListener('resize', updateActiveLink);

    // بنحدد اللينك بعد تحميل الصفحة بالكامل.
    window.addEventListener('load', updateActiveLink);

    // بنحدد اللينك عند فتح الصفحة أو تغيير الـ Hash.
    window.addEventListener('hashchange', updateActiveLink);

    // أول تحديد للينك النشط.
    updateActiveLink();


    // =========================================
    // 2. Navbar Mobile Collapse
    // =========================================

    const menu = document.getElementById('navbarNav');

    if (menu) {

        /*
         * بنجيب نسخة Bootstrap Collapse الخاصة بالقائمة.
         *
         * toggle: false:
         * يمنع فتح أو إغلاق القائمة تلقائيًا أثناء إنشاء الـ Instance.
         */
        const collapse = bootstrap.Collapse.getOrCreateInstance(menu, {
            toggle: false
        });

        /*
         * بنضيف Event Listener لكل لينك.
         * لو قائمة الموبايل مفتوحة، بنقفلها بعد الضغط.
         */
        menu.querySelectorAll('.nav-link').forEach((link) => {

            link.addEventListener('click', () => {

                if (menu.classList.contains('show')) {
                    collapse.hide();
                }

            });

        });

    }


    // =========================================
    // 3. Special Items Modal
    // =========================================

    const itemModal = document.getElementById('itemModal');

    if (itemModal) {

        /*
         * show.bs.modal:
         * Event من Bootstrap بيشتغل قبل ظهور الـ Modal.
         */
        itemModal.addEventListener('show.bs.modal', (event) => {

            // العنصر اللي المستخدم ضغط عليه لفتح الـ Modal.
            const trigger = event.relatedTarget;

            // بنجيب صورة المنتج.
            const cardImg = trigger.closest('figure').querySelector('img');

            // بنجيب صورة الـ Modal.
            const modalImg = itemModal.querySelector('.modal-body img');

            // بنجيب عنوان المنتج.
            itemModal.querySelector('.modal-title').textContent =
                trigger.closest('figcaption').querySelector('h5').textContent;

            // بننسخ بيانات الصورة.
            modalImg.src = cardImg.src;
            modalImg.alt = cardImg.alt;

            // بنضيف وصف المنتج داخل الـ Modal.
            itemModal.querySelector('.modal-body p').textContent =
                trigger.dataset.description;

        });

    }


    // =========================================
    // 4. Bootstrap Form Validation
    // =========================================

    /*
     * بنجيب كل Forms اللي عندها class اسمها needs-validation.
     */
    document.querySelectorAll('.needs-validation').forEach((form) => {

        // بنراقب حدث إرسال الـ Form.
        form.addEventListener('submit', (event) => {

            // بنتأكد إن البيانات المدخلة صحيحة.
            if (!form.checkValidity()) {

                // منع إرسال الـ Form لو البيانات غير صحيحة.
                event.preventDefault();

                // منع انتقال الحدث للعناصر الأب.
                event.stopPropagation();

            }

            // Bootstrap بيستخدم الكلاس ده لعرض حالة التحقق.
            form.classList.add('was-validated');

        });

    });

});
