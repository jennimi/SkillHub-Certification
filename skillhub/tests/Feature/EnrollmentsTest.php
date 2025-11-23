<?php

use App\Models\User;
use App\Models\Participant;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use function Pest\Laravel\{actingAs, get, post, delete};

uses(RefreshDatabase::class);

it('can create a new enrollment', function () {
    $user        = User::factory()->create();
    $participant = Participant::factory()->create();
    $course      = Course::factory()->create();

    $data = [
        'participant_id' => $participant->id,
        'course_id'      => $course->id,
    ];

    actingAs($user)
        ->post(route('enrollments.store'), $data)
        ->assertStatus(302); // redirect back

    expect(
        Enrollment::where('participant_id', $participant->id)
            ->where('course_id', $course->id)
            ->exists()
    )->toBeTrue();
});

it('can list all enrollments', function () {
    $user        = User::factory()->create();
    $participant = Participant::factory()->create();
    $course      = Course::factory()->create();

    Enrollment::create([
        'participant_id' => $participant->id,
        'course_id'      => $course->id,
        'enrolled_at'    => now(),
    ]);

    $response = actingAs($user)->get(route('enrollments.index'));

    $response
        ->assertStatus(200)
        ->assertSee($participant->name)
        ->assertSee($course->name);
});

it('can delete an enrollment', function () {
    $user        = User::factory()->create();
    $participant = Participant::factory()->create();
    $course      = Course::factory()->create();

    $enrollment = Enrollment::create([
        'participant_id' => $participant->id,
        'course_id'      => $course->id,
        'enrolled_at'    => now(),
    ]);

    actingAs($user)
        ->delete(route('enrollments.destroy', $enrollment))
        ->assertStatus(302);

    expect(Enrollment::find($enrollment->id))->toBeNull();
});

it('shows enrollments for a specific participant on the participant detail page', function () {
    $user = User::factory()->create();

    $participant = Participant::factory()->create(['name' => 'Alice']);
    $other       = Participant::factory()->create(['name' => 'Bob']);

    $courseA = Course::factory()->create(['name' => 'Course A']);
    $courseB = Course::factory()->create(['name' => 'Course B']);

    Enrollment::create([
        'participant_id' => $participant->id,
        'course_id'      => $courseA->id,
        'enrolled_at'    => now(),
    ]);

    Enrollment::create([
        'participant_id' => $other->id,
        'course_id'      => $courseB->id,
        'enrolled_at'    => now(),
    ]);

    $response = actingAs($user)
        ->get(route('participants.show', $participant->id));

    // Shows Alice’s enrollment
    $response->assertSee('Course A');

    // Does NOT show Bob’s course
    $response->assertDontSee('Course B');
});

it('shows enrollments for a specific course on the course detail page', function () {
    $user = User::factory()->create();

    $courseA = Course::factory()->create(['name' => 'Course A']);
    $courseB = Course::factory()->create(['name' => 'Course B']);

    $alice = Participant::factory()->create(['name' => 'Alice']);
    $bob   = Participant::factory()->create(['name' => 'Bob']);

    Enrollment::create([
        'participant_id' => $alice->id,
        'course_id'      => $courseA->id,
        'enrolled_at'    => now(),
    ]);

    Enrollment::create([
        'participant_id' => $bob->id,
        'course_id'      => $courseB->id,
        'enrolled_at'    => now(),
    ]);

    $response = actingAs($user)
        ->get(route('courses.show', $courseA->id));

    // Shows Alice only
    $response->assertSee('Alice');

    // Does NOT show Bob
    $response->assertDontSee('Bob');
});