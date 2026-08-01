@extends('layouts.admin')

@section('title', 'Kegiatan')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <form method="GET" action="{{ route('admin.kegiatan.index') }}" class="flex flex-wrap items-center gap-2">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari kegiatan..." class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
        <select name="status" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            <option value="">Semua Status</option>
            <option value="published" @selected($status === 'published')>Terbit</option>
            <option value="draft" @selected($status === 'draft')>Draft</option>
            <option value="trashed" @selected($status === 'trashed')>Trash</option>
        </select>
        <button class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium hover:bg-slate-200 transition">Filter</button>
        @if ($q || $status)
            <a href="{{ route('admin.kegiatan.index') }}" class="text-sm text-slate-400 hover:text-slate-600">Reset</a>
        @endif
    </form>
    <a href="{{ route('admin.kegiatan.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 transition">
        <i class="ph ph-plus"></i> Tambah Kegiatan
    </a>
</div>

@if ($kegiatan->count())
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-5 py-3.5 font-medium">Kegiatan</th>
                <th class="px-5 py-3.5 font-medium">Tanggal</th>
                <th class="px-5 py-3.5 font-medium">Lokasi</th>
                <th class="px-5 py-3.5 font-medium">Foto Galeri</th>
                <th class="px-5 py-3.5 font-medium">Status</th>
                <th class="px-5 py-3.5 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($kegiatan as $item)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-14 h-11 rounded-lg bg-slate-100 overflow-hidden shrink-0">
                                @if ($item->gambar)
                                    <img src="{{ $item->gambar }}" alt="" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-slate-300"><i class="ph ph-calendar-check"></i></div>
                                @endif
                            </div>
                            <p class="font-semibold text-slate-800 truncate max-w-[280px]">{{ $item->judul }}</p>
                        </div>
                    </td>
                    <td class="px-5 py-4 text-slate-500">{{ $item->tanggal?->translatedFormat('d M Y') }}</td>
                    <td class="px-5 py-4 text-slate-500">{{ Str::limit($item->lokasi, 24) ?: '-' }}</td>
                    <td class="px-5 py-4 text-slate-500">
                        @if ($item->gallery_count ?? null)
                            <span class="inline-flex items-center gap-1"><i class="ph ph-images"></i> {{ $item->gallery_count }}</span>
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        @if ($item->trashed())
                            <span class="text-xs font-semibold bg-red-100 text-red-600 px-2.5 py-1 rounded-full">Trash</span>
                        @else
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $item->is_published ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $item->is_published ? 'Terbit' : 'Draft' }}
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        @if ($item->trashed())
                            <div class="flex justify-end gap-2">
                                <form method="POST" action="{{ route('admin.kegiatan.restore', $item->id) }}">
                                    @csrf @method('PATCH')
                                    <button class="text-emerald-600 hover:text-emerald-800" title="Pulihkan"><i class="ph ph-arrow-u-up-left text-xl"></i></button>
                                </form>
                                <form method="POST" action="{{ route('admin.kegiatan.force-delete', $item->id) }}" onsubmit="return confirm('Hapus permanen kegiatan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700" title="Hapus Permanen"><i class="ph ph-trash text-xl"></i></button>
                                </form>
                            </div>
                        @else
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('public.kegiatan.show', $item->slug) }}" target="_blank" class="text-slate-400 hover:text-brand-600" title="Lihat"><i class="ph ph-eye text-xl"></i></a>
                                <form method="POST" action="{{ route('admin.kegiatan.toggle-publish', $item) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="is_published" value="{{ $item->is_published ? 0 : 1 }}">
                                    <button class="{{ $item->is_published ? 'text-amber-500 hover:text-amber-700' : 'text-slate-400 hover:text-green-600' }}" title="{{ $item->is_published ? 'Tarik ke Draft' : 'Terbitkan' }}">
                                        <i class="ph {{ $item->is_published ? 'ph-arrow-u-down-left' : 'ph-paper-plane-tilt' }} text-xl"></i>
                                    </button>
                                </form>
                                <a href="{{ route('admin.kegiatan.edit', $item) }}" class="text-slate-400 hover:text-brand-600" title="Edit"><i class="ph ph-pencil-simple text-xl"></i></a>
                                <form method="POST" action="{{ route('admin.kegiatan.destroy', $item) }}" onsubmit="return confirm('Hapus kegiatan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-400 hover:text-red-600" title="Hapus"><i class="ph ph-trash text-xl"></i></button>
                                </form>
                            </div>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $kegiatan->links() }}</div>
@else
<div class="text-center py-20 bg-white rounded-xl border border-slate-200">
    <i class="ph ph-calendar-x text-6xl text-slate-300"></i>
    <h3 class="mt-4 font-heading font-bold text-xl text-slate-600">Belum ada kegiatan</h3>
    <p class="mt-2 text-sm text-slate-400">Tambahkan kegiatan pertama Anda.</p>
    <a href="{{ route('admin.kegiatan.create') }}" class="mt-6 inline-flex items-center gap-2 rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 transition">
        <i class="ph ph-plus"></i> Tambah Kegiatan
    </a>
</div>
@endif
@endsection
