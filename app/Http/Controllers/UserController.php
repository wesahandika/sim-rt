<?php

namespace App\Http\Controllers;

use App\Models\Jabatan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public const DEFAULT_RESET_PASSWORD = '12345';

    public function index(Request $request): View
    {
        $actor = $request->user();
        $search = $request->string('search')->toString();

        $users = User::query()
            ->withCount('barangs')
            // Super Admin disembunyikan sepenuhnya jika yang login bukan Super Admin
            ->when(! $actor->isSuperAdmin(), function ($query): void {
                $query->where('role', '!=', User::ROLE_SUPER_ADMIN);
            })
            ->when(filled($search), function ($query) use ($search): void {
                $term = '%'.trim($search).'%';
                $query->where(function ($q) use ($term): void {
                    $q->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('jabatan', 'like', $term);
                });
            })
            ->orderByRaw("CASE WHEN role = 'super_admin' THEN 0 WHEN role = 'admin' THEN 1 ELSE 2 END")
            ->orderBy('name')
            ->get();

        return view('users.index', compact('users', 'search'));
    }

    public function create(Request $request): View
    {
        return view('users.form', [
            'userItem' => new User(['role' => User::ROLE_PETUGAS, 'is_active' => true]),
            'isEdit' => false,
            'isTargetSuperAdmin' => false,
            'roles' => Role::selectableOptions(),
            'roleRecords' => Role::orderByDesc('is_system')->orderBy('label')->get(),
            'jabatans' => Jabatan::orderBy('nama_jabatan')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $allowedRoles = array_keys(Role::selectableOptions());

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', Rule::in($allowedRoles)],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'password' => ['required', 'string', 'min:5', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'role.required' => 'Role pengguna wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 5 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        User::create($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun pengguna "'.$validated['name'].'" berhasil ditambahkan.');
    }

    public function edit(Request $request, User $user): View
    {
        $this->guardTargetVisibility($request->user(), $user);

        return view('users.form', [
            'userItem' => $user,
            'isEdit' => true,
            'isTargetSuperAdmin' => $user->isSuperAdmin(),
            'roles' => $user->isSuperAdmin()
                ? [User::ROLE_SUPER_ADMIN => User::ROLES[User::ROLE_SUPER_ADMIN]]
                : Role::selectableOptions(),
            'roleRecords' => Role::orderByDesc('is_system')->orderBy('label')->get(),
            'jabatans' => Jabatan::orderBy('nama_jabatan')->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        $this->guardTargetVisibility($actor, $user);

        $allowedRoles = $user->isSuperAdmin()
            ? [User::ROLE_SUPER_ADMIN]
            : array_keys(Role::selectableOptions());

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in($allowedRoles)],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:25'],
            'password' => ['nullable', 'string', 'min:5', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'role.in' => 'Anda tidak memiliki hak untuk menetapkan role tersebut.',
            'password.min' => 'Kata sandi baru minimal 5 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $isSelf = $actor->id === $user->id;
        $isActive = $request->boolean('is_active');

        // Akun Super Admin selalu tetap Super Admin & Aktif
        if ($user->isSuperAdmin()) {
            $validated['role'] = User::ROLE_SUPER_ADMIN;
            $validated['is_active'] = true;
        } elseif ($isSelf && (! $isActive || $validated['role'] !== $actor->role)) {
            return back()
                ->withInput()
                ->withErrors(['role' => 'Anda tidak dapat menonaktifkan atau menurunkan role akun sendiri.']);
        } else {
            $validated['is_active'] = $isActive;
        }

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'Data pengguna "'.$user->name.'" berhasil diperbarui.');
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        $this->guardTargetVisibility($actor, $user);

        if ($actor->id === $user->id) {
            return back()->with('error', 'Untuk mengganti kata sandi akun Anda sendiri, gunakan kolom Kata Sandi Baru di form Edit.');
        }

        $user->update([
            'password' => self::DEFAULT_RESET_PASSWORD,
        ]);

        return back()->with(
            'success',
            'Password akun "'.$user->name.'" berhasil direset menjadi: '.self::DEFAULT_RESET_PASSWORD
        );
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        $this->guardTargetVisibility($actor, $user);

        if ($actor->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'Akun Super Admin dilindungi permanen dan tidak dapat dihapus.');
        }

        $nama = $user->name;
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Pengguna "'.$nama.'" berhasil dihapus.');
    }

    /**
     * @return array<string, string>
     */
    private function nonSuperAdminRoles(): array
    {
        return [
            User::ROLE_ADMIN => User::ROLES[User::ROLE_ADMIN],
            User::ROLE_PETUGAS => User::ROLES[User::ROLE_PETUGAS],
        ];
    }

    private function guardTargetVisibility(User $actor, User $target): void
    {
        // Admin tidak boleh mendeteksi, melihat, mengedit, mereset, atau menghapus Super Admin
        if ($target->isSuperAdmin() && ! $actor->isSuperAdmin()) {
            abort(404);
        }
    }
}
