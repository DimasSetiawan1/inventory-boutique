<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\File;

class AdminController extends Controller
{
    public function index()
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        $admins = DB::table('users')->orderBy('id', 'asc')->get();

        return view('admin.index', compact('admins'));
    }

    public function store(Request $request)
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:4',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $photoName = null;
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $extension = strtolower($photo->getClientOriginalExtension());
            if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                return back()->with('error', 'Format file tidak diizinkan! Hanya JPG, JPEG, PNG, dan WEBP.');
            }
            $photoName = bin2hex(random_bytes(16)) . '.' . $extension;
            $photo->move(public_path('uploads/profiles'), $photoName);
        }

        DB::table('users')->insert([
            'name' => $request->name,
            'username' => $request->username,
            'password' => password_hash($request->password, PASSWORD_BCRYPT),
            'photo' => $photoName,
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Admin berhasil ditambahkan!']);
        }
        return redirect('/admin')->with('success', 'Admin berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $updateData = [
            'name' => strip_tags($request->name),
            'username' => strip_tags($request->username),
            'updated_at' => now()
        ];

        if ($request->filled('password')) {
            $updateData['password'] = password_hash($request->password, PASSWORD_BCRYPT);
        }

        if ($request->hasFile('photo')) {
            $user = DB::table('users')->where('id', $id)->first();
            if ($user && $user->photo) {
                $oldPhoto = public_path('uploads/profiles/' . $user->photo);
                if (File::exists($oldPhoto)) {
                    File::delete($oldPhoto);
                }
            }

            $photo = $request->file('photo');
            $extension = strtolower($photo->getClientOriginalExtension());
            if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                return back()->with('error', 'Format file tidak diizinkan! Hanya JPG, JPEG, PNG, dan WEBP.');
            }
            $photoName = bin2hex(random_bytes(16)) . '.' . $extension;
            $photo->move(public_path('uploads/profiles'), $photoName);
            $updateData['photo'] = $photoName;
            
            // Perbarui session jika yang diedit adalah akun yang sedang login
            if (Session::get('user_id') == $id) {
                Session::put('user_photo', $photoName);
            }
        }

        DB::table('users')->where('id', $id)->update($updateData);

        // Jika user mengubah nama/password-nya sendiri, session nama juga diupdate
        if (Session::get('user_id') == $id) {
            Session::put('user_name', $request->name);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Data admin berhasil diperbarui!']);
        }
        return redirect('/admin')->with('success', 'Data admin berhasil diperbarui!');
    }

    public function destroy($id)
    {
        if (!Session::has('user_id')) {
            return redirect('/');
        }

        if (Session::get('user_id') != $id) {
            return redirect('/admin')->with('error', 'Anda hanya dapat menghapus akun Anda sendiri!');
        }

        $user = DB::table('users')->where('id', $id)->first();
        if ($user && $user->photo) {
            $photoPath = public_path('uploads/profiles/' . $user->photo);
            if (File::exists($photoPath)) {
                File::delete($photoPath);
            }
        }

        DB::table('users')->where('id', $id)->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Admin berhasil dihapus!']);
        }
        return redirect('/admin')->with('success', 'Admin berhasil dihapus!');
    }
}
