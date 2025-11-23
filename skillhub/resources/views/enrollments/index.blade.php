<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4">

            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold">Manajemen Pendaftaran</h1>

                <a href="{{ route('enrollments.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-md hover:bg-blue-700 border border-blue-700">
                    + Daftarkan Peserta ke Kelas
                </a>
            </div>

            @if (session('success'))
                <div class="mb-4 p-3 rounded-md bg-green-100 text-green-800 text-sm border border-green-300">
                    {{ session('success') }}
                </div>
            @endif

            @if ($enrollments->count() === 0)
                <div class="p-4 bg-white rounded-md shadow border border-gray-200">
                    <p class="text-gray-700 text-sm">Belum ada pendaftaran peserta.</p>
                </div>
            @else
                <div class="bg-white rounded-md shadow border border-gray-200 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left border-b text-gray-700">#</th>
                                <th class="px-4 py-2 text-left border-b text-gray-700">Peserta</th>
                                <th class="px-4 py-2 text-left border-b text-gray-700">Kelas</th>
                                <th class="px-4 py-2 text-left border-b text-gray-700">Terdaftar</th>
                                <th class="px-4 py-2 text-right border-b text-gray-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($enrollments as $index => $enrollment)
                                <tr class="border-b last:border-b-0">
                                    <td class="px-4 py-2 align-middle">
                                        {{ ($enrollments->currentPage() - 1) * $enrollments->perPage() + $index + 1 }}
                                    </td>
                                    <td class="px-4 py-2 align-middle">
                                        @if ($enrollment->participant)
                                            <div class="flex items-center gap-2">
                                                <span>{{ $enrollment->participant->name }}</span>

                                                <a href="{{ route('participants.show', $enrollment->participant) }}"
                                                class="text-blue-600 hover:text-blue-800 text-xs underline">
                                                    Lihat
                                                </a>
                                            </div>
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="px-4 py-2 align-middle">
                                        @if ($enrollment->course)
                                            <div class="flex items-center gap-2">
                                                <span>{{ $enrollment->course->name }}</span>

                                                <a href="{{ route('courses.show', $enrollment->course) }}"
                                                class="text-blue-600 hover:text-blue-800 text-xs underline">
                                                    Lihat
                                                </a>
                                            </div>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 align-middle text-gray-600">
                                        {{ $enrollment->enrolled_at?->format('d M Y H:i') }}
                                    </td>
                                    <td class="px-4 py-2 align-middle text-right">
                                        <form action="{{ route('enrollments.destroy', $enrollment) }}"
                                              method="POST"
                                              onsubmit="return confirm('Batalkan pendaftaran ini?');"
                                              class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-md bg-red-600 text-white border border-red-700 hover:bg-red-700">
                                                ✖ Batalkan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $enrollments->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
