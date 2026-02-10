/**
 * logic-field.fit - Core Engine
 * AI Assistant Platform Script
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. ИНИЦИАЛИЗАЦИЯ ИКОНОК ---
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    // --- 2. СКРОЛЛ-ЭФФЕКТЫ ХЕДЕРА ---
    const header = document.querySelector('.header');
    const handleHeaderScroll = () => {
        if (window.scrollY > 50) {
            header?.classList.add('header--scrolled');
        } else {
            header?.classList.remove('header--scrolled');
        }
    };
    window.addEventListener('scroll', handleHeaderScroll);

    // --- 3. REVEAL ANIMATION (ПОЯВЛЕНИЕ ПРИ СКРОЛЛЕ) ---
    const revealElements = document.querySelectorAll('.reveal');
    const revealOnScroll = () => {
        revealElements.forEach(el => {
            const windowHeight = window.innerHeight;
            const elementTop = el.getBoundingClientRect().top;
            const elementVisible = 100; // порог срабатывания в px

            if (elementTop < windowHeight - elementVisible) {
                el.classList.add('active');
            }
        });
    };
    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll(); // Проверка при загрузке

    // --- 4. МОБИЛЬНОЕ МЕНЮ (БУРГЕР) ---
    const burger = document.querySelector('.burger');
    const nav = document.querySelector('.nav');
    const navLinks = document.querySelectorAll('.nav__link');

    const toggleMenu = () => {
        burger?.classList.toggle('burger--active');
        nav?.classList.toggle('nav--active');
        document.body.style.overflow = nav?.classList.contains('nav--active') ? 'hidden' : '';
    };

    burger?.addEventListener('click', toggleMenu);

    // Закрытие меню при клике на ссылку (для одностраничников)
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            if (nav?.classList.contains('nav--active')) toggleMenu();
        });
    });

    // --- 5. КОНТАКТНАЯ ФОРМА, ВАЛИДАЦИЯ И КАПЧА ---
    const contactForm = document.getElementById('contact-form');
    const captchaQuestion = document.getElementById('captcha-question');
    const captchaInput = document.getElementById('captcha-answer');
    const phoneInput = document.getElementById('phone');
    const formStatus = document.getElementById('form-status');

    let correctAnswer = 0;

    // Генерация примера для капчи
    const generateCaptcha = () => {
        if (!captchaQuestion) return;
        const n1 = Math.floor(Math.random() * 10) + 1;
        const n2 = Math.floor(Math.random() * 10) + 1;
        correctAnswer = n1 + n2;
        captchaQuestion.innerText = `${n1} + ${n2}`;
    };

    generateCaptcha();

    // Валидация телефона (только цифры и плюс)
    phoneInput?.addEventListener('input', (e) => {
        e.target.value = e.target.value.replace(/[^\d+]/g, '');
    });

    // Обработка отправки формы
    contactForm?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const submitBtn = this.querySelector('button[type="submit"]');
        const userValue = parseInt(captchaInput.value);

        // Проверка капчи
        if (userValue !== correctAnswer) {
            formStatus.textContent = "Ошибка: Математика — наука точная. Попробуйте еще раз.";
            formStatus.className = "form-status error";
            captchaInput.focus();
            return;
        }

        // Имитация AJAX-отправки
        submitBtn.disabled = true;
        const originalBtnText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span>Обработка данных...</span>';

        setTimeout(() => {
            formStatus.textContent = "Запрос успешно отправлен! Наши AI-эксперты скоро свяжутся с вами.";
            formStatus.className = "form-status success";
            
            this.reset();
            generateCaptcha(); // Обновляем капчу после успеха
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnText;

            // Скрываем уведомление через 5 секунд
            setTimeout(() => {
                formStatus.style.display = 'none';
                formStatus.className = 'form-status';
            }, 5000);
        }, 1500);
    });

    // --- 6. COOKIE POPUP ---
    const cookiePopup = document.getElementById('cookie-popup');
    const acceptBtn = document.getElementById('accept-cookies');

    const checkCookies = () => {
        if (!localStorage.getItem('logicField_cookies_accepted')) {
            setTimeout(() => {
                cookiePopup?.classList.add('cookie-popup--active');
            }, 2500);
        }
    };

    acceptBtn?.addEventListener('click', () => {
        localStorage.setItem('logicField_cookies_accepted', 'true');
        cookiePopup?.classList.remove('cookie-popup--active');
    });

    checkCookies();

    // --- 7. ПЛАВНЫЙ СКРОЛЛ ДЛЯ ВНУТРЕННИХ ССЫЛОК ---
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
});