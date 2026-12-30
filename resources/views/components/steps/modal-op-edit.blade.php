@if ($notification)
<div
    x-show="activeModal === '{{ $id }}'"
    x-cloak
    class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center"
>
    <div
        class="bg-white p-6 rounded-lg shadow-md w-full max-w-md"
        @click.away="activeModal = null"
    >
        <div x-data="{ type: @js(old('type', $notification->type)) }">
            <h2 class="text-lg font-semibold mb-4">Edit OP/SPK/Notification</h2>

            <form action="{{ route('notification.update', $notification->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <!-- Dropdown Pilihan -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Inputan</label>
                    <select name="type" x-model="type" class="w-full border rounded p-2" required>
                        <option value="po">Order Purchase</option>
                        <option value="spk">SPK</option>
                        <option value="notif">Notification</option>
                    </select>
                </div>

                <!-- Jika Order Purchase -->
                <template x-if="type === 'po'">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Nomor Purchase Order *</label>
                        <input type="text" name="number" placeholder="Masukkan Nomor Purchase Order *wajib"
                               class="mb-4 border rounded p-2 w-full" value="{{ old('number', $notification->number) }}" required>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Deskripsi Pekerjaan</label>
                        <textarea name="description" placeholder="Deskripsi Pekerjaan" class="mb-4 border rounded p-2 w-full">{{ old('description', $notification->description) }}</textarea>
                    </div>
                </template>

                <!-- Jika SPK -->
                <template x-if="type === 'spk'">
                    <div>
                        @if ($notification->type === 'spk' && $notification->number)
                            <p class="text-xs text-gray-600 mb-2">
                                Nomor SPK: <span class="font-semibold">{{ $notification->number }}</span>
                            </p>
                        @endif
                        @if ($notification->file)
                            <p class="text-xs text-gray-600 mb-2">
                                File saat ini:
                                <a href="{{ asset('storage/' . $notification->file) }}" target="_blank" class="text-blue-600 underline">
                                    Lihat File
                                </a>
                            </p>
                        @endif
                        <label class="block text-xs font-medium text-gray-600 mb-1">Ganti File SPK (opsional, PDF/JPG/PNG maks 2MB)</label>
                        <input type="file" name="file" class="mb-4 border rounded p-2 w-full">
                        <label class="block text-xs font-medium text-gray-600 mb-1">Deskripsi Pekerjaan</label>
                        <textarea name="description" placeholder="Deskripsi Pekerjaan" class="mb-4 border rounded p-2 w-full">{{ old('description', $notification->description) }}</textarea>
                    </div>
                </template>

                <!-- Jika Notification -->
                <template x-if="type === 'notif'">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Nomor Notification *</label>
                        <input type="text" name="number" placeholder="Masukkan Nomor Notification *wajib"
                               class="mb-4 border rounded p-2 w-full" value="{{ old('number', $notification->number) }}" required>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Deskripsi Pekerjaan</label>
                        <textarea name="description" placeholder="Deskripsi Pekerjaan" class="mb-4 border rounded p-2 w-full">{{ old('description', $notification->description) }}</textarea>
                    </div>
                </template>

                <!-- Tombol Aksi -->
                <div class="flex justify-end gap-2">
                    <button type="button" @click="activeModal = null" class="px-3 py-1 text-sm bg-gray-300 rounded hover:bg-gray-400">Tutup</button>
                    <button type="submit" class="px-3 py-1 text-sm bg-blue-600 text-white rounded hover:bg-blue-700">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
