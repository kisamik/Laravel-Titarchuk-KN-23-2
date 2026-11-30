<?php

use App\Models\Note;
use App\Models\User;
use App\Notifications\NotePublished;
use Illuminate\Support\Facades\Notification;

test('guests are redirected to the login page', function () {
    $this->get(route('notes.index'))->assertRedirect(route('login'));
});

test('a user can register and lands on the notes page', function () {
    $this->post('/register', [
        'name' => 'Olena',
        'email' => 'olena@example.com',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ])->assertRedirect(route('notes.index'));

    $this->assertAuthenticated();
});

test('a note is created for the current user and a notification is sent', function () {
    Notification::fake();
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('notes.store'), [
        'title' => 'Exam',
        'content' => 'Repeat lectures',
        'priority' => 'high',
        'is_pinned' => '1',
    ])->assertRedirect(route('notes.index'));

    expect($user->notes()->first())
        ->title->toBe('Exam')
        ->is_pinned->toBeTrue();
    Notification::assertSentTo($user, NotePublished::class);
});

test('invalid data returns validation errors', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('notes.store'), ['title' => '', 'priority' => 'urgent', 'deadline' => '2000-01-01'])
        ->assertSessionHasErrors(['title', 'content', 'priority', 'deadline']);
});

test('another user\'s note is not found', function () {
    $note = Note::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get(route('notes.edit', $note))
        ->assertNotFound();
});

test('search filters notes by title', function () {
    $user = User::factory()->create();
    Note::factory()->for($user, 'owner')->create(['title' => 'Laravel homework']);
    Note::factory()->for($user, 'owner')->create(['title' => 'Groceries']);

    $this->actingAs($user)->get(route('notes.index', ['q' => 'Laravel']))
        ->assertSee('Laravel homework')
        ->assertDontSee('Groceries');
});

test('the admin page is available only to admins', function () {
    config(['notes.admins' => ['boss@example.com']]);

    $this->actingAs(User::factory()->create())->get('/admin')->assertNotFound();
    $this->actingAs(User::factory()->create(['email' => 'boss@example.com']))->get('/admin')->assertOk();
});

test('api returns json resource with status 201', function () {
    $user = User::factory()->create(['password' => 'secret123']);

    $this->withBasicAuth($user->email, 'secret123')
        ->postJson('/api/notes', ['title' => 'API note', 'content' => 'from curl', 'priority' => 'low'])
        ->assertCreated()
        ->assertJsonPath('data.title', 'API note')
        ->assertJsonPath('data.pinned', false);
});
