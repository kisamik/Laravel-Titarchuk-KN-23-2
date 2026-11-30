<x-layout title="Про застосунок">
    <article class="prose max-w-none bg-base-100 rounded-box shadow p-8">
        <h1 class="text-3xl font-bold mb-4">Про застосунок</h1>
        <p>«Записник» створено в межах курсу «Розробка веб-додатків на основі фреймворку Laravel» (Laravel {{ $version }}).</p>
        <div class="grid sm:grid-cols-2 gap-4 mt-6">
            @foreach (['Нотатки' => 'CRUD з пріоритетом, дедлайном і закріпленням', 'Безпека' => 'реєстрація, вхід, Gate та Policy', 'API' => 'JSON-ендпоінти з HTTP Basic', 'Сповіщення' => 'лист і запис у базі через чергу'] as $name => $text)
                <div class="card bg-base-200"><div class="card-body p-4"><h2 class="card-title text-base">{{ $name }}</h2><p class="text-sm">{{ $text }}</p></div></div>
            @endforeach
        </div>
    </article>
</x-layout>
