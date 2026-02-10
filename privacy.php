<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>


<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $domainTitle ?> | AI & Bot Development</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='20' fill='%230F172A'/><circle cx='50' cy='50' r='25' fill='none' stroke='%2338BDF8' stroke-width='8'/><circle cx='50' cy='50' r='10' fill='%2338BDF8'/><path d='M50 10 L50 25 M50 75 L50 90 M10 50 L25 50 M75 50 L90 50' stroke='%2338BDF8' stroke-width='5' stroke-linecap='round'/></svg>">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="header">
        <div class="container header__container">
            <a href="./#hero" class="logo">
                <span class="logo__icon"><i data-lucide="cpu"></i></span>
                <span class="logo__text"><?= $domainTitle ?></span>
            </a>
            
            <nav class="nav">
                <ul class="nav__list">
                    <li><a href="./#hero" class="nav__link">Главная</a></li>
                    <li><a href="./#services" class="nav__link">Решения</a></li>
                    <li><a href="./#process" class="nav__link">Процесс</a></li>
                    <li><a href="./#ai-tech" class="nav__link">Технологии</a></li>
                    <li><a href="./#blog" class="nav__link">Блог</a></li>
                </ul>
            </nav>

            <a href="./#contact" class="btn btn--primary">Связаться</a>
            
            <button class="burger" aria-label="Menu">
                <span></span>
            </button>
        </div>
    </header>
    <main class="legal-page">
    <section class="pages">
        <div class="container">
            <span class="section-tag reveal">Privacy Policy</span>
            <h1 class="reveal">Политика <span class="text-gradient">конфиденциальности</span></h1>

            <div class="legal-content">
                <div class="policy-hero-card reveal">
                    <p>
                        Политика конфиденциальности распространяется на персональные данные,
                        предоставляемые клиентами <strong><?= $domainTitle ?></strong>, как для разработки 
                        индивидуальных AI-решений, так и для взаимодействия с контентом нашего блога в электронном формате.
                    </p>
                </div>

                <div class="policy-notice reveal">
                    <p>
                        <strong><?= $domainTitle ?></strong> оставляет за собой право вносить изменения в положения Политики в соответствии с законодательством Франции и ЕС. Предоставляя свои данные, вы даете согласие на передовую цифровую обработку методами, предусмотренными настоящей Политикой.
                    </p>
                </div>

                <h2 class="reveal">Порядок сбора, хранения и защиты</h2>
                <div class="storage-info reveal">
                    <div class="storage-item">
                        <i data-lucide="shield-check"></i>
                        <span>Безопасное хранение данных</span>
                    </div>
                    <div class="storage-item">
                        <i data-lucide="user-check"></i>
                        <span>Только с вашего согласия</span>
                    </div>
                </div>
                
                <p class="reveal">
                    Для предотвращения утечки данных мы используем инновационные технологии шифрования. Уничтожение или блокирование данных осуществляется по запросу клиента или при достижении целей автоматизации проекта.
                </p>

                <div class="data-collection-grid">
                    <div class="data-box reveal">
                        <h3><i data-lucide="cpu"></i> Техническая информация</h3>
                        <ul>
                            <li>IP-адрес и параметры сессий AI</li>
                            <li>Источники перехода на <strong><?= $fullDomain ?></strong></li>
                            <li>Данные браузера и поведение на страницах</li>
                        </ul>
                    </div>
                    <div class="data-box reveal">
                        <h3><i data-lucide="database"></i> Персонализация</h3>
                        <ul>
                            <li>Имя пользователя / логин</li>
                            <li>E-mail и номер телефона</li>
                            <li>Данные о выбранных AI-инструментах</li>
                        </ul>
                    </div>
                </div>

                <h2 class="reveal">Цели обработки персональных данных</h2>
                <ul class="legal-list reveal">
                    <li>Предоставление доступа к передовой инфраструктуре разработки ботов.</li>
                    <li>Персонализация ответов AI-ассистентов под ваши задачи.</li>
                    <li>Информирование о новых стратегиях роста и AI-трендах.</li>
                    <li>Обеспечение экспертной поддержки на всех этапах сотрудничества.</li>
                </ul>

                <h2 class="reveal">Использование Cookies</h2>
                <p class="reveal">
                    Файлы cookie позволяют нам анализировать трафик и сохранять ваши предпочтения (регион Франция), чтобы сделать использование <strong><?= $fullDomain ?></strong> максимально эффективным. Вы можете управлять ими в настройках вашего браузера.
                </p>

                <div class="rights-block reveal">
                    <h2>Ваши права</h2>
                    <p>
                        Если вы хотите отредактировать свои данные или отозвать согласие на их обработку платформой <strong><?= $domainTitle ?></strong>, свяжитесь с нами:
                    </p>
                    <a href="mailto:hello@<?= $fullDomain ?>" class="contact-btn">hello@<?= $fullDomain ?></a>
                </div>
            </div>
        </div>
    </section>
</main>


    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__col">
                    <a href="/" class="logo logo--footer">
                        <span class="logo__text"><?= $domainTitle ?></span>
                    </a>
                    <p class="footer__description">
                        Передовая цифровая инфраструктура для автоматизации вашего бизнеса через AI и чат-ботов.
                    </p>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Навигация</h4>
                    <ul class="footer__links">
                        <li><a href="./#hero">Главная</a></li>
                        <li><a href="./#services">Решения</a></li>
                        <li><a href="./#process">Процесс</a></li>
                        <li><a href="./#ai-tech">Технологии</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Документы</h4>
                    <ul class="footer__links">
                        <li><a href="./privacy.php">Privacy Policy</a></li>
                        <li><a href="./cookies.php">Cookie Policy</a></li>
                        <li><a href="./terms.php">Terms of Service</a></li>
                        <li><a href="./return.php">Return Policy</a></li>
                        <li><a href="./disclaimer.php">Disclaimer</a></li>
                        <li><a href="./contact.php">Contact Us</a></li>
                        <li><a href="./personal-data-policy.php">Data Policy</a></li>
                    </ul>
                </div>

                <div class="footer__col">
                    <h4 class="footer__title">Контакты</h4>
                    <ul class="footer__contact">
                        <li>
                            <i data-lucide="phone"></i>
                            <a href="tel:+33189480534">+33 1 89 48 05 34</a>
                        </li>
                        <li>
                            <i data-lucide="mail"></i>
                            <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>
                        </li>
                        <li>
                            <i data-lucide="map-pin"></i>
                            <span>15 Rue de la Paix, 75002 Paris, France</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="footer__bottom">
                <p>&copy; 2026 <?= $fullDomain ?>. Все права защищены. Предложение активно в странах ЕС.</p>
            </div>
        </div>
    </footer>
    <div id="cookie-popup" class="cookie-popup">
        <div class="cookie-popup__content">
            <div class="cookie-popup__icon">
                <i data-lucide="cookie"></i>
            </div>
            <p class="cookie-popup__text">
                Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie политике</a>.
            </p>
            <button id="accept-cookies" class="btn btn--primary btn--sm">Принять</button>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>