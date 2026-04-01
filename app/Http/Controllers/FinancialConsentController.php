<?php

namespace App\Http\Controllers;

use App\Models\Consent;
use App\Models\Patient;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class FinancialConsentController extends Controller
{
    public function index()
    {
        $patients = Patient::all();
        return view('financial-consents.index', compact('patients'));
    }

    public function datafinancialconsents(Request $request)
    {
        $data = Consent::with('patient')
            ->where('type', 'financial')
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
            ->addColumn('payment_method_badge', function($row){
                $badges = [
                    'cash' => '<span class="badge badge-success">Tunai</span>',
                    'transfer' => '<span class="badge badge-info">Transfer</span>',
                    'debit' => '<span class="badge badge-primary">Debit</span>',
                    'credit' => '<span class="badge badge-warning">Kredit</span>',
                    'insurance' => '<span class="badge badge-secondary">Asuransi</span>'
                ];
                return $badges[$row->payment_method] ?? '<span class="badge badge-dark">'.$row->payment_method.'</span>';
            })
            ->addColumn('action', function($row){
                return '<button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-info btn-view" title="Lihat Detail"><i class="fas fa-eye"></i></button>
                       <button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-warning btn-edit" title="Edit"><i class="fas fa-edit"></i></button>
                       <button type="button" onclick="deleteFinancialConsent('.$row->id.')" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>';
            })
            ->rawColumns(['payment_method_badge', 'action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,transfer,debit,credit,insurance',
            'consent_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            // Set default values untuk Financial Consent
            $validated['type'] = 'financial';
            $validated['signed_at'] = now();
            
            // TAMBAHKAN CONTENT DEFAULT JIKA KOSONG
            if (!isset($validated['content']) || empty($validated['content'])) {
                $validated['content'] = 'Persetujuan pembayaran biaya perawatan sebesar ' . 
                                    'Rp ' . number_format($validated['amount'], 0, ',', '.') . 
                                    ' dengan metode ' . ucfirst($validated['payment_method']);
            }
            
            // TAMBAHKAN TREATMENT_TYPE DEFAULT
            if (!isset($validated['treatment_type']) || empty($validated['treatment_type'])) {
                $validated['treatment_type'] = 'Pembayaran Biaya Perawatan';
            }
            
            $consent = Consent::create($validated);
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Financial Consent berhasil disimpan',
                    'data' => $consent
                ]);
            }
            
            return redirect()->route('financial-consents.index')
                ->with('success', 'Financial Consent berhasil disimpan');
                
        } catch (\Exception $e) {
            \Log::error('Error creating financial consent: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyimpan financial consent: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan financial consent: ' . $e->getMessage());
        }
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
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'consent_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        if ($consent->update($request->all())) {
            $response = ['status' => TRUE, 'message' => 'Financial Consent berhasil diperbarui'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Financial Consent gagal diperbarui']);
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
            $response = ['status' => TRUE, 'message' => 'Financial Consent berhasil dihapus'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Financial Consent gagal dihapus']);
    }
}