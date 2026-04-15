<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        $Categories = Category::count();
        $Items = Item::count();
        $Users = User::count();

        return view('admin.index', compact(
            'Categories',
            'Items',
            'Users'
        ));
    }

    public function admin()
    {
        $admins = User::where('role', 'admin')->get();
        return view('admin.admin', compact('admins'));
    }

    public function staff()
    {
        $staffs = User::where('role', 'staff')->get();
        return view('admin.staff', compact('staffs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.create-user');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'role' => 'required'
        ]);

        $emailPrefix = substr($request->email, 0, 4);
        $randomNumber = rand(100, 999);

        $plainPassword = $emailPrefix . $randomNumber;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($plainPassword),
            'plain_password' => $plainPassword,
            'is_default_password' => true
        ]);

        return $request->from === 'staff'
            ? redirect('/admin/staff?from=staff')->with('success', 'Akun berhasil dibuat. Password: ' . $plainPassword)
            : redirect('/admin/admin?from=admin')->with('success', 'Akun berhasil dibuat. Password: ' . $plainPassword);
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $admin = User::findOrFail($id);
        return view('admin.edit-user', compact('admin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable'
        ]);

        $user = User::findOrFail($id);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
            $data['is_default_password'] = false; 
            $data['plain_password'] = null;
        }

        $user->update($data);

        return redirect('/admin/admin?from=admin')->with('success', 'Akun berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return $request->from === 'staff'
            ? redirect('/admin/staff?from=staff')->with('success', 'Akun berhasil dihapus')
            : redirect('/admin/admin?from=admin')->with('success', 'Akun berhasil dihapus');
    }


    public function resetPassword($id)
    {
        $user = User::findOrFail($id);

        $emailPrefix = substr($user->email, 0, 4);
        $randomNumber = rand(100, 999);
        $newPassword = $emailPrefix . $randomNumber;

        $user->update([
            'password' => Hash::make($newPassword),
            'plain_password' => $newPassword,
            'is_default_password' => true
        ]);

        return redirect('/admin/staff?from=staff')->with('success', 'Password berhasil direset. Password baru: ' . $newPassword);
    }


}
