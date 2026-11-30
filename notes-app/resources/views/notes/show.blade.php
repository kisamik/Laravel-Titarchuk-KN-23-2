<x-layout :title="$note->title">
    <div class="breadcrumbs text-sm mb-2"><ul><li><a href="{{ route('notes.index') }}">Мої нотатки</a></li><li>{{ $note->title }}</li></ul></div>
    <article class="card bg-base-100 shadow note-card note-{{ $note->priority }}">
        <div class="card-body">
            <div class="flex flex-wrap items-center gap-2">
                <h1 class="text-3xl font-bold mr-2">@if ($note->is_pinned)📌 @endif{{ $note->title }}</h1>
                <x-priority-badge :note="$note" class="badge-md" />
                @if ($note->deadline)
                    <span @class(['badge badge-outline', 'badge-error' => $note->isOverdue()])>до {{ $note->deadline->format('d.m.Y') }}</span>
                @endif
            </div>
            <p class="whitespace-pre-line text-lg mt-4">{{ $note->content }}</p>
            <p class="text-xs opacity-60 mt-4">Створено {{ $note->created_at->format('d.m.Y о H:i') }} · оновлено {{ $note->updated_at->diffForHumans() }}</p>
            <div class="card-actions justify-end">
                @can('update', $note)<a href="{{ route('notes.edit', $note) }}" class="btn btn-outline btn-sm">Редагувати</a>@endcan
                @can('delete', $note)
                    <form method="POST" action="{{ route('notes.destroy', $note) }}" onsubmit="return confirm('Видалити нотатку?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-error btn-sm">Видалити</button>
                    </form>
                @endcan
            </div>
        </div>
    </article>
</x-layout>
