@props(['title' => null, 'wide' => false])
<!DOCTYPE html>
<html lang="uk" data-theme="cupcake">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' — ' : '' }}Записник</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @vite(['resources/scss/reset.scss', 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-200 flex flex-col">
    <header class="navbar bg-primary text-primary-content px-4 shadow">
        <div class="navbar-start">
            <div class="dropdown lg:hidden">
                <label tabindex="0" class="btn btn-ghost">☰</label>
                <ul tabindex="0" class="menu dropdown-content bg-base-100 text-base-content rounded-box w-52 shadow z-10">
                    <x-menu-items />
                </ul>
            </div>
            <a href="{{ route('home') }}" class="text-xl font-bold px-2">🗒️ Записник</a>
        </div>
        <nav class="navbar-center hidden lg:flex">
            <ul class="menu menu-horizontal px-1"><x-menu-items /></ul>
        </nav>
        <div class="navbar-end gap-2">
            <select class="select select-sm text-base-content w-28" data-theme-switcher aria-label="Тема">
                @foreach (['cupcake' => 'Світла', 'dracula' => 'Темна', 'emerald' => 'Смарагд', 'retro' => 'Ретро'] as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
            @auth
                <div class="dropdown dropdown-end">
                    <label tabindex="0" class="btn btn-ghost btn-sm">
                        {{ auth()->user()->name }}
                        @if ($count = auth()->user()->unreadNotifications()->count())
                            <span class="badge badge-secondary badge-sm">{{ $count }}</span>
                        @endif
                    </label>
                    <ul tabindex="0" class="menu dropdown-content bg-base-100 text-base-content rounded-box w-52 shadow z-10">
                        <li><a href="{{ route('notifications') }}">Сповіщення</a></li>
                        @can('view-admin')<li><a href="{{ route('admin') }}">Адмін-панель</a></li>@endcan
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf @method('DELETE')
                                <button>Вийти</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth
            @guest
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Увійти</a>
                <a href="{{ route('register') }}" class="btn btn-secondary btn-sm">Реєстрація</a>
            @endguest
        </div>
    </header>

    <main {{ $attributes->class(['w-full mx-auto p-4 md:p-8 flex-1', 'max-w-6xl' => $wide, 'max-w-3xl' => ! $wide]) }}>
        @session('status')
            <div role="alert" class="alert alert-info mb-6 shadow-sm"><span>{{ $value }}</span></div>
        @endsession
        {{ $slot }}
    </main>

    <footer class="text-center text-sm opacity-60 py-4">Записник · Тітарчук О.С., КН-23-2 · {{ now()->year }}</footer>
</body>
</html>
