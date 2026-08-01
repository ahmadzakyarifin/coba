@extends('layouts.admin')

@section('title', 'Manajemen Admin')

@section('content')
<div class="flex items-center justify-between mb-6">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama/email..." class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
        <button class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-medium hover:bg-slate-200 transition">Cari</button>
    </form>
    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-700 transition">
        <i class="ph ph-plus"></i> Tambah Admin
    </a>
</div>

@if ($users->count())
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-5 py-3.5 font-medium">Nama</th>
                <th class="px-5 py-3.5 font-medium">Email</th>
                <th class="px-5 py-3.5 font-medium">Role</th>
                <th class="px-5 py-3.5 font-medium">Login Terakhir</th>
                <th class="px-5 py-3.5 font-medium">Status</th>
                <th class="px-5 py-3.5 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($users as $user)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-brand-100 flex items-center justify-center font-bold text-brand-700 text-sm">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                            <span class="font-semibold text-slate-800">{{ $user->name }}</span>
                            @if ($user->id === auth()->id())
                                <span class="text-xs text-slate-400">(Anda)</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-5 py-4 text-slate-500">{{ $user->email }}</td>
                    <td class="px-5 py-4">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $user->isSuperAdmin() ? 'bg-brand-100 text-brand-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ $user->role?->label ?? $user->role?->name ?? '-' }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-slate-500">{{ $user->last_login_at?->diffForHumans() ?: 'Belum pernah' }}</td>
                    <td class="px-5 py-4">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        @if ($user->must_change_password)
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-amber-100 text-amber-700 ml-1">Ganti PW</span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="text-slate-400 hover:text-brand-600" title="Edit"><i class="ph ph-pencil-simple text-xl"></i></a>
                            @if ($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}">
                                    @csrf @method('PATCH')
                                    <button class="{{ $user->is_active ? 'text-amber-500 hover:text-amber-700' : 'text-green-500 hover:text-green-700' }}" title="{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <i class="ph {{ $user->is_active ? 'ph-user-minus' : 'ph-user-plus' }} text-xl"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ $user->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="text-red-400 hover:text-red-600" title="Hapus"><i class="ph ph-trash text-xl"></i></button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $users->links() }}</div>
@else
<div class="text-center py-20 bg-white rounded-xl border border-slate-200">
    <i class="ph ph-user-gear text-6xl text-slate-300"></i>
    <h3 class="mt-4 font-heading font-bold text-xl text-slate-600">Belum ada admin</h3>
</div>
@endif
@endsection
