<x-layout title="Мої нотатки" wide>
    <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-3xl font-bold">Мої нотатки</h1>
            <p class="opacity-70">Усього: {{ $notes->total() }}</p>
        </div>
        <form method="GET" class="join">
            <input name="q" value="{{ request('q') }}" class="input join-item w-44" placeholder="Пошук...">
            <select name="priority" class="select join-item w-44">
                <option value="">Усі пріоритети</option>
                @foreach (config('notes.priorities') as $value => $label)
                    <option value="{{ $value }}" @selected(request('priority') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn join-item">Знайти</button>
        </form>
        @can('create', App\Models\Note::class)
            <a href="{{ route('notes.create') }}" class="btn btn-primary">＋ Нова нотатка</a>
        @endcan
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse ($notes as $note)
            <article class="card bg-base-100 shadow-sm note-card note-{{ $note->priority }}">
                <div class="card-body p-5">
                    <div class="flex justify-between items-start gap-2">
                        <h2 class="card-title text-lg">
                            @if ($note->is_pinned)<span title="Закріплено">📌</span>@endif
                            <a href="{{ route('notes.show', $note) }}" class="link-hover">{{ $note->title }}</a>
                        </h2>
                        <x-priority-badge :note="$note" />
                    </div>
                    <p class="text-sm opacity-80">{{ Str::limit($note->content, 110) }}</p>
                    <div class="flex justify-between items-center text-xs mt-2">
                        @if ($note->deadline)
                            <span @class(['badge badge-outline badge-sm', 'badge-error' => $note->isOverdue()])>
                                ⏰ {{ $note->deadline->format('d.m.Y') }}{{ $note->isOverdue() ? ' — прострочено' : '' }}
                            </span>
                        @else
                            <span class="opacity-50">без дедлайну</span>
                        @endif
                        @can('update', $note)
                            <a href="{{ route('notes.edit', $note) }}" class="btn btn-ghost btn-xs">✏️ Змінити</a>
                        @endcan
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full text-center py-16 bg-base-100 rounded-box">
                <p class="text-lg mb-4">Нотаток не знайдено.</p>
                <a href="{{ route('notes.create') }}" class="btn btn-primary btn-sm">Створити першу</a>
            </div>
        @endforelse
    </div>
    <div class="mt-6">{{ $notes->links() }}</div>
</x-layout>
