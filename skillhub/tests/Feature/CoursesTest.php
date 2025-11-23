<?php

use App\Models\User;
use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\{actingAs, get, post, put, delete};

uses(RefreshDatabase::class);

it('can create a new course', function () {
    $user = User::factory()->create();

    $data = [
        'name'        => 'Test Course',
        'instructor'  => 'Test Instructor',
        'description' => 'This is a test course.',
    ];

    actingAs($user)
        ->post(route('courses.store'), $data)
        ->assertRedirect(route('courses.index'));

    expect(Course::where('name', 'Test Course')->exists())->toBeTrue();
});

it('can list all courses', function () {
    $user = User::factory()->create();
    Course::factory()->count(3)->create();

    $response = actingAs($user)->get(route('courses.index'));

    $response
        ->assertStatus(200)
        ->assertSee('Daftar Kelas');
});

it('can show a single course detail', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create([
        'name' => 'Detail Course',
    ]);

    $response = actingAs($user)->get(route('courses.show', $course));

    $response
        ->assertStatus(200)
        ->assertSee('Detail Course');
});

it('can update a course', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create([
        'name' => 'Old Course',
    ]);

    $data = [
        'name'        => 'Updated Course',
        'instructor'  => 'Updated Instructor',
        'description' => 'Updated description.',
    ];

    actingAs($user)
        ->put(route('courses.update', $course), $data)
        ->assertRedirect(route('courses.show', $course));

    $course->refresh();

    expect($course->name)->toBe('Updated Course');
    expect($course->instructor)->toBe('Updated Instructor');
});

it('can delete a course', function () {
    $user = User::factory()->create();
    $course = Course::factory()->create();

    actingAs($user)
        ->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'));

    expect(Course::find($course->id))->toBeNull();
});
