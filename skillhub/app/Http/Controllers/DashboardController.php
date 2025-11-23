<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Participant;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalParticipants = Participant::count();
        $totalCourses      = Course::count();
        $totalEnrollments  = Enrollment::count();

        // GET 1 COURSE: Kelas terpopuler berdasarkan jumlah peserta
        $mostPopularCourse = Course::withCount('participants')
            ->orderByDesc('participants_count')
            ->first();

        // GET 5 ENROLLMENTS: 5 pendaftaran terbaru
        $recentEnrollments = Enrollment::with(['participant', 'course'])
            ->latest('enrolled_at')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalParticipants',
            'totalCourses',
            'totalEnrollments',
            'mostPopularCourse',
            'recentEnrollments'
        ));
    }
}