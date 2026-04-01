<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index()
    {
        $patients = Patient::orderBy('first_name')->get();
        return view('appointments.index', compact('patients'));
    }

    public function dataappointments(Request $request)
    {
        $data = Appointment::with('patient')->select('appointments.*');
        
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('patient_name', function($row){
                return $row->patient->first_name . ' ' . $row->patient->last_name;
            })
            ->addColumn('appointment_date', function($row){
                return \Carbon\Carbon::parse($row->appointment_date)->format('d/m/Y');
            })
            ->addColumn('appointment_time', function($row){
                return \Carbon\Carbon::parse($row->appointment_date)->format('H:i');
            })
            ->addColumn('queue_number', function($row){
                return $row->queue_number ?? '-';
            })
            ->addColumn('status_badge', function($row){
                $badges = [
                    'pending' => '<span class="badge badge-warning">Menunggu</span>',
                    'confirmed' => '<span class="badge badge-info">Terkonfirmasi</span>',
                    'completed' => '<span class="badge badge-success">Selesai</span>',
                    'cancelled' => '<span class="badge badge-danger">Dibatalkan</span>'
                ];
                return $badges[$row->status] ?? '<span class="badge badge-secondary">Unknown</span>';
            })
            ->addColumn('action', function($row){
                return '<button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-info btn-view" title="Lihat Detail"><i class="fas fa-eye"></i></button>
                       <button type="button" data-id="'.$row->id.'" class="btn btn-sm btn-warning btn-edit" title="Edit"><i class="fas fa-edit"></i></button>
                       <button type="button" onclick="deleteAppointment('.$row->id.')" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>';
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'notes' => 'nullable|string'
        ]);

        // Gabungkan tanggal dan waktu
        $appointmentDateTime = $request->appointment_date . ' ' . $request->appointment_time;
        $appointmentDate = $request->appointment_date;

        try {
            // Generate queue_number dalam transaction dengan lock untuk mencegah race condition
            $queueNumber = DB::transaction(function() use ($appointmentDate) {
                // Lock untuk membaca max queue number pada tanggal appointment ini
                $maxQueue = Appointment::whereDate('appointment_date', $appointmentDate)
                    ->lockForUpdate()
                    ->max('queue_number');
                
                // Extract nomor dari format A1, A2, dst
                if ($maxQueue) {
                    $nextNum = intval(substr($maxQueue, 1)) + 1;
                } else {
                    $nextNum = 1;
                }
                
                return 'A' . $nextNum;
            });

            $data = [
                'patient_id' => $request->patient_id,
                'appointment_date' => $appointmentDateTime,
                'queue_number' => $queueNumber,
                'status' => $request->status,
                'notes' => $request->notes
            ];

            if (Appointment::create($data)) {
                $response = ['status' => TRUE, 'message' => 'Appointment berhasil disimpan'];
            }
            
            return response()->json($response ?? ['status' => FALSE, 'message' => 'Appointment gagal disimpan']);
        } catch (\Exception $e) {
            return response()->json(['status' => FALSE, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function edit($id)
    {
        $appointment = Appointment::with('patient')->findOrFail($id);
        
        // Pisahkan tanggal dan waktu
        $appointment->appointment_date_only = \Carbon\Carbon::parse($appointment->appointment_date)->format('Y-m-d');
        $appointment->appointment_time_only = \Carbon\Carbon::parse($appointment->appointment_date)->format('H:i');
        
        return response()->json($appointment);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'status' => 'required|in:pending,confirmed,completed,cancelled',
            'notes' => 'nullable|string'
        ]);

        // Gabungkan tanggal dan waktu
        $appointmentDateTime = $request->appointment_date . ' ' . $request->appointment_time;

        $appointment = Appointment::findOrFail($id);
        
        // Data update (tidak termasuk queue_number - tetap immutable)
        $data = [
            'patient_id' => $request->patient_id,
            'appointment_date' => $appointmentDateTime,
            'status' => $request->status,
            'notes' => $request->notes
        ];

        if ($appointment->update($data)) {
            $response = ['status' => TRUE, 'message' => 'Appointment berhasil diperbarui'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Appointment gagal diperbarui']);
    }

    public function show($id)
    {
        $appointment = Appointment::with('patient')->findOrFail($id);
        return response()->json($appointment);
    }

    public function destroy($id)
    {
        $appointment = Appointment::findOrFail($id);
        
        if ($appointment->delete()) {
            $response = ['status' => TRUE, 'message' => 'Appointment berhasil dihapus'];
        }
        
        return response()->json($response ?? ['status' => FALSE, 'message' => 'Appointment gagal dihapus']);
    }
}