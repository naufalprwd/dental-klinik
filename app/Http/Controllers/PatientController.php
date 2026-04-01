<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PatientController extends Controller
{
    public function index()
    {
        return view('patients.index');
    }

    public function datapatients(Request $request)
    {
        $data = Patient::select('patients.*');
        
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('full_name', function($row){
                return $row->first_name . ' ' . $row->last_name;
            })
            ->addColumn('birth_date_formatted', function($row){
                return \Carbon\Carbon::parse($row->birth_date)->format('d/m/Y');
            })
            ->addColumn('age', function($row){
                return \Carbon\Carbon::parse($row->birth_date)->age . ' tahun';
            })
            ->addColumn('gender_text', function($row){
                return $row->gender == 'M' ? 'Laki-laki' : 'Perempuan';
            })
            ->addColumn('action', function($row){
                return '<button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-info btn-view" title="Lihat Detail"><i class="fas fa-eye"></i></button>
                       <button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-warning btn-edit" title="Edit"><i class="fas fa-edit"></i></button>
                       <button type="button" onclick="deletePatient('.$row->id.')" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'gender' => 'required|in:M,F',
            'phone_number' => 'required|string|max:15',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string',
        ]);

        if (Patient::create($request->all())) {
            $response = ['status' => TRUE, 'message' => 'Data pasien berhasil disimpan'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Data pasien gagal disimpan']);
    }

    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return response()->json($patient);
    }

    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);
        
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'gender' => 'required|in:M,F',
            'phone_number' => 'required|string|max:15',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string',
        ]);

        if ($patient->update($request->all())) {
            $response = ['status' => TRUE, 'message' => 'Data pasien berhasil diperbarui'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Data pasien gagal diperbarui']);
    }

    public function show($id)
    {
        $patient = Patient::findOrFail($id);
        return response()->json($patient);
    }

    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        
        if ($patient->delete()) {
            $response = ['status' => TRUE, 'message' => 'Data pasien berhasil dihapus'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Data pasien gagal dihapus']);
    }
}