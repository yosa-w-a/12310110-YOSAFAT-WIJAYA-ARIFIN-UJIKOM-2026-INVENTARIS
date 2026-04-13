<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Validation\Rule;
use App\Exports\StaffUserExport;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    /**
     * Menampilkan form edit profil sendiri
     */
    public function edit()
    {
        $user = Auth::user();
        return view('staff.users.edit', compact('user'));
    }

    /**
     * Proses update profil sendiri
     */
    public function update(Request $request)
    {
        $user = User::findOrFail(Auth::id());

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id),
            ],
            'new_password' => 'nullable|min:6',
        ]);

        $user->fill([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Update password jika diisi
        if ($request->filled('new_password')) {
            $user->password = Hash::make($request->new_password);
            $user->is_password_change = true;
        }

        $user->save();

        return redirect()->route('staff.users.edit')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Export data akun sendiri ke Excel
     */
    public function export()
    {
        $userId = Auth::id();
        return Excel::download(new StaffUserExport($userId), 'akun-saya-' . now()->format('Y-m-d') . '.xlsx');
    }
}

