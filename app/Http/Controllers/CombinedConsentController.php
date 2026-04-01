<?php

namespace App\Http\Controllers;

use App\Models\Consent;
use App\Models\Patient;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CombinedConsentController extends Controller
{
    public function index()
    {
        $patients = Patient::all();
        return view('combined-consents.index', compact('patients'));
    }

    public function datacombinedconsents(Request $request)
    {
        $data = Consent::with('patient')
            ->where('type', 'combined')
            ->select('consents.*');
        
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('patient_name', function($row){
                return $row->patient->first_name . ' ' . $row->patient->last_name;
            })
            ->addColumn('amount_formatted', function($row){
                return 'Rp ' . number_format($row->amount, 0, ',', '.');
            })
            ->addColumn('consent_date_formatted', function($row){
                return $row->consent_date ? \Carbon\Carbon::parse($row->consent_date)->format('d/m/Y') : '-';
            })
            ->addColumn('action', function($row){
                return '<button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-info btn-view" title="Lihat Detail"><i class="fas fa-eye"></i></button>
                       <button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-warning btn-edit" title="Edit"><i class="fas fa-edit"></i></button>
                       <button type="button" onclick="deleteCombinedConsent('.$row->id.')" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'treatment_type' => 'required|string|max:255',
            'content' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'consent_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $data = $request->all();
        $data['type'] = 'combined';

        if (Consent::create($data)) {
            $response = ['status' => TRUE, 'message' => 'Combined Consent berhasil disimpan'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Combined Consent gagal disimpan']);
    }

    public function edit($id)
    {
        $consent = Consent::with('patient')->findOrFail($id);
        return response()->json($consent);
    }

    public function update(Request $request, $id)
    {
        $consent = Consent::findOrFail($id);
        
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'treatment_type' => 'required|string|max:255',
            'content' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'consent_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        if ($consent->update($request->all())) {
            $response = ['status' => TRUE, 'message' => 'Combined Consent berhasil diperbarui'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Combined Consent gagal diperbarui']);
    }

    public function show($id)
    {
        $consent = Consent::with('patient')->findOrFail($id);
        return response()->json($consent);
    }

    public function destroy($id)
    {
        $consent = Consent::findOrFail($id);
        
        if ($consent->delete()) {
            $response = ['status' => TRUE, 'message' => 'Combined Consent berhasil dihapus'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Combined Consent gagal dihapus']);
    }
}