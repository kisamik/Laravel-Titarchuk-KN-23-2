<x-layout title="Редагування">
    <form method="POST" action="{{ route('notes.update', $note) }}" class="card bg-base-100 shadow">
        <div class="card-body">
            @csrf @method('PUT')
            <h1 class="text-2xl font-bold">Редагування нотатки</h1>
            @include('notes.form')
            <div class="card-actions justify-end mt-4">
                <a href="{{ route('notes.show', $note) }}" class="btn btn-ghost">Скасувати</a>
                <button class="btn btn-primary">Зберегти зміни</button>
            </div>
        </div>
    </form>
</x-layout>
