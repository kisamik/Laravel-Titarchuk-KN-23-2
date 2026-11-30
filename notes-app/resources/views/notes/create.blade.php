<x-layout title="Нова нотатка">
    <form method="POST" action="{{ route('notes.store') }}" class="card bg-base-100 shadow">
        <div class="card-body">
            @csrf
            <h1 class="text-2xl font-bold">Нова нотатка</h1>
            @include('notes.form')
            <div class="card-actions justify-end mt-4">
                <a href="{{ route('notes.index') }}" class="btn btn-ghost">Скасувати</a>
                <button class="btn btn-primary">Створити</button>
            </div>
        </div>
    </form>
</x-layout>
