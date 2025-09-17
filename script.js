document.addEventListener("DOMContentLoaded", function () {

  // --- التحقق من صحة النموذج ---
  const form = document.querySelector("form");
  if (form) {
    form.addEventListener("submit", function (event) {
      let isValid = true;

      // التحقق من الاسم
      const nameInput = document.getElementById("name");
      if (nameInput && nameInput.value.trim() === "") {
        alert("❌ الرجاء إدخال اسمك.");
        isValid = false;
      }

      // التحقق من البريد الإلكتروني
      const emailInput = document.getElementById("email");
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (emailInput && !emailPattern.test(emailInput.value)) {
        alert("❌ الرجاء إدخال بريد إلكتروني صالح.");
        isValid = false;
      }

      // التحقق من الرسالة
      const messageInput = document.getElementById("message");
      if (messageInput && messageInput.value.trim() === "") {
        alert("❌ الرجاء إدخال رسالتك.");
        isValid = false;
      }

      // إيقاف الإرسال إذا لم تكن المدخلات صحيحة
      if (!isValid) {
        event.preventDefault();
      }
    });
  }

  // --- إضافة الحركات والأنميشن ---

  // حركة انزلاق وتلاشي للهيدر عند تحميل الصفحة
  const header = document.querySelector("header");
  if (header) {
    // تعيين الحالة الابتدائية
    header.style.transform = "translateY(-100%)";
    header.style.opacity = "0";
    // فرض إعادة حساب التخطيط (reflow)
    header.offsetHeight;
    // تطبيق الانتقال ثم الحالة النهائية
    header.style.transition = "transform 1s ease-out, opacity 1s ease-out";
    header.style.transform = "translateY(0)";
    header.style.opacity = "1";
  }

  // حركة تلاشي لقسم البطل (hero)
  const heroSection = document.querySelector(".hero");
  if (heroSection) {
    heroSection.style.opacity = "0";
    heroSection.offsetHeight;
    heroSection.style.transition = "opacity 2s ease-in-out";
    heroSection.style.opacity = "1";
  }

  // حركة انزلاق وتلاشي لقسم النبذة التعريفية
  const companyStatement = document.querySelector(".company-statement");
  if (companyStatement) {
    companyStatement.style.opacity = "0";
    companyStatement.style.transform = "translateY(20px)";
    companyStatement.offsetHeight;
    companyStatement.style.transition = "all 1s ease-out";
    companyStatement.style.opacity = "1";
    companyStatement.style.transform = "translateY(0)";
  }

  // حركة ظهور المنتجات عند التمرير
  const productCards = document.querySelectorAll(".products .col-md-3");
  productCards.forEach(card => {
    // تعيين الحالة الابتدائية
    card.style.opacity = "0";
    card.style.transform = "translateY(50px)";
  });

  function animateProductCards() {
    productCards.forEach(card => {
      const rect = card.getBoundingClientRect();
      // عند دخول البطاقة ضمن نطاق العرض مع هامش صغير
      if (rect.top < window.innerHeight - 50) {
        card.style.transition = "transform 0.5s ease-out, opacity 0.5s ease-out";
        card.style.opacity = "1";
        card.style.transform = "translateY(0)";
      }
    });
  }

  // استدعاء دالة ظهور المنتجات عند التمرير وعند تحميل الصفحة
  window.addEventListener("scroll", animateProductCards);
  animateProductCards();
});