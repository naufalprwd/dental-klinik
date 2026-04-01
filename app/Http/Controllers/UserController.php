<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index');
    }

    public function datausers(Request $request)
    {
        $data = User::select('users.*');
        
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('full_name', function($row){
                return $row->first_name . ' ' . $row->last_name;
            })
            ->addColumn('role_badge', function($row){
                $badges = [
                    'admin' => '<span class="badge badge-danger"><i class="fas fa-user-shield"></i> Admin</span>',
                    'doctor' => '<span class="badge badge-info"><i class="fas fa-user-md"></i> Dokter</span>',
                    'resepsionis' => '<span class="badge badge-success"><i class="fas fa-user"></i> Resepsionis</span>'
                ];
                return $badges[$row->role] ?? '<span class="badge badge-secondary">'.$row->role.'</span>';
            })
            ->addColumn('action', function($row){
                $viewBtn = '<button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-info btn-view" title="Lihat Detail"><i class="fas fa-eye"></i></button>';
                $editBtn = '<button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-warning btn-edit" title="Edit"><i class="fas fa-edit"></i></button>';
                
                // Tidak bisa hapus user yang sedang login
                if($row->id != auth()->id()) {
                    $deleteBtn = '<button type="button" onclick="deleteUser('.$row->id.')" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>';
                } else {
                    $deleteBtn = '';
                }
                
                return $viewBtn . ' ' . $editBtn . ' ' . $deleteBtn;
            })
            ->rawColumns(['role_badge', 'action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'role' => 'required|in:admin,doctor,resepsionis'
        ]);

        if (User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'role' => $request->role,
            'email_verified_at' => now()
        ])) {
            $response = ['status' => TRUE, 'message' => 'Pengguna berhasil ditambahkan'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Pengguna gagal ditambahkan']);
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,'.$user->id,
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'role' => 'required|in:admin,doctor,resepsionis',
            'password' => 'nullable|string|min:8|confirmed'
        ]);

        $updateData = [
            'username' => $request->username,
            'email' => $request->email,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'role' => $request->role
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        if ($user->update($updateData)) {
            $response = ['status' => TRUE, 'message' => 'Pengguna berhasil diperbarui'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Pengguna gagal diperbarui']);
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        if($user->id === auth()->id()) {
            return response()->json(['status' => FALSE, 'message' => 'Tidak dapat menghapus akun yang sedang digunakan'], 403);
        }
        
        if ($user->delete()) {
            $response = ['status' => TRUE, 'message' => 'Pengguna berhasil dihapus'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Pengguna gagal dihapus']);
    }
}