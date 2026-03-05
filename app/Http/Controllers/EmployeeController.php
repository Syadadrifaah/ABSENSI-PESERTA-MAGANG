<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Models\Position;
use App\Models\KategoriEmployee;

class EmployeeController extends Controller
{
    //
    // public function index(Request $request)
    // {
    //     $query = Employee::with(['user.role','kategori']);
    //     $users = User::all();
    //     $catogories = KategoriEmployee::all();

    //     if ($request->filled('search')) {
    //         $query->where(function ($q) use ($request) {
    //             $q->where('name', 'like', '%' . $request->search . '%')
    //             ->orWhere('nip', 'like', '%' . $request->search . '%');
    //         });
    //     }

    //     if ($request->filled('role_id')) {
    //         $query->whereHas('user', function ($q) use ($request) {
    //             $q->where('role_id', $request->role_id);
    //         });
    //     }

    //     $employees = Employee::with('user.role')
    //         ->orderBy('name')
    //         ->paginate(10)
    //         ->withQueryString();
    //     $roles = Role::orderBy('name')->get();

    //     return view('employees.index', compact('employees', 'roles','users','catogories'));
    // }


    public function index(Request $request)
{
    $users = User::all();
    $categories = KategoriEmployee::all();
    $roles = Role::orderBy('name')->get();
    $positions = Position::orderBy('level')->get(); // WAJIB ADA

    $query = Employee::with(['user.role', 'kategori','position:id,name,level']);

    if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->search . '%');
        });
    }

    if ($request->filled('role_id')) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('role_id', $request->role_id);
        });
    }

$employees = Employee::paginate(10);    
$roles      = Role::all();
    $users      = User::all();
    $categories = KategoriEmployee::all();
    $positions  = Position::all();

    return view('employees.index', compact(
        'employees',
        'roles',
        'users',
        'categories',
        'positions'
    ));
}

    public function store(Request $request)
    {
        $request->validate(
            [
                'user_id' => 'nullable|unique:employees,user_id',
                'name' => 'required',
                'position_id' => 'nullable',
                'department' => 'required',
                'email' => 'required|email',
                'phone' => 'required',
                'kategori_id' => 'nullable|exists:kategori_employees,id',
            ],
                [
                    'user_id.unique' => 'User ini sudah terhubung dengan pegawai lain.',
                    'name.required' => 'Nama pegawai wajib diisi.',
                    'position_id.required' => 'Posisi wajib diisi.',
                    'department.required' => 'Departemen wajib diisi.',
                    'email.required' => 'Email wajib diisi.',
                    'email.email' => 'Format email tidak valid.',
                    'phone.required' => 'Nomor telepon wajib diisi.',
                    'kategori_id.exists' => 'Kategori tidak valid.',
                ]
            );

            Employee::create([
                'user_id' => $request->user_id,
                'kategori_id' => $request->kategori_id,
                'name' => $request->name,
                'position_id' => null,
                'department' => $request->department,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);

        return back()->with('success', 'Pegawai berhasil ditambahkan');
    }


    


    public function update(Request $request, $id)
    {
        try {
            $employee = Employee::findOrFail($id);

            $request->validate([
                'user_id' => 'nullable|unique:employees,user_id,' . $employee->id,
                'name' => 'required',
                'position_id' => 'nullable',
                'department' => 'required',
                'email' => 'required|email',
                'phone' => 'required',
                'kategori_id' => 'nullable|exists:kategori_employees,id',
            ]);

            $employee->update([
                'user_id' => $request->user_id,
                'kategori_id' => $request->kategori_id,
                'name' => $request->name,
                'position_id' => $request->position_id,
                'department' => $request->department,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);

            return back()->with('success', 'Data pegawai berhasil diperbarui');

        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }


    public function destroy($id)
    {
        Employee::findOrFail($id)->delete();
        return back()->with('success','Pegawai dihapus');
    }
}
