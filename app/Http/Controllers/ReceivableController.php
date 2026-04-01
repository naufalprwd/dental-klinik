<?php

namespace App\Http\Controllers;

use App\Models\Receivable;
use App\Models\Patient;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ReceivableController extends Controller
{
    public function index()
    {
        $patients = Patient::orderBy('first_name', 'asc')->get();
        return view('receivables.index', compact('patients'));
    }

public function dataReceivables(Request $request)
{
    if ($request->ajax()) {
        $data = Receivable::with('patient')->latest()->get();
        
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('patient_name', function($row){
                return $row->patient->first_name . ' ' . $row->patient->last_name;
            })
            ->addColumn('amount_formatted', function($row){
                return 'Rp ' . number_format($row->amount, 0, ',', '.');
            })
            ->addColumn('paid_amount_formatted', function($row){
                return 'Rp ' . number_format($row->paid_amount, 0, ',', '.');
            })
            ->addColumn('remaining_amount_formatted', function($row){
                return 'Rp ' . number_format($row->remaining_amount, 0, ',', '.');
            })
            ->addColumn('due_date_formatted', function($row){
                // Format: 5 Januari 2026
                return \Carbon\Carbon::parse($row->due_date)->isoFormat('D MMMM Y');
            })
            ->addColumn('status_badge', function($row){
                $badges = [
                    'unpaid' => '<span class="badge badge-danger">Belum Bayar</span>',
                    'partial' => '<span class="badge badge-warning">Sebagian</span>',
                    'paid' => '<span class="badge badge-success">Lunas</span>'
                ];
                return $badges[$row->status] ?? '-';
            })
            ->addColumn('action', function($row){
                $editBtn = '<button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-warning btn-edit"><i class="fas fa-edit"></i></button>';
                $deleteBtn = '<button type="button" onclick="deleteReceivable('.$row->id.')" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>';
                return $editBtn . ' ' . $deleteBtn;
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        try {
            // Pastikan paid_amount tidak lebih dari amount
            if ($validated['paid_amount'] > $validated['amount']) {
                return response()->json([
                    'status' => false,
                    'message' => 'Jumlah pembayaran tidak boleh lebih dari total piutang'
                ], 422);
            }

            // Model akan auto-calculate remaining_amount dan status via boot method
            $receivable = Receivable::create($validated);
            
            return response()->json([
                'status' => true,
                'message' => 'Data piutang berhasil disimpan',
                'data' => $receivable
            ]);
                
        } catch (\Exception $e) {
            \Log::error('Error creating receivable: ' . $e->getMessage());
            
            return response()->json([
                'status' => false,
                'message' => 'Gagal menyimpan data piutang: ' . $e->getMessage()
            ], 500);
        }
    }

    public function edit($id)
    {
        $receivable = Receivable::findOrFail($id);
        return response()->json($receivable);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'notes' => 'nullable|string'
        ]);

        try {
            $receivable = Receivable::findOrFail($id);
            
            // Pastikan paid_amount tidak lebih dari amount
            if ($validated['paid_amount'] > $validated['amount']) {
                return response()->json([
                    'status' => false,
                    'message' => 'Jumlah pembayaran tidak boleh lebih dari total piutang'
                ], 422);
            }
            
            // Model akan auto-calculate remaining_amount dan status
            $receivable->update($validated);
            
            return response()->json([
                'status' => true,
                'message' => 'Data piutang berhasil diperbarui',
                'data' => $receivable
            ]);
                
        } catch (\Exception $e) {
            \Log::error('Error updating receivable: ' . $e->getMessage());
            
            return response()->json([
                'status' => false,
                'message' => 'Gagal memperbarui data piutang: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $receivable = Receivable::findOrFail($id);
            $receivable->delete();
            
            return response()->json([
                'status' => true,
                'message' => 'Data piutang berhasil dihapus'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menghapus data piutang: ' . $e->getMessage()
            ], 500);
        }
    }
}