<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Models\Note;
use App\Notifications\NotePublished;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class NoteController extends Controller
{
    /** Список нотаток поточного користувача з пошуком і фільтром за пріоритетом. */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Note::class);

        $notes = $request->user()->notes()
            ->search($request->query('q'))
            ->when($request->query('priority'), fn ($q, $p) => $q->where('priority', $p))
            ->orderByDesc('is_pinned')
            ->orderByRaw('deadline is null, deadline')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        Gate::authorize('create', Note::class);

        return view('notes.create', ['note' => new Note(['priority' => 'medium'])]);
    }

    public function store(StoreNoteRequest $request)
    {
        Gate::authorize('create', Note::class);

        $note = $request->user()->notes()->create($request->validated());

        $request->user()->notify(new NotePublished($note));

        return to_route('notes.index')->with('status', 'Нотатку «'.$note->title.'» створено.');
    }

    public function show(Note $note)
    {
        Gate::authorize('view', $note);

        return view('notes.show', compact('note'));
    }

    public function edit(Note $note)
    {
        Gate::authorize('update', $note);

        return view('notes.edit', compact('note'));
    }

    public function update(UpdateNoteRequest $request, Note $note)
    {
        Gate::authorize('update', $note);

        $note->update($request->validated());

        return to_route('notes.show', $note)->with('status', 'Зміни збережено.');
    }

    public function destroy(Note $note)
    {
        Gate::authorize('delete', $note);

        $note->delete();

        return to_route('notes.index')->with('status', 'Нотатку видалено.');
    }
}
