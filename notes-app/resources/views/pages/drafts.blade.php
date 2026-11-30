<x-layout title="Чернетки">
    <h1 class="text-3xl font-bold mb-2">Чернетки</h1>
    <p class="opacity-70 mb-6">Швидкі записи зберігаються лише в сесії й зникнуть після виходу з браузера.</p>
    <form method="POST" action="{{ route('drafts.store') }}" class="join w-full mb-2">
        @csrf
        <input name="text" class="input join-item w-full" placeholder="Що потрібно запам'ятати?" value="{{ old('text') }}">
        <button class="btn btn-primary join-item">Зберегти</button>
    </form>
    @error('text')<p class="text-error text-sm">{{ $message }}</p>@enderror

    <ul class="list bg-base-100 rounded-box shadow mt-4">
        @forelse ($drafts as $draft)
            <li class="list-row"><span class="opacity-50">{{ $draft['at'] }}</span><span>{{ $draft['text'] }}</span></li>
        @empty
            <li class="list-row opacity-60">Поки що порожньо.</li>
        @endforelse
    </ul>
    @if ($drafts)
        <form method="POST" action="{{ route('drafts.clear') }}" class="mt-3">@csrf @method('DELETE')<button class="btn btn-ghost btn-sm">Очистити</button></form>
    @endif
</x-layout>
