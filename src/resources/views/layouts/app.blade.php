<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>coachtech-flea-market</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/common.css') }}" />
    @yield('css')
</head>
<body>

    <header class="header">
        <div class="header__inner">
            <a class="header__logo" href="/">
                <img src="{{ asset('images/Toppage Header Icon from estra via Slack.png')}}" alt="COACHTECH">
            </a>
            <form class="header-search" action="{{ route('items.index') }}" method="GET">
                @if (request('tab') === 'mylist')
                    <input type="hidden" name="tab" value="mylist">
                @endif


                <input class="header-search__input"
                    type="text"
                    name="keyword"
                    value="{{ request('keyword') }}"
                    placeholder="なにをお探しですか？">
            </form>
            <nav class="header-nav">
                @auth
                    <form class="header-nav__logout" action="/logout" method="POST">
                        @csrf
                        <button class="header-nav__button" type="submit">
                            ログアウト
                        </button>
                    </form>
                @endauth
                @guest
                    <a class="header-nav__link" href="/login">ログイン</a>
                @endguest
                <a class="header-nav__link" href="/mypage">
                    マイページ
                </a>
                <a class="header-nav__sell" href="/sell">
                    出品
                </a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

</body>
</html>