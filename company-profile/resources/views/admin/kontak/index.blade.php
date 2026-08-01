@extends('layouts.admin')

@section('title', 'Pesan Kontak')

@section('content')
<div class="flex items-center justify-between mb-6">
    <form method="GET" action="{{ route('admin.kontak.index') }}" class="flex gap-2">
        <select name="filter" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            <option value="">Semua Pesan</option>
            <option value="unread" @selected($filter === 'unread')>Belum Dibaca</option>
            <option value="read" @selected($filter === 'read')>Sudah Dibaca</option>
        </select>
        <button class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium hover:bg-slate-200 transition">Filter</button>
    </form>
</div>

@if ($pesan->count())
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-5 py-3.5 font-medium">Pengirim</th>
                <th class="px-5 py-3.5 font-medium">Subjek</th>
                <th class="px-5 py-3.5 font-medium">Waktu</th>
                <th class="px-5 py-3.5 font-medium">Status</th>
                <th class="px-5 py-3.5 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($pesan as $item)
                <tr class="hover:bg-slate-50 transition {{ $item->is_read ? '' : 'bg-brand-50/40 font-medium' }}">
                    <td class="px-5 py-4">
                        <p class="text-slate-800">{{ $item->nama }}</p>
                        <p class="text-xs text-slate-400">{{ $item->email }}</p>
                    </td>
                    <td class="px-5 py-4 text-slate-600 max-w-[240px] truncate">{{ $item->subjek ?: '(tanpa subjek)' }}</td>
                    <td class="px-5 py-4 text-slate-500">{{ $item->created_at->diffForHumans() }}</td>
                    <td class="px-5 py-4">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $item->is_read ? 'bg-slate-100 text-slate-500' : 'bg-amber-100 text-amber-700' }}">
                            {{ $item->is_read ? 'Dibaca' : 'Baru' }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.kontak.show', $item) }}" class="text-slate-400 hover:text-brand-600" title="Baca"><i class="ph ph-envelope-open text-xl"></i></a>
                            <form method="POST" action="{{ route('admin.kontak.toggle-read', $item) }}">
                                @csrf @method('PATCH')
                                <button class="text-slate-400 hover:text-amber-600" title="Tandai baca/belum"><i class="ph ph-check-square text-xl"></i></button>
                            </form>
                            <form method="POST" action="{{ route('admin.kontak.destroy', $item) }}" onsubmit="return confirm('Hapus pesan ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-400 hover:text-red-600" title="Hapus"><i class="ph ph-trash text-xl"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $pesan->links() }}</div>
@else
<div class="text-center py-20 bg-white rounded-xl border border-slate-200">
    <i class="ph ph-envelope-simple text-6xl text-slate-300"></i>
    <h3 class="mt-4 font-heading font-bold text-xl text-slate-600">Tidak ada pesan</h3>
    <p class="mt-2 text-sm text-slate-400">Pesan dari form kontak publik akan muncul di sini.</p>
</div>
@endif
@endsection
