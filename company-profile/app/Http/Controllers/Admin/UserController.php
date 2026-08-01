<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::with('role');

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->q.'%')
                    ->orWhere('email', 'like', '%'.$request->q.'%');
            });
        }

        return view('admin.users.index', [
            'users' => $query->orderBy('id')->paginate(10)->withQueryString(),
            'q' => $request->q,
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => Role::all(),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['password', 'password_confirmation']);
        $data['password'] = $request->password;
        $data['is_active'] = $request->boolean('is_active', true);
        $data['must_change_password'] = $request->boolean('must_change_password');

        $user = User::create($data);

        ActivityLogger::log('user_created', 'users', "Akun admin dibuat: {$user->email} (role: {$user->role?->name})");

        return redirect()->route('admin.users.index')->with('success', 'Akun admin berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', [
            'user' => $user,
            'roles' => Role::all(),
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $data = $request->safe()->except(['password', 'password_confirmation']);
        $data['is_active'] = $request->boolean('is_active', $user->is_active);
        $data['must_change_password'] = $request->boolean('must_change_password', $user->must_change_password);

        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        // super admin terakhir tidak boleh di-nonaktifkan/diturunkan
        if ($user->isSuperAdmin() && (! $data['is_active'] || ($data['role_id'] ?? null) !== $user->role_id)) {
            $superAdmins = User::whereHas('role', fn ($q) => $q->where('name', 'super_admin'))->count();
            if ($superAdmins <= 1) {
                return back()->withErrors(['role_id' => 'Tidak dapat menonaktifkan/mengubah Super Admin terakhir.']);
            }
        }

        $user->update($data);

        ActivityLogger::log('user_role_changed', 'users', "Akun admin diubah: {$user->email}");

        return redirect()->route('admin.users.index')->with('success', 'Akun admin berhasil diperbarui.');
    }

    public function toggleActive(User $user): RedirectResponse
    {
        if ($user->isSuperAdmin() && $user->is_active) {
            $superAdmins = User::whereHas('role', fn ($q) => $q->where('name', 'super_admin'))->count();
            if ($superAdmins <= 1) {
                return back()->withErrors(['role_id' => 'Tidak dapat menonaktifkan Super Admin terakhir.']);
            }
        }

        $user->update(['is_active' => ! $user->is_active]);

        ActivityLogger::log('user_role_changed', 'users', "Status akun {$user->email}: ".($user->is_active ? 'aktif' : 'nonaktif'));

        return back()->with('success', 'Status akun diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun sendiri.']);
        }

        if ($user->isSuperAdmin()) {
            $superAdmins = User::whereHas('role', fn ($q) => $q->where('name', 'super_admin'))->count();
            if ($superAdmins <= 1) {
                return back()->withErrors(['user' => 'Tidak dapat menghapus Super Admin terakhir.']);
            }
        }

        $email = $user->email;
        $user->delete();

        ActivityLogger::log('user_deleted', 'users', "Akun admin dihapus: {$email}");

        return back()->with('success', 'Akun admin berhasil dihapus.');
    }
}
