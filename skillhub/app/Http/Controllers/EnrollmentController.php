<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\Course;
class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['participant', 'course'])
            ->latest('enrolled_at')
            ->paginate(10);

        return view('enrollments.index', compact('enrollments'));
    }

    public function create(Request $request)
    {
        $participants = Participant::orderBy('name')->get();
        $courses      = Course::orderBy('name')->get();

        $selectedParticipantId = $request->query('participant_id');
        $selectedCourseId      = $request->query('course_id');

        return view('enrollments.create', compact(
            'participants',
            'courses',
            'selectedParticipantId',
            'selectedCourseId'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'participant_id' => 'required|exists:participants,id',
            'course_id' => 'required|exists:courses,id',
        ], [
            'participant_id.required' => 'Peserta wajib dipilih.',
            'participant_id.exists'   => 'Peserta tidak ditemukan.',
            'course_id.required'      => 'Kelas wajib dipilih.',
            'course_id.exists'        => 'Kelas tidak ditemukan.',
        ]);

        // Cek apakah sudah terdaftar di kelas yang sama
        $exists = Enrollment::where('participant_id', $data['participant_id'])
            ->where('course_id', $data['course_id'])
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['course_id' => 'Peserta sudah terdaftar di kelas ini.']);
        }

        Enrollment::create([
            'participant_id' => $data['participant_id'],
            'course_id'      => $data['course_id'],
            'enrolled_at'    => now(),
        ]);

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Pendaftaran peserta ke kelas berhasil dibuat.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Pendaftaran berhasil dibatalkan.');
    }
}
