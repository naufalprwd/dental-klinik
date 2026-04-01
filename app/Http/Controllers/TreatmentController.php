<?php

namespace App\Http\Controllers;

use App\Models\Treatment;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TreatmentController extends Controller
{
    public function index()
    {
        return view('treatments.index');
    }

    public function datatreatments(Request $request)
    {
        $data = Treatment::select('treatments.*');
        
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('cost_formatted', function($row){
                return 'Rp ' . number_format($row->cost, 0, ',', '.');
            })
            ->addColumn('action', function($row){
                return '<button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-info btn-view" title="Lihat Detail"><i class="fas fa-eye"></i></button>
                       <button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-warning btn-edit" title="Edit"><i class="fas fa-edit"></i></button>
                       <button type="button" onclick="deleteTreatment('.$row->id.')" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'cost' => 'required|numeric|min:0'
        ]);

        if (Treatment::create($request->all())) {
            $response = ['status' => TRUE, 'message' => 'Data tindakan berhasil disimpan'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Data tindakan gagal disimpan']);
    }

    public function edit($id)
    {
        $treatment = Treatment::findOrFail($id);
        return response()->json($treatment);
    }

    public function update(Request $request, $id)
    {
        $treatment = Treatment::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'cost' => 'required|numeric|min:0'
        ]);

        if ($treatment->update($request->all())) {
            $response = ['status' => TRUE, 'message' => 'Data tindakan berhasil diperbarui'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Data tindakan gagal diperbarui']);
    }

    public function show($id)
    {
        $treatment = Treatment::findOrFail($id);
        return response()->json($treatment);
    }

    public function destroy($id)
    {
        $treatment = Treatment::findOrFail($id);
        
        if ($treatment->delete()) {
            $response = ['status' => TRUE, 'message' => 'Data tindakan berhasil dihapus'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Data tindakan gagal dihapus']);
    }
}