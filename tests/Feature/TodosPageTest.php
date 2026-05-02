<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('guests are redirected from the todos page', function () {
    $this->get(route('todos'))
        ->assertRedirect(route('login'));
});

test('authenticated users can visit the todos page and see mock tasks', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('todos'))
        ->assertOk()
        ->assertSee('Learn Livewire')
        ->assertSee('Build a Todo app');
});

test('a new task can be added via Livewire', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test('pages::todos')
        ->set('newTitle', 'Ship the feature')
        ->call('add')
        ->assertHasNoErrors()
        ->assertSee('Ship the feature');
});

test('a task can be toggled and removed via Livewire', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test('pages::todos')
        ->call('toggle', 1)
        ->assertSet('items.0.completed', true)
        ->call('remove', 2)
        ->assertDontSee('Build a Todo app');
});
