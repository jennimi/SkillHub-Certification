<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 space-y-6">

            {{-- Header + tombol aksi --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold">Detail Kelas</h1>
                    <p class="text-sm text-gray-600 mt-1">
                        Informasi lengkap kelas dan peserta yang terdaftar.
                    </p>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('courses.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-800 text-sm font-semibold rounded-md hover:bg-gray-300 border border-gray-400">
                        ← Kembali
                    </a>

                    <a href="{{ route('courses.edit', $course) }}"
                       class="inline-flex items-center px-4 py-2 bg-yellow-400 text-black text-sm font-semibold rounded-md hover:bg-yellow-500 border border-yellow-600">
                        Edit
                    </a>

                    <form action="{{ route('courses.destroy', $course) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus kelas ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-md hover:bg-red-700 border border-red-700">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>

            {{-- INFORMASI KELAS --}}
            <div class="bg-white rounded-lg shadow border border-gray-200 p-6 space-y-4">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Nama Kelas</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $course->name }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 font-medium">Instruktur</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $course->instructor }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 font-medium">Deskripsi</p>
                    <p class="text-sm text-gray-900 leading-relaxed">
                        {{ $course->description }}
                    </p>
                </div>
            </div>

            {{-- List peserta yang terdaftar --}}
            <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-lg font-semibold text-gray-900">
                        Peserta Terdaftar
                    </h2>
                    <a href="{{ route('enrollments.create', ['course_id' => $course->id]) }}"
                    class="text-sm text-blue-600 hover:underline">
                        + Daftarkan Peserta
                    </a>
                </div>

                @if ($course->participants->isEmpty())
                    <p class="text-sm text-gray-600">
                        Belum ada peserta yang terdaftar di kelas ini.
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-3 py-2 text-left text-gray-700 border-b">Nama Peserta</th>
                                    <th class="px-3 py-2 text-left text-gray-700 border-b">Email</th>
                                    <th class="px-3 py-2 text-left text-gray-700 border-b">Tanggal Daftar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($course->participants as $participant)
                                    <tr class="border-b last:border-b-0">
                                        <td class="px-3 py-2 align-middle">
                                            {{ $participant->name }}
                                        </td>
                                        <td class="px-3 py-2 align-middle">
                                            {{ $participant->email }}
                                        </td>
                                        <td class="px-3 py-2 align-middle text-gray-600">
                                            @if ($participant->pivot?->enrolled_at)
                                                {{ \Carbon\Carbon::parse($participant->pivot->enrolled_at)->format('d M Y H:i') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
