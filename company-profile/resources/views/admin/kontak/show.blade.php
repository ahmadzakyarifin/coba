@extends('layouts.admin')

@section('title', 'Detail Pesan')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.kontak.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-brand-600 mb-4">
        <i class="ph ph-arrow-left"></i> Kembali
    </a>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden mb-6">
        <div class="px-6 py-5 border-b border-slate-100 flex items-start justify-between gap-4">
            <div>
                <h2 class="font-heading font-bold text-xl text-brand-900">{{ $pesan->subjek ?: '(tanpa subjek)' }}</h2>
                <p class="text-sm text-slate-400 mt-1">{{ $pesan->created_at->translatedFormat('d F Y H:i') }}</p>
            </div>
            <form method="POST" action="{{ route('admin.kontak.toggle-read', $pesan) }}">
                @csrf @method('PATCH')
                <button class="text-xs font-semibold px-3 py-1.5 rounded-full {{ $pesan->is_read ? 'bg-slate-100 text-slate-500' : 'bg-amber-100 text-amber-700' }}">
                    {{ $pesan->is_read ? 'Tandai Belum Dibaca' : 'Tandai Sudah Dibaca' }}
                </button>
            </form>
        </div>
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex flex-wrap gap-x-8 gap-y-2 text-sm">
            <div>
                <p class="text-xs text-slate-400 uppercase">Nama</p>
                <p class="font-semibold text-slate-800">{{ $pesan->nama }}</p>
            </div>
            <div>
                <p class="text-xs text-slate-400 uppercase">Email</p>
                <a href="mailto:{{ $pesan->email }}" class="text-brand-600 hover:underline">{{ $pesan->email }}</a>
            </div>
        </div>
        <div class="px-6 py-6">
            <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $pesan->pesan }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.kontak.response', $pesan) }}" class="bg-white rounded-xl border border-slate-200 p-6">
        @csrf @method('PATCH')
        <label class="block text-sm font-medium text-slate-700 mb-1">Catatan Respon</label>
        <textarea name="catatan_respon" rows="4" class="w-full rounded-lg border border-slate-200 px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none" placeholder="Catatan untuk tim/penindaklanjutan...">{{ old('catatan_respon', $pesan->catatan_respon) }}</textarea>
        <div class="flex items-center gap-3 mt-4">
            <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 transition">
                <i class="ph ph-floppy-disk"></i> Simpan Catatan
            </button>
        </div>
    </form>
</div>
@endsection
