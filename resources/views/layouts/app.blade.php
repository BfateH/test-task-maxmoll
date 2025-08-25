<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>
    <meta name="description" content="@yield('description', '')">
    <meta name="keywords" content="@yield('keywords', '')">

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div id="app">
        <div class="container-fluid mx-0 px-0">
            <div class="py-2 px-4 d-flex align-items-center justify-content-between top-menu">
                <div class="d-flex align-items-center">
                    <a class="navbar-brand" href="{{ route('home') }}">Мой Сайт</a>
                    <div class="d-flex align-items-center mr-3">
                        <svg class="mr-2" width="16px" height="16px" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.37892 10.2236L8 16L12.6211 10.2236C13.5137 9.10788 14 7.72154 14 6.29266V6C14 2.68629 11.3137 0 8 0C4.68629 0 2 2.68629 2 6V6.29266C2 7.72154 2.4863 9.10788 3.37892 10.2236ZM8 8C9.10457 8 10 7.10457 10 6C10 4.89543 9.10457 4 8 4C6.89543 4 6 4.89543 6 6C6 7.10457 6.89543 8 8 8Z" fill="#000000"/>
                        </svg>
                        <span>Москва, Кремль</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <svg class="mr-2" width="16px" height="16px" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 5V1H7V5L4.5 7.5L8.5 11.5L11 9H15V15H11C5.47715 15 1 10.5228 1 5Z" fill="#000000"/>
                        </svg>
                        <a href="tel:8800999001">8800999001</a>
                    </div>
                </div>
                <div>
                    <svg width="18px" height="18px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6.29977 5H21L19 12H7.37671M20 16H8L6 3H3M9 20C9 20.5523 8.55228 21 8 21C7.44772 21 7 20.5523 7 20C7 19.4477 7.44772 19 8 19C8.55228 19 9 19.4477 9 20ZM20 20C20 20.5523 19.5523 21 19 21C18.4477 21 18 20.5523 18 20C18 19.4477 18.4477 19 19 19C19.5523 19 20 19.4477 20 20Z" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>

            <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Переключить навигацию">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">Главная</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Каталог
                            </a>
                            <div class="dropdown-menu" aria-labelledby="servicesDropdown">
                                @foreach($header_categories as $header_category)
                                    <a class="dropdown-item" href="/catalog/{{ $header_category->slug }}">{{ $header_category->name }}</a>
                                @endforeach
                            </div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('about') }}">О нас</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
        <div class="container">
            <main class="py-4">
                @yield('content')
            </main>
        </div>
    </div>

    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="successModalLabel">Ура!</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Товар успешно добавлен в корзину!
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">Продолжить покупки</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Стили для открытия dropdown по наведению на десктопе */
        @media (min-width: 992px) {
            .dropdown:hover > .dropdown-menu {
                display: block;
                margin-top: 0;
            }

            /* Плавная анимация для dropdown */
            .dropdown-menu {
                transition: all 0.3s ease;
                opacity: 0;
                display: block;
                visibility: hidden;
            }

            .dropdown:hover > .dropdown-menu {
                opacity: 1;
                visibility: visible;
                transform: translateY(7px);
            }

            /* Стили для неактивной ссылки "Услуги" */
            .nav-link.disabled {
                pointer-events: none;
                cursor: default;
            }
        }

        /* На мобильных устройствах отключаем hover-эффекты */
        @media (max-width: 991.98px) {
            .dropdown:hover > .dropdown-menu {
                display: none;
            }

            .dropdown.show > .dropdown-menu {
                display: block;
            }

            /* Восстанавливаем стандартное поведение Bootstrap */
            .dropdown-menu {
                opacity: 1;
                visibility: visible;
                transform: none;
                transition: none;
            }
        }

        @media (max-width: 640px) {
            .top-menu > div {
                flex-direction: column !important;
                justify-content: center !important;
                align-items: flex-start !important;
            }
        }

    </style>
</body>
</html>
