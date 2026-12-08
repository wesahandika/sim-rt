<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:80', 'unique:roles,label'],
            'access_level' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_PETUGAS])],
        ], [
            'label.required' => 'Nama role wajib diisi.',
            'label.unique' => 'Nama role tersebut sudah ada.',
            'access_level.in' => 'Tingkat akses harus Admin atau Petugas.',
        ]);

        $label = trim($validated['label']);
        $baseSlug = Str::slug($label, '_');
        if ($baseSlug === '' || in_array($baseSlug, [User::ROLE_SUPER_ADMIN, 'superadmin'], true)) {
            $baseSlug = 'role_'.Str::lower(Str::random(4));
        }

        $slug = substr($baseSlug, 0, 35);
        $counter = 1;
        while (Role::where('slug', $slug)->exists()) {
            $slug = substr($baseSlug, 0, 30).'_'.$counter;
            $counter++;
        }

        $role = Role::create([
            'slug' => $slug,
            'label' => $label,
            'access_level' => $validated['access_level'],
            'is_system' => false,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Role "'.$role->label.'" berhasil ditambahkan.',
                'role' => $role,
            ], 201);
        }

        return back()->with('success', 'Role "'.$role->label.'" berhasil ditambahkan.');
    }

    public function destroy(Request $request, Role $role): JsonResponse|RedirectResponse
    {
        if ($role->is_system) {
            return $this->errorResponse($request, 'Role bawaan sistem tidak dapat dihapus.');
        }

        $dipakai = User::where('role', $role->slug)->count();
        if ($dipakai > 0) {
            return $this->errorResponse($request, 'Role "'.$role->label.'" masih digunakan oleh '.$dipakai.' pengguna.');
        }

        $label = $role->label;
        $role->delete();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Role "'.$label.'" berhasil dihapus.',
            ]);
        }

        return back()->with('success', 'Role "'.$label.'" berhasil dihapus.');
    }

    private function errorResponse(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $message], 422);
        }

        return back()->with('error', $message);
    }
}
