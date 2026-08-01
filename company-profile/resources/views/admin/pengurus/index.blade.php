@extends('layouts.admin')

@section('title', 'Pengurus')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <form method="GET" action="{{ route('admin.pengurus.index') }}" class="flex flex-wrap items-center gap-2">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama/jabatan..." class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
        <select name="level" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            <option value="">Semua Level</option>
            @foreach ($levels as $key => $label)
                <option value="{{ $key }}" @selected($level === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            <option value="">Semua Status</option>
            <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
            <option value="trashed" @selected($status === 'trashed')>Trash</option>
        </select>
        <button class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium hover:bg-slate-200 transition">Filter</button>
        @if ($q || $level || $status)
            <a href="{{ route('admin.pengurus.index') }}" class="text-sm text-slate-400 hover:text-slate-600">Reset</a>
        @endif
    </form>
    <a href="{{ route('admin.pengurus.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 transition">
        <i class="ph ph-plus"></i> Tambah Pengurus
    </a>
</div>

@if ($pengurus->count())
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
    @foreach ($pengurus as $item)
        <div class="bg-white rounded-xl border border-slate-200 p-5 text-center {{ $item->trashed() ? 'opacity-60' : '' }}">
            <div class="w-20 h-20 mx-auto rounded-full overflow-hidden bg-brand-50 ring-4 ring-brand-50 mb-3">
                @if ($item->foto)
                    <img src="{{ $item->foto }}" alt="{{ $item->nama }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center font-heading font-bold text-2xl text-brand-600">{{ strtoupper(substr($item->nama, 0, 1)) }}</div>
                @endif
            </div>
            <h3 class="font-heading font-bold text-brand-900">{{ $item->nama }}</h3>
            <p class="text-sm text-brand-600 font-medium">{{ $item->jabatan }}</p>
            <p class="text-xs text-slate-400 mt-1">{{ $levels[$item->level] ?? $item->level }}{{ $item->wilayah ? ' · '.$item->wilayah : '' }}</p>

            <div class="flex flex-wrap justify-center gap-1.5 mt-3">
                @if ($item->trashed())
                    <span class="text-xs font-semibold bg-red-100 text-red-600 px-2.5 py-1 rounded-full">Trash</span>
                @else
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $item->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                    @if ($item->periode)
                        <span class="text-xs bg-slate-100 text-slate-500 px-2.5 py-1 rounded-full">{{ $item->periode }}</span>
                    @endif
                @endif
            </div>

            @if ($item->trashed())
                <div class="flex gap-2 mt-4">
                    <form method="POST" action="{{ route('admin.pengurus.restore', $item->id) }}" class="flex-1">
                        @csrf @method('PATCH')
                        <button class="w-full rounded-lg bg-emerald-600 text-white text-xs font-semibold py-2 hover:bg-emerald-700 transition">Pulihkan</button>
                    </form>
                    <form method="POST" action="{{ route('admin.pengurus.force-delete', $item->id) }}" onsubmit="return confirm('Hapus permanen data ini?')" class="flex-1">
                        @csrf @method('DELETE')
                        <button class="w-full rounded-lg bg-red-500 text-white text-xs font-semibold py-2 hover:bg-red-600 transition">Hapus Permanen</button>
                    </form>
                </div>
            @else
                <div class="flex gap-2 mt-4">
                    <a href="{{ route('admin.pengurus.edit', $item) }}" class="flex-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold py-2 hover:bg-slate-200 transition">
                        <i class="ph ph-pencil-simple mr-1"></i> Edit
                    </a>
                    <form method="POST" action="{{ route('admin.pengurus.toggle-active', $item) }}">
                        @csrf @method('PATCH')
                        <input type="hidden" name="is_active" value="{{ $item->is_active ? 0 : 1 }}">
                        <button class="rounded-lg bg-amber-100 text-amber-700 text-xs font-semibold px-3 py-2 hover:bg-amber-200 transition" title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                            <i class="ph {{ $item->is_active ? 'ph-user-minus' : 'ph-user-plus' }}"></i>
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.pengurus.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="rounded-lg bg-red-50 text-red-600 text-xs font-semibold px-3 py-2 hover:bg-red-100 transition">
                            <i class="ph ph-trash"></i>
                        </button>
                    </form>
                </div>
            @endif
        </div>
    @endforeach
</div>
<div class="mt-6">{{ $pengurus->links() }}</div>
@else
<div class="text-center py-20 bg-white rounded-xl border border-slate-200">
    <i class="ph ph-users-three text-6xl text-slate-300"></i>
    <h3 class="mt-4 font-heading font-bold text-xl text-slate-600">Belum ada data pengurus</h3>
    <p class="mt-2 text-sm text-slate-400">Tambahkan data pengurus pertama Anda.</p>
    <a href="{{ route('admin.pengurus.create') }}" class="mt-6 inline-flex items-center gap-2 rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 transition">
        <i class="ph ph-plus"></i> Tambah Pengurus
    </a>
</div>
@endif
@endsection
