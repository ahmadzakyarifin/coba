@extends('layouts.admin')

@section('title', $pengurus->exists ? 'Edit Pengurus' : 'Tambah Pengurus')

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ $pengurus->exists ? route('admin.pengurus.update', $pengurus) : route('admin.pengurus.store') }}"
          enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 space-y-5">
        @csrf
        @if ($pengurus->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="nama" value="{{ old('nama', $pengurus->nama) }}" required class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none @error('nama') border-red-400 @enderror">
                @error('nama') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Jabatan <span class="text-red-500">*</span></label>
                <input type="text" name="jabatan" value="{{ old('jabatan', $pengurus->jabatan) }}" placeholder="mis. Ketua Umum" required class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none @error('jabatan') border-red-400 @enderror">
                @error('jabatan') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Level <span class="text-red-500">*</span></label>
                <select name="level" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    @foreach ($levels as $key => $label)
                        <option value="{{ $key }}" @selected(old('level', $pengurus->level) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Departemen</label>
                <input type="text" name="departemen" value="{{ old('departemen', $pengurus->departemen) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Wilayah</label>
                <input type="text" name="wilayah" value="{{ old('wilayah', $pengurus->wilayah) }}" placeholder="mis. Jawa Timur" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Periode Jabatan</label>
                <input type="text" name="periode" value="{{ old('periode', $pengurus->periode) }}" placeholder="mis. 2024-2028" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Foto</label>
            @if ($pengurus->exists && $pengurus->foto)
                <img src="{{ $pengurus->foto }}" alt="Foto" class="mb-3 h-32 w-32 object-cover rounded-full border border-slate-200">
            @endif
            <input type="file" name="foto" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-brand-50 file:text-brand-700 file:font-semibold hover:file:bg-brand-100">
            <p class="mt-1 text-xs text-slate-400">JPG/PNG/WebP, maks 2MB.</p>
            @error('foto') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $pengurus->email) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $pengurus->phone) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1"><i class="ph ph-facebook-logo text-blue-600"></i> Facebook</label>
                <input type="url" name="facebook" value="{{ old('facebook', $pengurus->facebook) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1"><i class="ph ph-instagram-logo text-pink-600"></i> Instagram</label>
                <input type="url" name="instagram" value="{{ old('instagram', $pengurus->instagram) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1"><i class="ph ph-linkedin-logo text-blue-700"></i> LinkedIn</label>
                <input type="url" name="linkedin" value="{{ old('linkedin', $pengurus->linkedin) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Urutan Tampil</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $pengurus->sort_order) }}" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>
        </div>

        <label class="flex items-center gap-3 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $pengurus->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
            Aktif (tampil di halaman publik)
        </label>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-6 py-2.5 font-semibold text-white hover:bg-brand-700 transition">
                <i class="ph ph-floppy-disk"></i> {{ $pengurus->exists ? 'Perbarui' : 'Simpan' }}
            </button>
            <a href="{{ route('admin.pengurus.index') }}" class="text-sm text-slate-500 hover:text-slate-700">Batal</a>
        </div>
    </form>
</div>
@endsection
