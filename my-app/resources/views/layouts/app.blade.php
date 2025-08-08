<!DOCTYPE html>
<html>

<head>
    <title>@yield('title')</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    {{-- Flowbite --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <header style="background-color: #1b72c9;" class=" p-4">
        <nav class="container mx-auto flex items-center justify-between">
            <a href="{{route('posts.index')}}" class="text-white text-lg font-bold">
                <h1>インスタグラム風アプリ</h1>
            </a>
            <div class="flex items-center space-x-4">
                @auth('web','admin')
                <span class="text-white">{{ Auth::user()->name }}</span>
                <a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="text-white">ログアウト</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                @else
                <a href="{{ route('login') }}" class="text-white">ログイン</a>
                <a href="{{ route('register') }}" class="text-white">新規登録</a>
                @endauth
            </div>
        </nav>
    </header>
    
    <div class="content">
        @yield('content')
    </div>
    <footer style="background-color: #1b72c9;" class="text-center p-2 text-white font-bold">
        <p>© 2023 インスタグラム風アプリ</p>
    </footer>
</body>
<script>
    (function() {
    const swiper = new Swiper('.swiper', {
        // Optional parameters
        direction: 'horizontal',
        loop: true,

        // If we need pagination
        pagination: {
            el: '.swiper-pagination',
        },

        // Navigation arrows
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },

        // And if we need scrollbar
        scrollbar: {
            el: '.swiper-scrollbar',
        },
    });
})();
</script>
</html>