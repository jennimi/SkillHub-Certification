<x-app-layout>
    <div class="py-6">
        <div class="max-w-xl mx-auto px-4">

            <h1 class="text-2xl font-bold mb-6">Edit Peserta</h1>

            @if ($errors->any())
                <div class="mb-4 p-3 rounded-md bg-red-100 text-red-800 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('participants.update', $participant) }}" method="POST" class="bg-white p-6 rounded-md shadow">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Nama Lengkap *</label>
                    <input type="text" name="name"
                           value="{{ old('name', $participant->name) }}"
                           class="w-full border rounded-md px-3 py-2 text-sm" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Email *</label>
                    <input type="email" name="email"
                           value="{{ old('email', $participant->email) }}"
                           class="w-full border rounded-md px-3 py-2 text-sm" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Nomor Telepon</label>
                    <input type="text" name="phone"
                           value="{{ old('phone', $participant->phone) }}"
                           class="w-full border rounded-md px-3 py-2 text-sm">
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">Alamat</label>
                    <textarea name="address" rows="3"
                              class="w-full border rounded-md px-3 py-2 text-sm">{{ old('address', $participant->address) }}</textarea>
                </div>

                <div class="flex items-center justify-between">
                    <a href="{{ route('participants.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-800 text-sm font-medium rounded-md hover:bg-gray-300">
                        Batal
                    </a>

                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                        Update
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>