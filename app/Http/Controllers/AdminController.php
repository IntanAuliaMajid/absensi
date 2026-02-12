<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Matakuliah;
use App\Models\Dosen;
use App\Models\Pertemuan;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // ========== DASHBOARD ==========
    public function dashboard()
    {
        $stats = [
            'total_users' => \App\Models\User::count(),
            'total_dosen' => Dosen::count(),
            'total_kelas' => Kelas::count(),
            'total_matakuliah' => Matakuliah::count(),
            'total_pertemuan' => Pertemuan::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    // ========== PERMISSION MANAGEMENT ==========
    public function permissionIndex()
    {
        $permissions = Permission::paginate(15);
        return view('admin.permissions.index', compact('permissions'));
    }

    public function createPermission()
    {
        return view('admin.permissions.create');
    }

    public function storePermission(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:permissions|max:255',
            'guard_name' => 'required|string|max:255',
        ]);

        Permission::create([
            'name' => $validated['name'],
            'guard_name' => $validated['guard_name'],
        ]);

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission berhasil ditambahkan');
    }

    public function editPermission($id)
    {
        $permission = Permission::findOrFail($id);
        return view('admin.permissions.edit', compact('permission'));
    }

    public function updatePermission(Request $request, $id)
    {
        $permission = Permission::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:permissions,name,' . $id,
            'guard_name' => 'required|string|max:255',
        ]);

        $permission->update($validated);

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission berhasil diupdate');
    }

    public function deletePermission($id)
    {
        $permission = Permission::findOrFail($id);
        $permission->delete();

        return redirect()->route('admin.permissions.index')
            ->with('success', 'Permission berhasil dihapus');
    }

    // ========== CLASS MANAGEMENT ==========
    public function kelasIndex()
    {
        $kelas = Kelas::with('matakuliah', 'dosen')->paginate(15);
        return view('admin.kelas.index', compact('kelas'));
    }

    public function createKelas()
    {
        $matakuliah = Matakuliah::all();
        $dosen = Dosen::all();
        return view('admin.kelas.create', compact('matakuliah', 'dosen'));
    }

    public function storeKelas(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:100',
            'matakuliah_id' => 'required|exists:matakuliah,id',
            'dosen_id' => 'required|exists:dosen,id',
        ]);

        Kelas::create($validated);

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan');
    }

    public function editKelas($id)
    {
        $kelas = Kelas::findOrFail($id);
        $matakuliah = Matakuliah::all();
        $dosen = Dosen::all();

        return view('admin.kelas.edit', compact('kelas', 'matakuliah', 'dosen'));
    }

    public function updateKelas(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:100',
            'matakuliah_id' => 'required|exists:matakuliah,id',
            'dosen_id' => 'required|exists:dosen,id',
        ]);

        $kelas->update($validated);

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil diupdate');
    }

    public function deleteKelas($id)
    {
        $kelas = Kelas::findOrFail($id);

        // Check if kelas has KRS or Pertemuan
        if ($kelas->krs()->count() > 0 || $kelas->pertemuans()->count() > 0) {
            return redirect()->route('admin.kelas.index')
                ->with('error', 'Tidak bisa menghapus kelas yang sudah memiliki data KRS atau pertemuan');
        }

        $kelas->delete();

        return redirect()->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil dihapus');
    }

    // ========== ROLE MANAGEMENT ==========
    public function roleIndex()
    {
        $roles = Role::paginate(15);
        return view('admin.roles.index', compact('roles'));
    }

    public function editRolePermissions($id)
    {
        $role = Role::findOrFail($id);
        $permissions = Permission::all();
        $rolePermissions = $role->permissions()->pluck('id')->toArray();

        return view('admin.roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function updateRolePermissions(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $validated = $request->validate([
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $permissions = Permission::whereIn('id', $validated['permissions'] ?? [])->get();
        $role->syncPermissions($permissions);

        return redirect()->route('admin.roles.index')
            ->with('success', "Permission untuk role {$role->name} berhasil diupdate");
    }

    // Role CRUD: create, store, delete
    public function createRole()
    {
        return view('admin.roles.create');
    }

    public function storeRole(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name|max:255',
        ]);

        Role::create([
            'name' => $validated['name'],
        ]);

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role berhasil ditambahkan');
    }

    public function deleteRole($id)
    {
        $role = Role::findOrFail($id);

        // Prevent deletion of super-admin role if needed
        if ($role->name === 'admin') {
            return redirect()->route('admin.roles.index')
                ->with('error', 'Role admin tidak dapat dihapus');
        }

        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role berhasil dihapus');
    }

    // Edit role name
    public function editRoleName($id)
    {
        $role = Role::findOrFail($id);
        return view('admin.roles.edit_name', compact('role'));
    }

    public function updateRoleName(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $id,
        ]);

        $role->name = $validated['name'];
        $role->save();

        return redirect()->route('admin.roles.index')
            ->with('success', 'Role berhasil diupdate');
    }
}
