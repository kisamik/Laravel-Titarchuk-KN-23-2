<x-layout title="Вхід">
    <div class="card bg-base-100 shadow max-w-md mx-auto">
        <form method="POST" action="{{ route('login') }}" class="card-body">
            @csrf
            <h1 class="text-2xl font-bold">Вхід</h1>
            <x-field label="Email" name="email"><input type="email" name="email" class="input w-full" value="{{ old('email') }}" autofocus></x-field>
            <x-field label="Пароль" name="password"><input type="password" name="password" class="input w-full"></x-field>
            <label class="label mt-2"><input type="checkbox" name="remember" class="toggle toggle-sm toggle-primary"> Запам'ятати мене</label>
            <button class="btn btn-primary mt-4">Увійти</button>
            <p class="text-sm text-center">Немає акаунта? <a href="{{ route('register') }}" class="link">Зареєструватися</a></p>
        </form>
    </div>
</x-layout>
