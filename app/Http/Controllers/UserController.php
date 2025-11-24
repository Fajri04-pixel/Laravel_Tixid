<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::whereIn('role', ['staff', 'admin'])->get();
        return view('admin.staff.istaf', compact('users'));
    }

    public function datatables()
    {
        $users = User::query();
        return datatables()->of($users)->addIndexColumn()->addColumn('action', function ($staff) {
            $btnEdit = '<a href="' . route('admin.users.estaf', $staff->id) . '" class="btn btn-primary me-2">Edit</a>';
            $btnDelete = '<form action="' . route('admin.users.dstaf', $staff->id) . '" method="POST">
                           ' . @csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger me-2">Hapus</button>
                        </form>';
            return '<div class="d-flex justify-content-center align-items-center gap-2">' . $btnEdit . $btnDelete . '</div>';
        })->rawColumns(['action'])->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function register(Request $request)
    {
        $request->validate([
            'first_name'     => 'required|min:3',
            'last_name'      => 'required|min:3',
            'email'      => 'required|email:dns|unique:users,email',
            'password'       => 'required|min:8'
        ], [
            'first_name.required'   => 'Nama depan harus diisi.',
            'first_name.min'        => 'Nama depan harus terdiri dari minimal 3 karakter.',
            'last_name.required'    => 'Nama belakang harus diisi.',
            'last_name.min'         => 'Nama belakang harus terdiri dari minimal 3 karakter.',
            'email.required'      => 'Email harus diisi.',
            'email.email'         => 'Format email tidak valid.',
            'email.unique'        => 'Email sudah digunakan.',
            'password.required'     => 'Password harus diisi.',
            'password.min'          => 'Password harus terdiri dari minimal 8 karakter.',
        ]);

        $createData = User::create([
            'name'     => $request->first_name . ' ' . $request->last_name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user'
        ]);

        if ($createData) {
            return redirect()->route('login')->with('success', 'Berhasil membuat akun, silahkan login');
        } else {
            return redirect()->route('signup')->with('failed', 'Gagal memproses data!, silahkan coba lagi');
        }
    }

    public function authentication(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ], [
            'email.required' => 'Email harus diisi',
            'password.required' => 'Password harus diisi',
        ]);

        $data = $request->only(['email', 'password']);
        if (Auth::attempt($data)) {
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'berhasil login ');
            } elseif (Auth::user()->role == 'staff') {
                return redirect()->route('staff.dashboard')->with('success', 'berhasil login ');

            } else {
                return redirect()->route('home')->with('success', 'berhasil login ');
            }
        } else {
            return redirect()->back()->with('error', 'gagal pastikan email dan password benar');
        }
    }
    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('logout', 'anda telah logout, silahkan login kembalu');
    }

    public function create()
    {
        return view('admin.staff.cstaf');
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email:dns|unique:users,email',
            'password' => 'required|min:8',
        ], [
            'name.required' => 'nama harus diisi',
            'name.min' => 'nama minimal terdiri dari 3 karakter',
            'email.required' => 'email harus diisi',
            'email.email' => 'format email salah',
            'email.unique' => 'nama email sudah digunakan',
            'password.required' => 'password harus diisi',
            'password.min' => 'password minimal terdiri dari 8 karakter',
        ]);
        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => hash::make($request->password),
            'role' => 'staff'

        ]);
        if ($createData) {
            return redirect()->route('admin.staff.istaf')->with('success', 'berhasil menambahkan data');
        } else {
            return redirect()->back()->with('error', 'gagal menambakan data');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
  public function edit($id)
    {
        $users = User::find($id);
        return view('admin.staff.estaf', compact('users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required'
        ], [
            'name.required' => 'Nama lengkap anda harus diisi',
            'email.required' => 'Email harus diisi'
        ]);
        $updateData = User::where('id', $id)->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        if ($updateData) {
            return redirect()->route('admin.staff.istaf')->with('success', 'Berhasil mengubah data');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        User::where('id',$id)->delete();
        return redirect()->route('admin.users.istaf')->with('success', 'berhasil menghapus data!');
    }

     public function export()
     {
        $fileName = 'data-petugas.xlsx';
        // memproses donwload
        return Excel::download(new UserExport, $fileName);
     }

     public function trash()
    {
        $userTrash = User::onlyTrashed()->get();
        return view('admin.staff.trash', compact('userTrash'));
    }

    public function restore($id)
    {
       $user = User::onlyTrashed()->find($id);
       $user->restore();
         return redirect()->route('admin.users.istaf')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data secara permanen!');
    }


}