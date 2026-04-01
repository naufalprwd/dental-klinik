<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ExpenseController extends Controller
{
    public function index()
    {
        return view('expenses.index');
    }

    public function dataexpenses(Request $request)
    {
        $data = Expense::select(['id', 'description', 'amount', 'expense_date', 'category', 'invoice_number']);
        
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('amount_formatted', function($row){
                return 'Rp ' . number_format($row->amount, 0, ',', '.');
            })
            ->addColumn('date_formatted', function($row){
                return \Carbon\Carbon::parse($row->expense_date)->format('d/m/Y');
            })
            ->addColumn('category_text', function($row){
                $categories = [
                    'supplies' => 'Perlengkapan',
                    'equipment' => 'Peralatan',
                    'maintenance' => 'Pemeliharaan',
                    'utilities' => 'Utilitas',
                    'others' => 'Lainnya'
                ];
                return $categories[$row->category] ?? $row->category;
            })
            ->addColumn('action', function($row){
                return '<button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-info btn-view" title="Lihat Detail"><i class="fas fa-eye"></i></button>
                       <button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-warning btn-edit" title="Edit"><i class="fas fa-edit"></i></button>
                       <button type="button" onclick="deleteExpense('.$row->id.')" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>';
            })
            ->orderColumn('date_formatted', function ($query, $order) {
                $query->orderBy('expense_date', $order);
            })
            ->filterColumn('date_formatted', function($query, $keyword) {
                $query->whereRaw("DATE_FORMAT(expense_date,'%d/%m/%Y') like ?", ["%$keyword%"]);
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'category' => 'required|in:supplies,equipment,maintenance,utilities,others',
            'invoice_number' => 'nullable|string|max:50'
        ]);

        $expense = Expense::create([
            'description' => $request->description,
            'amount' => $request->amount,
            'expense_date' => $request->date,
            'category' => $request->category,
            'invoice_number' => $request->invoice_number
        ]);

        if ($expense) {
            $response = ['status' => TRUE, 'message' => 'Data pengeluaran berhasil disimpan'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Data pengeluaran gagal disimpan']);
    }

    public function edit($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->date = $expense->expense_date; // Untuk kompatibilitas dengan form
        return response()->json($expense);
    }

    public function update(Request $request, $id)
    {
        $expense = Expense::findOrFail($id);
        
        $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
            'category' => 'required|in:supplies,equipment,maintenance,utilities,others',
            'invoice_number' => 'nullable|string|max:50'
        ]);

        $updated = $expense->update([
            'description' => $request->description,
            'amount' => $request->amount,
            'expense_date' => $request->date,
            'category' => $request->category,
            'invoice_number' => $request->invoice_number
        ]);

        if ($updated) {
            $response = ['status' => TRUE, 'message' => 'Data pengeluaran berhasil diperbarui'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Data pengeluaran gagal diperbarui']);
    }

    public function show($id)
    {
        $expense = Expense::findOrFail($id);
        return response()->json($expense);
    }

    public function destroy($id)
    {
        $expense = Expense::findOrFail($id);
        
        if ($expense->delete()) {
            $response = ['status' => TRUE, 'message' => 'Data pengeluaran berhasil dihapus'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Data pengeluaran gagal dihapus']);
    }
}