<?php

namespace App\Http\Controllers;

use App\Models\Aktivitas;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->input('q', ''));
        $role = $request->input('role');
        $status = $request->input('status');

        $query = User::query()->withCount(['suratMasuk', 'suratKeluar', 'aktivitas']);

        if ($q !== '') {
            $term = '%' . addcslashes($q, '\\%_') . '%';
            $query->where(function ($sub) use ($term) {
                $sub->where('name', 'like', $term)
                    ->orWhere('username', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('jabatan', 'like', $term);
            });
        }

        if (in_array($role, [User::ROLE_ADMIN, User::ROLE_USER], true)) {
            $query->where('role', $role);
        }

        if (in_array($status, [User::STATUS_PENDING, User::STATUS_ACTIVE, User::STATUS_SUSPENDED], true)) {
            $query->where('status', $status);
        }

        $users = $query->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'active' THEN 1 ELSE 2 END")
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $pendingCount = User::where('status', User::STATUS_PENDING)->count();

        return view('users.index', compact('users', 'pendingCount', 'q', 'role', 'status'));
    }

    public function create(): View
    {
        return view('users.form', ['user' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'username' => ['required', 'string', 'min:4', 'max:60', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_USER])],
            'status' => ['required', Rule::in([User::STATUS_ACTIVE, User::STATUS_PENDING, User::STATUS_SUSPENDED])],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = new User([
            'name' => trim($validated['name']),
            'username' => Str::lower(trim($validated['username'])),
            'email' => Str::lower(trim($validated['email'])),
            'jabatan' => isset($validated['jabatan']) ? trim($validated['jabatan']) : null,
            'password' => Hash::make($validated['password']),
        ]);
        $user->role = $validated['role'];
        $user->status = $validated['status'];
        if ($validated['status'] === User::STATUS_ACTIVE) {
            $user->approved_by = Auth::id();
            $user->approved_at = now();
        }
        $user->save();

        ActivityLogger::log(
            'create',
            'users',
            'Menambahkan akun pengguna "' . $user->username . '" (role: ' . $user->role . ', status: ' . $user->status . ').',
            $user->id
        );

        return redirect()->route('users.index')->with('success', 'Pengguna "' . $user->name . '" berhasil ditambahkan.');
    }

    public function show(User $user): View
    {
        $activities = Aktivitas::where('user_id', $user->id)
            ->latest('created_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'surat_masuk' => $user->suratMasuk()->count(),
            'surat_keluar' => $user->suratKeluar()->count(),
            'aktivitas' => $user->aktivitas()->count(),
        ];

        return view('users.show', compact('user', 'activities', 'stats'));
    }

    public function edit(User $user): View
    {
        return view('users.form', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'username' => [
                'required',
                'string',
                'min:4',
                'max:60',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_USER])],
            'status' => ['required', Rule::in([User::STATUS_ACTIVE, User::STATUS_PENDING, User::STATUS_SUSPENDED])],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        if ($user->id === Auth::id()) {
            if ($validated['role'] !== User::ROLE_ADMIN) {
                return back()->withInput()->withErrors(['role' => 'Anda tidak dapat menurunkan role akun Anda sendiri.']);
            }
            if ($validated['status'] !== User::STATUS_ACTIVE) {
                return back()->withInput()->withErrors(['status' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
            }
        }

        $user->fill([
            'name' => trim($validated['name']),
            'username' => Str::lower(trim($validated['username'])),
            'email' => Str::lower(trim($validated['email'])),
            'jabatan' => isset($validated['jabatan']) ? trim($validated['jabatan']) : null,
        ]);

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->role = $validated['role'];
        $user->status = $validated['status'];
        if ($validated['status'] === User::STATUS_ACTIVE && ! $user->approved_at) {
            $user->approved_by = Auth::id();
            $user->approved_at = now();
        }
        $user->save();

        ActivityLogger::log(
            'update',
            'users',
            'Memperbarui akun pengguna "' . $user->username . '" (role: ' . $user->role . ', status: ' . $user->status . ').',
            $user->id
        );

        return redirect()->route('users.index')->with('success', 'Data pengguna "' . $user->name . '" berhasil diperbarui.');
    }

    public function approve(User $user): RedirectResponse
    {
        $user->role = $user->role ?: User::ROLE_USER;
        $user->status = User::STATUS_ACTIVE;
        $user->approved_by = Auth::id();
        $user->approved_at = now();
        $user->save();

        ActivityLogger::log(
            'approve_user',
            'users',
            'Menyetujui dan mengaktifkan akun pengguna "' . $user->username . '".',
            $user->id
        );

        return back()->with('success', 'Akun "' . $user->name . '" telah disetujui dan diaktifkan.');
    }

    public function suspend(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['user' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        $user->status = User::STATUS_SUSPENDED;
        $user->save();

        ActivityLogger::log(
            'suspend_user',
            'users',
            'Menonaktifkan akun pengguna "' . $user->username . '".',
            $user->id
        );

        return back()->with('success', 'Akun "' . $user->name . '" telah dinonaktifkan.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        if ($user->isAdmin() && User::where('role', User::ROLE_ADMIN)->where('status', User::STATUS_ACTIVE)->count() <= 1) {
            return back()->withErrors(['user' => 'Minimal harus ada satu Admin aktif di dalam sistem.']);
        }

        $username = $user->username;
        $id = $user->id;
        $user->delete();

        ActivityLogger::log(
            'delete',
            'users',
            'Menghapus akun pengguna "' . $username . '".',
            $id
        );

        return back()->with('success', 'Pengguna "' . $username . '" telah dihapus.');
    }
}
