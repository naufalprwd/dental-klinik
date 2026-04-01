<?php

namespace App\Http\Controllers;

use App\Models\Consent;
use App\Models\Patient;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;

class ConsentController extends Controller
{
    public function index()
    {
        $patients = Patient::orderBy('first_name', 'asc')->get();
        return view('consents.index', compact('patients'));
    }

    public function dataconsents(Request $request)
    {
        if ($request->ajax()) {
            $data = Consent::with('patient')
                ->where('type', 'informed')
                ->latest()
                ->get();
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('patient', function($row){
                    return $row->patient->first_name . ' ' . $row->patient->last_name;
                })
                ->addColumn('treatment_type', function($row){
                    return $row->treatment_type ?: \Illuminate\Support\Str::limit($row->content, 50);
                })
                ->addColumn('tanggal', function($row){
                    if ($row->consent_date) {
                        return $row->consent_date->format('d/m/Y');
                    } elseif ($row->signed_at) {
                        return $row->signed_at->format('d/m/Y');
                    }
                    return '-';
                })
                ->addColumn('action', function($row){
                    $viewBtn = '<button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-info btn-view" title="Lihat"><i class="fas fa-eye"></i></button>';
                    $pdfBtn = '<a href="'.route('consents.pdf', $row->id).'" class="btn btn-sm btn-success" title="Download PDF" target="_blank"><i class="fas fa-file-pdf"></i></a>';
                    
                    if(in_array(auth()->user()->role, ['admin', 'doctor'])) {
                        $editBtn = '<button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-warning btn-edit" title="Edit"><i class="fas fa-edit"></i></button>';
                        $deleteBtn = '<button type="button" onclick="deleteConsent('.$row->id.')" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>';
                        return $viewBtn . ' ' . $pdfBtn . ' ' . $editBtn . ' ' . $deleteBtn;
                    }
                    
                    return $viewBtn . ' ' . $pdfBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'treatment_type' => 'required|string|max:255',
            'content' => 'required|string',
            'consent_date' => 'required|date',
            'notes' => 'nullable|string',
            'witness_name' => 'nullable|string',
            'doctor_signature' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            $validated['type'] = 'informed';
            $validated['signed_at'] = now();
            
            // Handle doctor signature upload
            if ($request->hasFile('doctor_signature')) {
                $file = $request->file('doctor_signature');
                $filename = 'doctor_signature_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/signatures'), $filename);
                $validated['doctor_signature'] = 'uploads/signatures/' . $filename;
            }
            
            $consent = Consent::create($validated);
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Informed Consent berhasil disimpan',
                    'data' => $consent
                ]);
            }
            
            return redirect()->route('consents.index')
                ->with('success', 'Informed Consent berhasil disimpan');
                
        } catch (\Exception $e) {
            \Log::error('Error creating consent: ' . $e->getMessage());
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyimpan informed consent: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan informed consent: ' . $e->getMessage());
        }
    }

    public function edit(string $id)
    {
        $consent = Consent::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $consent
        ]);
    }

    public function show(string $id)
    {
        $consent = Consent::with('patient')->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $consent
        ]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'treatment_type' => 'required|string|max:255',
            'content' => 'required|string',
            'consent_date' => 'required|date',
            'notes' => 'nullable|string',
            'witness_name' => 'nullable|string',
            'doctor_signature' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            $consent = Consent::findOrFail($id);
            
            // Handle doctor signature upload
            if ($request->hasFile('doctor_signature')) {
                // Delete old signature if exists
                if ($consent->doctor_signature && file_exists(public_path($consent->doctor_signature))) {
                    unlink(public_path($consent->doctor_signature));
                }
                
                $file = $request->file('doctor_signature');
                $filename = 'doctor_signature_' . time() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/signatures'), $filename);
                $validated['doctor_signature'] = 'uploads/signatures/' . $filename;
            }
            
            $consent->update($validated);
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Informed Consent berhasil diperbarui',
                    'data' => $consent
                ]);
            }
            
            return redirect()->route('consents.index')
                ->with('success', 'Informed Consent berhasil diperbarui');
                
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal memperbarui informed consent: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui informed consent: ' . $e->getMessage());
        }
    }

    public function destroy(string $id)
    {
        try {
            $consent = Consent::findOrFail($id);
            
            // Delete signature file if exists
            if ($consent->doctor_signature && file_exists(public_path($consent->doctor_signature))) {
                unlink(public_path($consent->doctor_signature));
            }
            
            $consent->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Informed Consent berhasil dihapus'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus informed consent: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadPdf($id)
    {
        $consent = Consent::with('patient')->findOrFail($id);
        
        $pdf = Pdf::loadView('consents.pdf', compact('consent'));
        
        $filename = 'Informed_Consent_' . $consent->patient->first_name . '_' . $consent->patient->last_name . '_' . date('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }
}