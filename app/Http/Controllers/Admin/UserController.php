<?php

// [Anggota 4] Manajemen akun (CRUD admin / staff / user) — khusus Admin

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\UserRequest;
use App\Models\StaffAuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::withCount('bookings')
            ->when($request->q, fn ($q, $term) => $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")))
            ->when(in_array($request->role, User::ROLES, true), fn ($q) => $q->where('role', $request->role))
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'staff' THEN 2 ELSE 3 END")
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $counts = User::selectRaw('role, COUNT(*) as total')->groupBy('role')->pluck('total', 'role');

        return view('admin.akun.index', compact('users', 'counts'));
    }

    public function create(): View
    {
        return view('admin.akun.form', ['user' => new User(['role' => 'user'])]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        StaffAuditLog::record('user.create', "Membuat akun {$user->email} dengan role {$user->role}.");

        return redirect()->route('admin.akun.index')->with('success', 'Akun berhasil dibuat.');
    }

    public function edit(User $akun): View
    {
        return view('admin.akun.form', ['user' => $akun]);
    }

    public function update(UserRequest $request, User $akun): RedirectResponse
    {
        // admin tidak boleh menurunkan role dirinya sendiri (mencegah terkunci dari panel)
        if ($akun->is($request->user()) && $request->role !== 'admin') {
            return back()->withInput()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $oldRole = $akun->role;
        $data = $request->safe()->only(['name', 'email', 'phone', 'role']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $akun->update($data);

        StaffAuditLog::record('user.update', "Mengubah akun {$akun->email}".($oldRole !== $akun->role ? " (role {$oldRole} → {$akun->role})" : '').($request->filled('password') ? ', kata sandi direset' : '').'.');

        return redirect()->route('admin.akun.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Request $request, User $akun): RedirectResponse
    {
        if ($akun->is($request->user())) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }
        if ($akun->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu admin.');
        }

        $email = $akun->email;
        $akun->delete();   // booking milik user tetap ada (user_id -> null)
        StaffAuditLog::record('user.delete', "Menghapus akun {$email}.");

        return back()->with('success', 'Akun dihapus.');
    }
}
