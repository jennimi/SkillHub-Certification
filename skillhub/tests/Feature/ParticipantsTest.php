<?php

use App\Models\User;
use App\Models\Participant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\{actingAs, get, post, put, delete};

uses(RefreshDatabase::class);

it('can create a new participant', function () {
    $user = User::factory()->create();

    $data = [
        'name'    => 'Test Participant',
        'email'   => 'participant@example.com',
        'phone'   => '08123456789',
        'address' => 'Test Street',
    ];

    actingAs($user)
        ->post(route('participants.store'), $data)
        ->assertRedirect(route('participants.index'));

    expect(Participant::where('email', 'participant@example.com')->exists())->toBeTrue();
});

it('can list all participants', function () {
    $user = User::factory()->create();
    Participant::factory()->count(3)->create();

    $response = actingAs($user)->get(route('participants.index'));

    $response
        ->assertStatus(200)
        ->assertSee('Daftar Peserta');
});

it('can show a single participant detail', function () {
    $user = User::factory()->create();
    $participant = Participant::factory()->create([
        'name' => 'Detail Participant',
    ]);

    $response = actingAs($user)->get(route('participants.show', $participant));

    $response
        ->assertStatus(200)
        ->assertSee('Detail Participant');
});

it('can update a participant', function () {
    $user = User::factory()->create();
    $participant = Participant::factory()->create([
        'name'  => 'Old Name',
        'email' => 'old@example.com',
    ]);

    $data = [
        'name'    => 'Updated Name',
        'email'   => 'updated@example.com',
        'phone'   => '0811111111',
        'address' => 'Updated address',
    ];

    actingAs($user)
        ->put(route('participants.update', $participant), $data)
        ->assertRedirect(route('participants.show', $participant));

    $participant->refresh();

    expect($participant->name)->toBe('Updated Name');
    expect($participant->email)->toBe('updated@example.com');
});

it('can delete a participant', function () {
    $user = User::factory()->create();
    $participant = Participant::factory()->create();

    actingAs($user)
        ->delete(route('participants.destroy', $participant))
        ->assertRedirect(route('participants.index'));

    expect(Participant::find($participant->id))->toBeNull();
});
