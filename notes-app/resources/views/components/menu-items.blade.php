<li><a href="{{ route('about') }}" @class(['active' => request()->routeIs('about')])>Про застосунок</a></li>
<li><a href="{{ route('contacts') }}" @class(['active' => request()->routeIs('contacts')])>Контакти</a></li>
<li><a href="{{ route('drafts') }}" @class(['active' => request()->routeIs('drafts')])>Чернетки</a></li>
@auth
    <li><a href="{{ route('notes.index') }}" @class(['active' => request()->routeIs('notes.*')])>Мої нотатки</a></li>
@endauth
