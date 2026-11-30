<x-layout wide>
    <section class="hero min-h-[60vh] rounded-box bg-base-100 shadow">
        <div class="hero-content flex-col lg:flex-row gap-10">
            <div class="text-7xl">🗒️</div>
            <div>
                <h1 class="text-5xl font-bold">Notes App</h1>
                <p class="py-4 text-lg">«Записник» — застосунок для нотаток з пріоритетами, дедлайнами та закріпленням важливих записів.</p>
                @auth
                    <a href="{{ route('notes.index') }}" class="btn btn-primary">Відкрити нотатки</a>
                    <a href="{{ route('notes.create') }}" class="btn btn-outline">Нова нотатка</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary">Почати</a>
                    <a href="{{ route('login') }}" class="btn btn-outline">У мене вже є акаунт</a>
                @endauth
            </div>
        </div>
    </section>
</x-layout>
