<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4">

            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold">Daftar Kelas</h1>

                <a href="{{ route('courses.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-md hover:bg-blue-700 border border-blue-700">
                    + Tambah Kelas
                </a>
            </div>

            @if (session('success'))
                <div class="mb-4 p-3 rounded-md bg-green-100 text-green-800 text-sm border border-green-300">
                    {{ session('success') }}
                </div>
            @endif

            @if ($courses->count() === 0)
                <div class="p-4 bg-white rounded-md shadow border border-gray-200">
                    <p class="text-gray-700 text-sm">Belum ada kelas terdaftar.</p>
                </div>
            @else
                <div class="bg-white rounded-md shadow border border-gray-200 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-2 text-left border-b text-gray-700">#</th>
                                <th class="px-4 py-2 text-left border-b text-gray-700">Nama Kelas</th>
                                <th class="px-4 py-2 text-left border-b text-gray-700">Instruktur</th>
                                <th class="px-4 py-2 text-left border-b text-gray-700">Deskripsi Singkat</th>
                                <th class="px-4 py-2 text-right border-b text-gray-700">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($courses as $index => $course)
                                <tr class="border-b last:border-b-0">
                                    <td class="px-4 py-2 align-middle">
                                        {{ ($courses->currentPage() - 1) * $courses->perPage() + $index + 1 }}
                                    </td>
                                    <td class="px-4 py-2 align-middle font-medium">
                                        {{ $course->name }}
                                    </td>
                                    <td class="px-4 py-2 align-middle">
                                        {{ $course->instructor }}
                                    </td>
                                    <td class="px-4 py-2 align-middle text-gray-600">
                                        {{ \Illuminate\Support\Str::limit($course->description, 60) }}
                                    </td>
                                    <td class="px-4 py-2 align-middle text-right space-x-2">

                                        {{-- TOMBOL LIHAT --}}
                                        <a href="{{ route('courses.show', $course) }}"
                                        class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-md bg-gray-200 text-gray-800 border border-gray-300 hover:bg-gray-300">
                                            View
                                        </a>

                                        {{-- TOMBOL EDIT --}}
                                        <a href="{{ route('courses.edit', $course) }}"
                                           class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-md bg-yellow-400 text-black border border-yellow-600 hover:bg-yellow-500">
                                            Edit
                                        </a>

                                        {{-- TOMBOL HAPUS --}}
                                        <form action="{{ route('courses.destroy', $course) }}"
                                              method="POST"
                                              class="inline-block"
                                              onsubmit="return confirm('Yakin ingin menghapus kelas ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-md bg-red-600 text-white border border-red-700 hover:bg-red-700">
                                                Hapus
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $courses->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
