<x-field label="Назва" name="title">
    <input name="title" class="input w-full" maxlength="120" value="{{ old('title', $note->title) }}">
</x-field>
<x-field label="Текст нотатки" name="content">
    <textarea name="content" rows="6" class="textarea w-full">{{ old('content', $note->content) }}</textarea>
</x-field>
<div class="grid sm:grid-cols-2 gap-4">
    <x-field label="Пріоритет" name="priority">
        <select name="priority" class="select w-full">
            @foreach (config('notes.priorities') as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', $note->priority) === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </x-field>
    <x-field label="Дедлайн" name="deadline">
        <input type="date" name="deadline" class="input w-full" value="{{ old('deadline', $note->deadline?->toDateString()) }}">
    </x-field>
</div>
<label class="label mt-3 gap-3">
    <input type="checkbox" name="is_pinned" value="1" class="checkbox checkbox-primary" @checked(old('is_pinned', $note->is_pinned))>
    📌 Закріпити вгорі списку
</label>
