<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Get statistics
        $stats = [
            'patients_count' => Patient::count(),
            'appointments_today' => Appointment::whereDate('appointment_date', Carbon::today())->count(),
            'appointments_pending' => Appointment::where('status', 'pending')->count(),
            'inventory_items' => Inventory::count(),
        ];

        // Get upcoming appointments (today and future, not cancelled)
        $upcomingAppointments = Appointment::with('patient')
            ->where('appointment_date', '>=', Carbon::now())
            ->where('status', '!=', 'cancelled')
            ->orderBy('appointment_date', 'asc')
            ->limit(10)
            ->get();

        // Get recent activities (latest appointments)
        $recentActivities = Appointment::with('patient')
            ->latest('created_at')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('stats', 'upcomingAppointments', 'recentActivities'));
    }
}