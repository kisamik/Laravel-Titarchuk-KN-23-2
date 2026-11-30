<x-layout title="Контакти">
    <div class="card bg-base-100 shadow">
        <div class="card-body">
            <h1 class="card-title text-3xl">Контакти</h1>
            <p>Розробниця: <b>Тітарчук Олександра</b>, група КН-23-2, КНУБА.</p>
            <p>Email: <a class="link link-primary" href="mailto:titarchuk@example.com">titarchuk@example.com</a></p>
            <p class="text-sm opacity-70">Привітання з параметром запиту: {{ request('name') ? 'Привіт, '.request('name').'!' : 'додайте ?name=Ваше_ім\'я до адреси.' }}</p>
        </div>
    </div>
</x-layout>
