<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 space-y-6">

            <div>
                <h1 class="text-2xl font-bold">Dashboard SkillHub</h1>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                {{-- PARTICIPANTS TOTAL & BUTTON --}}
                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm flex flex-col justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Total Peserta</p>
                        <p class="mt-2 text-3xl font-bold text-gray-900">
                            {{ $totalParticipants }}
                        </p>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('participants.index') }}"
                           class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-semibold rounded-md hover:bg-blue-700 border border-blue-700">
                            Lihat Peserta
                        </a>
                    </div>
                </div>

                {{-- COURSES TOTAL & BUTTON --}}
                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm flex flex-col justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Total Kelas</p>
                        <p class="mt-2 text-3xl font-bold text-gray-900">
                            {{ $totalCourses }}
                        </p>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('courses.index') }}"
                           class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded-md hover:bg-indigo-700 border border-indigo-700">
                            Lihat Kelas
                        </a>
                    </div>
                </div>

                {{-- ENROLLMENTS TOTAL & BUTTON --}}
                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm flex flex-col justify-between">
                    <div>
                        <p class="text-xs font-medium text-gray-500 uppercase">Total Pendaftaran</p>
                        <p class="mt-2 text-3xl font-bold text-gray-900">
                            {{ $totalEnrollments }}
                        </p>
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('enrollments.index') }}"
                           class="inline-flex items-center px-3 py-1.5 bg-emerald-600 text-white text-xs font-semibold rounded-md hover:bg-emerald-700 border border-emerald-700">
                            Lihat Pendaftaran
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
