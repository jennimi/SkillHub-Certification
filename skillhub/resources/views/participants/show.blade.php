<x-app-layout>
    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold">Detail Peserta</h1>
                    <p class="text-sm text-gray-600 mt-1">
                        Informasi lengkap peserta dan kelas yang diikuti olehnya.
                    </p>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('participants.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-800 text-sm font-semibold rounded-md hover:bg-gray-300 border border-gray-400">
                        ← Kembali
                    </a>

                    <a href="{{ route('participants.edit', $participant) }}"
                       class="inline-flex items-center px-4 py-2 bg-yellow-400 text-black text-sm font-semibold rounded-md hover:bg-yellow-500 border border-yellow-600">
                        Edit
                    </a>

                    <form action="{{ route('participants.destroy', $participant) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus peserta ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-md hover:bg-red-700 border border-red-700">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>

            {{-- INFORMASI PESERTA --}}
            <div class="bg-white rounded-lg shadow border border-gray-200 p-6 space-y-4">
                <div>
                    <p class="text-sm text-gray-500 font-medium">Nama</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $participant->name }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500 font-medium">Email</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $participant->email }}</p>
                </div>

                @if ($participant->phone)
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Telepon</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $participant->phone }}</p>
                    </div>
                @endif

                @if ($participant->address)
                    <div>
                        <p class="text-sm text-gray-500 font-medium">Alamat</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $participant->address }}</p>
                    </div>
                @endif
            </div>

            {{-- KELAS YANG DIIKUTI PESERTA --}}
            <div class="bg-white rounded-lg shadow border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-lg font-semibold text-gray-900">
                        Kelas yang Diikuti
                    </h2>
                    <a href="{{ route('enrollments.create', ['participant_id' => $participant->id]) }}"
                    class="text-sm text-blue-600 hover:underline">
                        + Daftarkan ke Kelas
                    </a>
                </div>

                @if ($participant->courses->isEmpty())
                    <p class="text-sm text-gray-600">
                        Peserta ini belum terdaftar di kelas mana pun.
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-3 py-2 text-left text-gray-700 border-b">Nama Kelas</th>
                                    <th class="px-3 py-2 text-left text-gray-700 border-b">Instruktur</th>
                                    <th class="px-3 py-2 text-left text-gray-700 border-b">Tanggal Daftar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($participant->courses as $course)
                                    <tr class="border-b last:border-b-0">
                                        <td class="px-3 py-2 align-middle">
                                            {{ $course->name }}
                                        </td>
                                        <td class="px-3 py-2 align-middle">
                                            {{ $course->instructor }}
                                        </td>
                                        <td class="px-3 py-2 align-middle text-gray-600">
                                            @if ($course->pivot?->enrolled_at)
                                                {{ \Carbon\Carbon::parse($course->pivot->enrolled_at)->format('d M Y H:i') }}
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
