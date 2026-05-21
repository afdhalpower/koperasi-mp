<x-admin.layouts.app title="Tambah Anggota">
    <div class="max-w-3xl">
        <p class="text-sm font-extrabold uppercase text-[#b7192b]">Manajemen Anggota</p>
        <h2 class="mt-1 text-2xl font-extrabold">Tambah Anggota Baru</h2>

        <form method="POST" action="{{ route('admin.members.store') }}" class="mt-6 space-y-5 rounded-lg border border-black/10 bg-white p-6 shadow-sm">
            @csrf
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-extrabold">Nomor Anggota <span class="text-[#b7192b]">*</span></label>
                    <input type="text" name="member_number" value="{{ old('member_number') }}" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    @error('member_number')<p class="mt-1 text-xs font-semibold text-[#b7192b]">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-sm font-extrabold">Nama Lengkap <span class="text-[#b7192b]">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    @error('name')<p class="mt-1 text-xs font-semibold text-[#b7192b]">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-sm font-extrabold">NIK <span class="text-[#b7192b]">*</span></label>
                    <input type="text" name="nik" value="{{ old('nik') }}" required maxlength="16" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    @error('nik')<p class="mt-1 text-xs font-semibold text-[#b7192b]">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-sm font-extrabold">Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    @error('phone')<p class="mt-1 text-xs font-semibold text-[#b7192b]">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-sm font-extrabold">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    @error('email')<p class="mt-1 text-xs font-semibold text-[#b7192b]">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-sm font-extrabold">Tempat Lahir</label>
                    <input type="text" name="birth_place" value="{{ old('birth_place') }}" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                </div>
                <div>
                    <label class="text-sm font-extrabold">Tanggal Lahir</label>
                    <input type="date" name="birth_date" value="{{ old('birth_date') }}" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                </div>
                <div>
                    <label class="text-sm font-extrabold">Jenis Kelamin</label>
                    <select name="gender" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                        <option value="">Pilih</option>
                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-extrabold">Pekerjaan</label>
                    <input type="text" name="occupation" value="{{ old('occupation') }}" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                </div>
                <div>
                    <label class="text-sm font-extrabold">Tanggal Bergabung <span class="text-[#b7192b]">*</span></label>
                    <input type="date" name="join_date" value="{{ old('join_date', now()->format('Y-m-d')) }}" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                    @error('join_date')<p class="mt-1 text-xs font-semibold text-[#b7192b]">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-sm font-extrabold">Status <span class="text-[#b7192b]">*</span></label>
                    <select name="status" required class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Non-aktif</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="text-sm font-extrabold">Alamat</label>
                <textarea name="address" rows="3" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">{{ old('address') }}</textarea>
            </div>
            <div>
                <label class="text-sm font-extrabold">Catatan</label>
                <textarea name="notes" rows="2" class="mt-2 w-full rounded-lg border border-black/15 bg-[#f8f6f1] px-4 py-3 text-sm font-semibold outline-none transition focus:border-[#b7192b] focus:bg-white">{{ old('notes') }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-[#b7192b] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#941424]">Simpan</button>
                <a href="{{ route('admin.members.index') }}" class="rounded-lg border border-black/15 bg-white px-5 py-3 text-sm font-extrabold transition hover:border-[#b7192b] hover:text-[#b7192b]">Batal</a>
            </div>
        </form>
    </div>
</x-admin.layouts.app>
