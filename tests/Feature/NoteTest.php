<?php

use App\Models\Note;
use App\Models\User;

test('guests are redirected to login when accessing notes', function () {
    $this->get(route('notes.index'))->assertRedirect(route('login'));
});

test('authenticated users can view their notes', function () {
    $user = User::factory()->create();
    $notes = Note::factory()->count(3)->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->get(route('notes.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('notes/Index')
            ->has('notes', 3)
        );
});

test('authenticated users can view create note page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('notes.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('notes/Create'));
});

test('authenticated users can create a note', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('notes.store'), [
            'title' => 'My Test Note',
            'content' => 'This is the content of my test note.',
        ])
        ->assertRedirect(route('notes.index'));

    $this->assertDatabaseHas('notes', [
        'user_id' => $user->id,
        'title' => 'My Test Note',
        'content' => 'This is the content of my test note.',
    ]);
});

test('note creation requires a title', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('notes.store'), [
            'title' => '',
            'content' => 'Some content',
        ])
        ->assertSessionHasErrors('title');
});

test('authenticated users can view their own note', function () {
    $user = User::factory()->create();
    $note = Note::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->get(route('notes.show', $note))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('notes/Show')
            ->has('note')
        );
});

test('users cannot view notes belonging to other users', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $note = Note::factory()->create(['user_id' => $otherUser->id]);

    $this->actingAs($user)
        ->get(route('notes.show', $note))
        ->assertForbidden();
});

test('authenticated users can view edit page for their note', function () {
    $user = User::factory()->create();
    $note = Note::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->get(route('notes.edit', $note))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('notes/Edit')
            ->has('note')
        );
});

test('authenticated users can update their note', function () {
    $user = User::factory()->create();
    $note = Note::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->patch(route('notes.update', $note), [
            'title' => 'Updated Title',
            'content' => 'Updated content.',
        ])
        ->assertRedirect(route('notes.show', $note));

    $this->assertDatabaseHas('notes', [
        'id' => $note->id,
        'title' => 'Updated Title',
        'content' => 'Updated content.',
    ]);
});

test('users cannot update notes belonging to other users', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $note = Note::factory()->create(['user_id' => $otherUser->id]);

    $this->actingAs($user)
        ->patch(route('notes.update', $note), [
            'title' => 'Hacked Title',
        ])
        ->assertForbidden();
});

test('authenticated users can delete their note', function () {
    $user = User::factory()->create();
    $note = Note::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->delete(route('notes.destroy', $note))
        ->assertRedirect(route('notes.index'));

    $this->assertDatabaseMissing('notes', ['id' => $note->id]);
});

test('users cannot delete notes belonging to other users', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $note = Note::factory()->create(['user_id' => $otherUser->id]);

    $this->actingAs($user)
        ->delete(route('notes.destroy', $note))
        ->assertForbidden();

    $this->assertDatabaseHas('notes', ['id' => $note->id]);
});
