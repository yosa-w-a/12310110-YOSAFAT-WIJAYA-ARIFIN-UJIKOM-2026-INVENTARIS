<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,staff',
        ]);

        // 1. Simpan tanpa password dulu untuk mendapatkan ID
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => '', 
            'is_password_change' => false
        ]);

        // 2. Generate password: 4 huruf awal email + id
        $generatedPassword = substr($request->email, 0, 4) . $user->id;

        // 3. Update password yang sudah di-hash
        $user->update([
            'password' => Hash::make($generatedPassword)
        ]);

        // Kirim session flash untuk memunculkan alert JS di view
        return redirect()->route('admin.users.index')
                         ->with('success', 'Akun berhasil dibuat!')
                         ->with('alert_password', "Berhasil! Password akun ini adalah: " . $generatedPassword);
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,staff',
            'new_password' => 'nullable|min:6' // Nullable artinya boleh kosong
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        try {
            // Jika form new_password diisi, ubah password dan set is_password_change = true
            if ($request->filled('new_password')) {
                $user->password = Hash::make($request->new_password);
                $user->is_password_change = true;
            }

            $user->save();

            return redirect()->route('admin.users.index')->with('success', 'Akun berhasil diperbarui!');
        } catch (\Exception $e) {
            dd('Update gagal: ' . $e->getMessage());
        }
    }

    public function destroy($id)
{
    // Menggunakan request()->user()->id sebagai pengganti auth()->id()
    if (request()->user()->id == $id) {
        return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri!');
    }

    // Cari user berdasarkan ID, lalu hapus
    $user = \App\Models\User::findOrFail($id);
    $user->delete();

    return back()->with('success', 'Akun berhasil dihapus.');
}

    public function exportExcel()
    {
        return Excel::download(new UsersExport, 'data_users.xlsx');
    }
}