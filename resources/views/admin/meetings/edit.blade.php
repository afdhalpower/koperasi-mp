<x-admin.layouts.app title="Edit Rapat">
    <div>
        <p class="text-sm font-extrabold uppercase text-[#b7192b]">Rapat & Keputusan</p>
        <h2 class="mt-1 text-2xl font-extrabold">Edit {{ $meeting->title }}</h2>
    </div>

    <form method="POST" action="{{ route('admin.meetings.update', $meeting) }}" class="mt-6 max-w-3xl space-y-5 rounded-lg border border-black/10 bg-white p-6 shadow-sm">
        @csrf @method('PUT')
        <div>
            <label class="text-sm font-extrabold">Judul Rapat <span class="text-[#b7192b]">*</span></label>
            <input type="text" name="title" value="{{ old('title', $meeting->title) }}" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
            @error('title')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label class="text-sm font-extrabold">Tanggal <span class="text-[#b7192b]">*</span></label>
                <input type="date" name="date" value="{{ old('date', $meeting->date->format('Y-m-d')) }}" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                @error('date')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="text-sm font-extrabold">Status <span class="text-[#b7192b]">*</span></label>
                <select name="status" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    <option value="scheduled" {{ old('status', $meeting->status) === 'scheduled' ? 'selected' : '' }}>Terjadwal</option>
                    <option value="completed" {{ old('status', $meeting->status) === 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ old('status', $meeting->status) === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                @error('status')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="text-sm font-extrabold">Lokasi</label>
            <input type="text" name="location" value="{{ old('location', $meeting->location) }}" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
            @error('location')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="text-sm font-extrabold">Notulen / Hasil Rapat</label>
            <textarea name="notes" rows="4" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">{{ old('notes', $meeting->notes) }}</textarea>
            @error('notes')<p class="mt-1 text-xs font-bold text-[#b7192b]">{{ $message }}</p>@enderror
        </div>
        <div class="flex gap-3 pt-2">
            <a href="{{ route('admin.meetings.show', $meeting) }}" class="rounded-lg border border-black/15 bg-white px-5 py-3 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Batal</a>
            <button type="submit" class="rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#941424]">Simpan Perubahan</button>
        </div>
    </form>
</x-admin.layouts.app>
