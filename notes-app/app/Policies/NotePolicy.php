<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class NotePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Note $note): Response
    {
        return $note->owner->is($user) ? Response::allow() : Response::denyAsNotFound();
    }

    public function create(User $user): Response
    {
        // обмеження: не більше 100 нотаток на користувача
        return $user->notes()->count() < 100
            ? Response::allow()
            : Response::deny('Досягнуто ліміту в 100 нотаток.');
    }

    public function update(User $user, Note $note): Response
    {
        return $this->view($user, $note);
    }

    public function delete(User $user, Note $note): Response
    {
        return $this->view($user, $note);
    }
}
