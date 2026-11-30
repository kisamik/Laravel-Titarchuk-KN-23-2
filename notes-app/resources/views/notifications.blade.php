<x-layout title="Сповіщення">
    <h1 class="text-3xl font-bold mb-6">Сповіщення</h1>
    <ul class="timeline timeline-vertical timeline-compact">
        @forelse ($notifications as $notification)
            <li>
                <div class="timeline-middle">🔔</div>
                <div class="timeline-end timeline-box">
                    Створено нотатку <b>«{{ $notification->data['title'] }}»</b>
                    <div class="text-xs opacity-60">{{ $notification->created_at->format('d.m.Y H:i') }}{{ $notification->read_at ? '' : ' · нове' }}</div>
                </div>
                <hr>
            </li>
        @empty
            <li class="opacity-60">Сповіщень немає. Вони з'являються після створення нотатки, коли працює воркер черги.</li>
        @endforelse
    </ul>
</x-layout>
