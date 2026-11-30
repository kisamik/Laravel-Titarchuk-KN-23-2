<x-layout title="Адмін-панель" wide>
    <h1 class="text-3xl font-bold mb-6">Адмін-панель</h1>
    <div class="stats stats-vertical sm:stats-horizontal shadow mb-6 w-full">
        <div class="stat"><div class="stat-title">Користувачів</div><div class="stat-value">{{ $users->count() }}</div></div>
        @foreach (config('notes.priorities') as $value => $label)
            <div class="stat"><div class="stat-title">{{ $label }} пріоритет</div><div class="stat-value">{{ $stats[$value] ?? 0 }}</div></div>
        @endforeach
    </div>
    <div class="overflow-x-auto bg-base-100 rounded-box shadow">
        <table class="table table-zebra">
            <thead><tr><th>#</th><th>Ім'я</th><th>Email</th><th>Нотаток</th><th>Зареєстровано</th></tr></thead>
            <tbody>
            @foreach ($users as $user)
                <tr><td>{{ $user->id }}</td><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->notes_count }}</td><td>{{ $user->created_at->format('d.m.Y') }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
