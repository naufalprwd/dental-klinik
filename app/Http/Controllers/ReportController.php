<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Treatment;
use App\Models\Expense;
use App\Models\Receivable;
use App\Models\Inventory;
use Illuminate\Http\Request;
use PDF;
use Maatwebsite\Excel\Facades\Excel as Excel;
use App\Exports\AppointmentsExport;
use App\Exports\TreatmentsExport;
use App\Exports\ExpensesExport;
use App\Exports\ReceivablesExport;
use App\Exports\InventoryExport;

class ReportController extends Controller
{
    // ========== LAPORAN KUNJUNGAN ==========
    public function appointments()
    {
        return view('reports.appointments');
    }

    public function appointmentsData(Request $request)
    {
        $query = Appointment::with('patient');

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('appointment_date', [$request->start_date, $request->end_date]);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')->get();

        // Transform data untuk format yang benar
        $appointmentsData = $appointments->map(function($appointment) {
            return [
                'id' => $appointment->id,
                'patient' => [
                    'first_name' => $appointment->patient->first_name,
                    'last_name' => $appointment->patient->last_name
                ],
                'appointment_date' => \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d'),
                'appointment_date_formatted' => \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y'),
                'appointment_time' => \Carbon\Carbon::parse($appointment->appointment_date)->format('H:i'),
                'queue_number' => $appointment->queue_number ?? '-',
                'complaint' => $appointment->notes ?? '-',
                'status' => $appointment->status
            ];
        });

        return response()->json([
            'data' => $appointmentsData,
            'total' => $appointments->count()
        ]);
    }

    public function appointmentsPDF(Request $request)
    {
        $query = Appointment::with('patient');

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('appointment_date', [$request->start_date, $request->end_date]);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')->get();
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $pdf = PDF::loadView('reports.pdf.appointments', compact('appointments', 'start_date', 'end_date'));
        return $pdf->download('laporan-kunjungan-' . date('Y-m-d') . '.pdf');
    }

    public function appointmentsExcel(Request $request)
    {
        return Excel::download(new AppointmentsExport($request->start_date, $request->end_date, $request->status), 'laporan-kunjungan-' . date('Y-m-d') . '.xlsx');
    }

    // ========== LAPORAN TINDAKAN ==========
    public function treatments()
    {
        return view('reports.treatments');
    }

    public function treatmentsData(Request $request)
    {
        $query = Treatment::query();

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        $treatments = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'data' => $treatments,
            'total' => $treatments->count(),
            'total_cost' => $treatments->sum('cost')
        ]);
    }

    public function treatmentsPDF(Request $request)
    {
        $query = Treatment::query();

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        $treatments = $query->orderBy('created_at', 'desc')->get();
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $total_cost = $treatments->sum('cost');

        $pdf = PDF::loadView('reports.pdf.treatments', compact('treatments', 'start_date', 'end_date', 'total_cost'));
        return $pdf->download('laporan-tindakan-' . date('Y-m-d') . '.pdf');
    }

    public function treatmentsExcel(Request $request)
    {
        return Excel::download(new TreatmentsExport($request->start_date, $request->end_date), 'laporan-tindakan-' . date('Y-m-d') . '.xlsx');
    }

    // ========== LAPORAN PENGELUARAN ==========
    public function expenses()
    {
        return view('reports.expense');
    }

