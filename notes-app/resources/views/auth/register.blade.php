<x-layout title="Реєстрація">
    <div class="card bg-base-100 shadow max-w-md mx-auto">
        <form method="POST" action="{{ route('register') }}" class="card-body">
            @csrf
            <h1 class="text-2xl font-bold">Реєстрація</h1>
            <x-field label="Ім'я" name="name"><input name="name" class="input w-full" value="{{ old('name') }}" autofocus></x-field>
            <x-field label="Email" name="email"><input type="email" name="email" class="input w-full" value="{{ old('email') }}"></x-field>
            <x-field label="Пароль (мін. 8 символів, літери й цифри)" name="password"><input type="password" name="password" class="input w-full"></x-field>
            <x-field label="Повторіть пароль" name="password_confirmation"><input type="password" name="password_confirmation" class="input w-full"></x-field>
            <button class="btn btn-primary mt-4">Створити акаунт</button>
            <p class="text-sm text-center">Вже зареєстровані? <a href="{{ route('login') }}" class="link">Увійти</a></p>
        </form>
    </div>
</x-layout>
