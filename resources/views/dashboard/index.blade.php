@extends('layouts.app')

@section('title', 'Dashboard')

@push('style')
<!-- CSS Libraries -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<style>
    .stat-card {
        border-radius: 10px;
        padding: 25px;
        color: white;
        margin-bottom: 20px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }
    .stat-card .icon {
        font-size: 48px;
        opacity: 0.9;
    }
    .stat-card h3 {
        margin: 10px 0 5px 0;
        font-size: 36px;
        font-weight: bold;
    }
    .stat-card p {
        margin: 0;
        opacity: 0.95;
        font-size: 16px;
    }
    .bg-primary-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .bg-success-custom {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    .bg-warning-custom {
        background: linear-gradient(135deg, #ee0979 0%, #ff6a00 100%);
    }
    .bg-danger-custom {
        background: linear-gradient(135deg, #fc4a1a 0%, #f7b733 100%);
    }
    .section-header-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .section-title {
        font-size: 24px;
        font-weight: 600;
        color: #34395e;
    }
    .activity-item {
        padding: 15px;
        border-left: 3px solid #6777ef;
        margin-bottom: 15px;
        background: #f8f9fa;
        border-radius: 5px;
    }
    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #6777ef;
        color: white;
    }
    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 16px;
    }
</style>
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Dashboard</h1>
            <div class="section-header-breadcrumb">
            </div>
        </div>

        <div class="section-body">
            <!-- Statistics Cards -->
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="stat-card bg-primary-custom">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p>Total Patients</p>
                                <h3>{{ $stats['patients_count'] }}</h3>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-injured"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="stat-card bg-primary-custom">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p>Today's Appointments</p>
                                <h3>{{ $stats['appointments_today'] }}</h3>
                            </div>
                            <div class="icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="stat-card bg-primary-custom">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p>Pending Appointments</p>
                                <h3>{{ $stats['appointments_pending'] }}</h3>
                            </div>
                            <div class="icon">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6 col-12">
                    <div class="stat-card bg-primary-custom">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p>Inventory Items</p>
                                <h3>{{ $stats['inventory_items'] }}</h3>
                            </div>
                            <div class="icon">
                                <i class="fas fa-boxes"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Appointments & Recent Activity -->
            <div class="row">
                <!-- Upcoming Appointments -->
                <div class="col-lg-8 col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="section-header-custom w-100">
                                <h4 class="section-title">
                                    <i class="fas fa-calendar-alt text-primary"></i> Upcoming Appointments
                                </h4>
                                <a href="{{ route('appointments.index') }}" class="btn btn-primary btn-sm">
                                    View All <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Pasien</th>
                                            <th>Tanggal</th>
                                            <th>Jam</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($upcomingAppointments as $appointment)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div>
                                                        <strong>{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}</strong>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <i class="fas fa-calendar text-muted"></i>
                                                {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d M Y') }}
                                            </td>
                                            <td>
                                                <i class="fas fa-clock text-muted"></i>
                                                {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('H:i') }}
                                            </td>
                                            <td>
                                                @switch($appointment->status)
                                                    @case('pending')
                                                        <span class="badge badge-warning">
                                                            <i class="fas fa-hourglass-half"></i> Menunggu
                                                        </span>
                                                        @break
                                                    @case('confirmed')
                                                        <span class="badge badge-info">
                                                            <i class="fas fa-check-circle"></i> Diterima
                                                        </span>
                                                        @break
                                                    @case('completed')
                                                        <span class="badge badge-success">
                                                            <i class="fas fa-check-double"></i> Selesai
                                                        </span>
                                                        @break
                                                    @case('cancelled')
                                                        <span class="badge badge-danger">
                                                            <i class="fas fa-times-circle"></i> Dibatalkan
                                                        </span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>
                                                <button type="button" 
                                                        data-id="{{ $appointment->id }}" 
                                                        class="btn btn-sm btn-primary btn-view-appointment" 
                                                        title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">
                                                <i class="fas fa-calendar-times fa-3x mb-3 d-block"></i>
                                                <p>No appointment data available</p>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="col-lg-4 col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="section-title">
                                <i class="fas fa-history text-success"></i> Recent Activity
                            </h4>
                        </div>
                        <div class="card-body">
                            @forelse($recentActivities as $activity)
                            <div class="activity-item">
                                <div class="d-flex">
                                    <div class="activity-icon mr-3">
                                        <i class="fas fa-calendar-plus"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-1">
                                            <strong>{{ $activity->patient->first_name }} {{ $activity->patient->last_name }}</strong>
                                        </h6>
                                        <small class="text-muted">
                                            <i class="fas fa-clock"></i> 
                                            {{ $activity->created_at->diffForHumans() }}
                                        </small>
                                        <p class="mb-0 mt-1">
                                            <small>
                                                Appointment on {{ \Carbon\Carbon::parse($activity->appointment_date)->format('d M Y H:i') }}
                                            </small>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                <p>No recent activity</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Show Appointment Modal -->
<div class="modal fade" id="showAppointmentModal" tabindex="-1" role="dialog" aria-labelledby="showAppointmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="showAppointmentModalLabel">
                    <i class="fas fa-calendar-check"></i> Detail Janji Temu
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="appointment-detail">
                    <!-- Detail akan diisi via AJAX -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // View Detail Modal from Dashboard
    $(document).on('click', '.btn-view-appointment', function() {
        var id = $(this).data('id');
        
        $.ajax({
            url: '/appointments/' + id,
            type: 'GET',
            success: function(data) {
                var appointmentDate = new Date(data.appointment_date);
                var formattedDate = appointmentDate.toLocaleDateString('id-ID', { 
                    weekday: 'long', 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                });
                var formattedTime = appointmentDate.toLocaleTimeString('id-ID', { 
                    hour: '2-digit', 
                    minute: '2-digit' 
                });

                var statusBadges = {
                    'pending': '<span class="badge badge-warning"><i class="fas fa-hourglass-half"></i> Menunggu</span>',
                    'confirmed': '<span class="badge badge-info"><i class="fas fa-check-circle"></i> Terkonfirmasi</span>',
                    'completed': '<span class="badge badge-success"><i class="fas fa-check-double"></i> Selesai</span>',
                    'cancelled': '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> Dibatalkan</span>'
                };

                var detailHtml = `
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Pasien</th>
                                <td>${data.patient.first_name} ${data.patient.last_name}</td>
                            </tr>
                            <tr>
                                <th>Tanggal</th>
                                <td>${formattedDate}</td>
                            </tr>
                            <tr>
                                <th>Waktu</th>
                                <td>${formattedTime}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>${statusBadges[data.status]}</td>
                            </tr>
                            <tr>
                                <th>Catatan</th>
                                <td>${data.notes || '-'}</td>
                            </tr>
                        </table>
                    </div>
                `;

                $('#appointment-detail').html(detailHtml);
                $('#showAppointmentModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Tidak dapat mengambil data appointment'
                });
            }
        });
    });
});
</script>
@endpush