public function expensesData(Request $request)
{
    $query = Expense::query();

    if ($request->start_date && $request->end_date) {
        $query->whereBetween('expense_date', [$request->start_date, $request->end_date]);
    }

    if ($request->category) {
        $query->where('category', $request->category);
    }

    $expenses = $query->orderBy('expense_date', 'desc')->get();

    // Transform data untuk memastikan format tanggal yang benar
    $expensesData = $expenses->map(function($expense) {
        return [
            'id' => $expense->id,
            'category' => $expense->category,
            'description' => $expense->description,
            'amount' => $expense->amount,
            'expense_date' => $expense->expense_date,
            'expense_date_formatted' => \Carbon\Carbon::parse($expense->expense_date)->format('d/m/Y'),
            'invoice_number' => $expense->invoice_number,
        ];
    });

    return response()->json([
        'data' => $expensesData,
        'total' => $expenses->count(),
        'total_amount' => $expenses->sum('amount')
    ]);
}

    public function expensesPDF(Request $request)
    {
        $query = Expense::query();

        // Filter berdasarkan tanggal
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('expense_date', [$request->start_date, $request->end_date]);
        }

        // Filter berdasarkan kategori
        if ($request->category) {
            $query->where('category', $request->category);
        }

        $expenses = $query->orderBy('expense_date', 'desc')->get();
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $total_amount = $expenses->sum('amount');

        $pdf = PDF::loadView('reports.pdf.expenses', compact('expenses', 'start_date', 'end_date', 'total_amount'));
        
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('laporan-pengeluaran-' . date('Y-m-d') . '.pdf');
    }

public function expensesExcel(Request $request)
{
    return Excel::download(
        new ExpensesExport($request->start_date, $request->end_date, $request->category), 
        'laporan-pengeluaran-' . date('Y-m-d') . '.xlsx'
    );
}

    // ========== LAPORAN PIUTANG ==========
    public function receivables()
    {
        return view('reports.receivables');
    }

    public function receivablesData(Request $request)
    {
        $query = Receivable::with('patient');

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('due_date', [$request->start_date, $request->end_date]);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $receivables = $query->orderBy('due_date', 'desc')->get();

        return response()->json([
            'data' => $receivables,
            'total' => $receivables->count(),
            'total_amount' => $receivables->sum('amount'),
            'total_paid' => $receivables->sum('paid_amount'),
            'total_remaining' => $receivables->sum('remaining_amount')
        ]);
    }

    public function receivablesPDF(Request $request)
    {
        $query = Receivable::with('patient');

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('due_date', [$request->start_date, $request->end_date]);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $receivables = $query->orderBy('due_date', 'desc')->get();
        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $total_amount = $receivables->sum('amount');
        $total_paid = $receivables->sum('paid_amount');
        $total_remaining = $receivables->sum('remaining_amount');

        $pdf = PDF::loadView('reports.pdf.receivables', compact('receivables', 'start_date', 'end_date', 'total_amount', 'total_paid', 'total_remaining'));
        return $pdf->download('laporan-piutang-' . date('Y-m-d') . '.pdf');
    }

    public function receivablesExcel(Request $request)
    {
        return Excel::download(new ReceivablesExport($request->start_date, $request->end_date, $request->status), 'laporan-piutang-' . date('Y-m-d') . '.xlsx');
    }

    // ========== LAPORAN INVENTARIS ==========
    public function inventory()
    {
        return view('reports.inventory');
    }

    public function inventoryData(Request $request)
    {
        $query = Inventory::query();

        if ($request->low_stock) {
            $query->where('quantity', '<=', 10);
        }

        if ($request->expired_soon) {
            $query->whereDate('expiration_date', '<=', now()->addDays(30));
        }

        $inventory = $query->orderBy('item_name', 'asc')->get();

        return response()->json([
            'data' => $inventory,
            'total' => $inventory->count(),
            'total_value' => $inventory->sum(function($item) {
                return $item->quantity * $item->unit_price;
            })
        ]);
    }

    public function inventoryPDF(Request $request)
    {
        $query = Inventory::query();

        if ($request->low_stock) {
            $query->where('quantity', '<=', 10);
        }

        if ($request->expired_soon) {
            $query->whereDate('expiration_date', '<=', now()->addDays(30));
        }

        $inventory = $query->orderBy('item_name', 'asc')->get();
        $total_value = $inventory->sum(function($item) {
            return $item->quantity * $item->unit_price;
        });

        $pdf = PDF::loadView('reports.pdf.inventory', compact('inventory', 'total_value'));
        return $pdf->download('laporan-inventaris-' . date('Y-m-d') . '.pdf');
    }

    public function inventoryExcel(Request $request)
    {
        return Excel::download(new InventoryExport($request->low_stock, $request->expired_soon), 'laporan-inventaris-' . date('Y-m-d') . '.xlsx');
    }
}