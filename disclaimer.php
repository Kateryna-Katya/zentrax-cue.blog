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
            <span class="section-tag reveal">Risk Disclosure</span>
            <div class="legal-header reveal">
                <div class="warning-icon-wrapper">
                    <i data-lucide="alert-triangle" class="warning-icon"></i>
                </div>
                <h1>Отказ от <span class="text-gradient">ответственности</span></h1>
            </div>

            <div class="legal-content">
                <div class="legal-block reveal">
                    <p>
                        <strong>Общая информация:</strong> Все материалы, статьи и кейсы,
                        опубликованные на сайте <strong><?= $domainTitle ?></strong>, носят исключительно
                        информационно-ознакомительный характер. Они не являются и не должны
                        рассматриваться как профессиональный юридический совет по защите данных, 
                        окончательная техническая спецификация или публичная оферта. Мы делимся опытом внедрения 
                        AI-инструментов для реальных задач.
                    </p>
                </div>

                <div class="legal-block reveal">
                    <p>
                        <strong>Отсутствие гарантий:</strong> Команда <strong><?= $domainTitle ?></strong> не дает 100% гарантий
                        относительно точности ответов AI-моделей или полной безошибочности кода ботов. 
                        Любые упоминания о том, что это «технология для пассивного дохода» или «стратегия роста», 
                        базируются на текущих рыночных данных и не гарантируют идентичных результатов для каждого проекта. 
                        Ваша передовая цифровая инфраструктура требует индивидуальной настройки.
                    </p>
                </div>

                <div class="legal-block reveal">
                    <p>
                        <strong>Ограничение ответственности:</strong> Администрация <strong><?= $fullDomain ?></strong> 
                        не несет ответственности за любые прямые или косвенные убытки, возникшие в результате использования 
                        наших методологий автоматизации. Вся ответственность за интеграцию AI-решений в ваш бизнес 
                        лежит исключительно на пользователе. Мы предоставляем инновационную технологию, но не контролируем 
                        финальную реализацию на стороне клиента.
                    </p>
                </div>

                <div class="legal-block risk-warning reveal">
                    <p>
                        <strong>Предупреждение о рисках:</strong> Внедрение AI-ассистентов и автоматизация процессов 
                        сопряжены с технологическими рисками и изменениями в алгоритмах сторонних платформ (OpenAI, Anthropic и др.). 
                        Перед запуском масштабных проектов в Европе мы настоятельно рекомендуем провести 
                        собственное тестирование системы безопасности.
                    </p>
                </div>

                <div class="legal-block agreement reveal">
                    <p>
                        <strong>Подтверждение пользователя:</strong> Продолжая использовать
                        ресурс <strong><?= $domainTitle ?></strong>, вы подтверждаете, что действуете по собственной воле, 
                        осознаете специфику работы нейросетей и полностью принимаете условия данного дисклеймера. 
                        Доступ к платформе открыт для лиц старше 18 лет.
                    </p>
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