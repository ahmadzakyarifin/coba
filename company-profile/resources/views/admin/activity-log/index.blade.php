@extends('layouts.admin')

@section('title', 'Activity Log')

@section('content')
<form method="GET" action="{{ route('admin.activity-log.index') }}" class="flex flex-wrap items-center gap-2 mb-6 bg-white rounded-xl border border-slate-200 p-4">
    <select name="user_id" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
        <option value="">Semua Pengguna</option>
        @foreach ($users as $user)
            <option value="{{ $user->id }}" @selected($filters['user_id'] ?? '' == $user->id)>{{ $user->name }}</option>
        @endforeach
    </select>
    <select name="module" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
        <option value="">Semua Modul</option>
        @foreach ($modules as $module)
            <option value="{{ $module }}" @selected(($filters['module'] ?? '') === $module)>{{ ucfirst($module) }}</option>
        @endforeach
    </select>
    <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
    <span class="text-slate-400 text-sm">s.d.</span>
    <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
    <button class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700 transition">Filter</button>
    @if ($filters)
        <a href="{{ route('admin.activity-log.index') }}" class="text-sm text-slate-400 hover:text-slate-600">Reset</a>
    @endif
</form>

@if ($logs->count())
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-5 py-3.5 font-medium">Waktu</th>
                <th class="px-5 py-3.5 font-medium">Admin</th>
                <th class="px-5 py-3.5 font-medium">Aksi</th>
                <th class="px-5 py-3.5 font-medium">Modul</th>
                <th class="px-5 py-3.5 font-medium">Deskripsi</th>
                <th class="px-5 py-3.5 font-medium">IP</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($logs as $log)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-5 py-3.5 text-slate-500 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-5 py-3.5">
                        <span class="font-medium text-slate-700">{{ $log->user?->name ?? 'Sistem' }}</span>
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">{{ $log->action }}</span>
                    </td>
                    <td class="px-5 py-3.5 text-slate-500">{{ $log->module ?: '-' }}</td>
                    <td class="px-5 py-3.5 text-slate-500 max-w-[300px] truncate" title="{{ $log->description }}">{{ $log->description }}</td>
                    <td class="px-5 py-3.5 text-slate-400">{{ $log->ip_address }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $logs->links() }}</div>
@else
<div class="text-center py-20 bg-white rounded-xl border border-slate-200">
    <i class="ph ph-clock-counter-clockwise text-6xl text-slate-300"></i>
    <h3 class="mt-4 font-heading font-bold text-xl text-slate-600">Belum ada aktivitas</h3>
</div>
@endif
@endsection
