<x-app-layout>
    <div class="py-6">
        <div class="max-w-xl mx-auto px-4">

            <h1 class="text-2xl font-bold mb-6">Daftarkan Peserta ke Kelas</h1>

            @if ($errors->any())
                <div class="mb-4 p-3 rounded-md bg-red-100 text-red-800 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('enrollments.store') }}" method="POST"
                  class="bg-white p-6 rounded-md shadow border border-gray-200">
                @csrf

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Pilih Peserta *</label>
                    <select name="participant_id"
                            class="w-full border rounded-md px-3 py-2 text-sm">
                        <option value="">-- Pilih Peserta --</option>
                        @foreach ($participants as $participant)
                            <option value="{{ $participant->id }}"
                                @selected(old('participant_id', $selectedParticipantId ?? null) == $participant->id)>
                                {{ $participant->name }} ({{ $participant->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">Pilih Kelas *</label>
                    <select name="course_id"
                            class="w-full border rounded-md px-3 py-2 text-sm">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}"
                                @selected(old('course_id', $selectedCourseId ?? null) == $course->id)>
                                {{ $course->name }} — {{ $course->instructor }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center justify-between">
                    <a href="{{ route('enrollments.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-300">
                        Batal
                    </a>

                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                        Daftarkan
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
