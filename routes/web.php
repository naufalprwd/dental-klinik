<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ConsentController;
use App\Http\Controllers\FinancialConsentController;
use App\Http\Controllers\CombinedConsentController;
use App\Http\Controllers\OdontogramController;
use App\Http\Controllers\TreatmentController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReceivableController;
use App\Http\Controllers\ReportController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// Protected Routes
Route::middleware(['auth'])->group(function () {
    // Dashboard - All roles
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    
    // Settings Routes
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings/update', [SettingController::class, 'update'])->name('settings.update');
    
    // ========== PATIENTS - Admin (Full), Doctor (View), Resepsionis (Full) ==========
    Route::prefix('patients')->name('patients.')->middleware('role:admin,doctor,resepsionis')->group(function () {
        Route::get('/', [PatientController::class, 'index'])->name('index');
        Route::get('/datapatients', [PatientController::class, 'datapatients'])->name('datapatients');
        Route::get('/{id}', [PatientController::class, 'show'])->name('show');
        
        // Create, Edit, Delete - Only Admin & Resepsionis
        Route::middleware('role:admin,resepsionis')->group(function () {
            Route::post('/store', [PatientController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [PatientController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PatientController::class, 'update'])->name('update');
            Route::delete('/{id}', [PatientController::class, 'destroy'])->name('destroy');
        });
    });
    
    // ========== APPOINTMENTS - Admin (Full), Doctor (View), Resepsionis (Full) ==========
    Route::prefix('appointments')->name('appointments.')->middleware('role:admin,doctor,resepsionis')->group(function () {
        Route::get('/', [AppointmentController::class, 'index'])->name('index');
        Route::get('/dataappointments', [AppointmentController::class, 'dataappointments'])->name('dataappointments');
        Route::get('/{id}', [AppointmentController::class, 'show'])->name('show');
        
        // Create, Edit, Delete - Only Admin & Resepsionis
        Route::middleware('role:admin,resepsionis')->group(function () {
            Route::post('/store', [AppointmentController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [AppointmentController::class, 'edit'])->name('edit');
            Route::put('/{id}', [AppointmentController::class, 'update'])->name('update');
            Route::delete('/{id}', [AppointmentController::class, 'destroy'])->name('destroy');
        });
    });
        // ========== MEDICAL RECORDS - Admin (Full), Doctor (Full), Resepsionis (View) ==========
    Route::prefix('medical-records')->name('medical-records.')->middleware('role:admin,doctor,resepsionis')->group(function () {
        Route::get('/', [MedicalRecordController::class, 'index'])->name('index');
        
        // Create, Edit, Delete - Only Admin & Doctor (PINDAHKAN KE ATAS SEBELUM ROUTE WILDCARD)
        Route::middleware('role:admin,doctor')->group(function () {
            Route::get('/create', [MedicalRecordController::class, 'create'])->name('create');
            Route::post('/', [MedicalRecordController::class, 'store'])->name('store');
            Route::get('/{medical_record}/edit', [MedicalRecordController::class, 'edit'])->name('edit');
            Route::put('/{medical_record}', [MedicalRecordController::class, 'update'])->name('update');
            Route::delete('/{medical_record}', [MedicalRecordController::class, 'destroy'])->name('destroy');
        });
    
    // Show route (All roles can view) - LETAKKAN PALING AKHIR
    Route::get('/{medical_record}', [MedicalRecordController::class, 'show'])->name('show');
});
    
    // ========== INVENTORY - Admin Only ==========
    Route::middleware('role:admin,doctor')->group(function () {
        Route::resource('inventory', InventoryController::class);
    }); 
    // ========== USER MANAGEMENT - Admin Only ==========
    Route::middleware('role:admin')->group(function () {
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/datausers', [UserController::class, 'datausers'])->name('datausers');
            Route::post('/store', [UserController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [UserController::class, 'edit'])->name('edit');
            Route::put('/{id}', [UserController::class, 'update'])->name('update');
            Route::get('/{id}', [UserController::class, 'show'])->name('show');
            Route::delete('/{id}', [UserController::class, 'destroy'])->name('destroy');
        });
    });


    // ========== CLINIC ROUTES ==========
    Route::prefix('clinic')->group(function () {
        
        // ODONTOGRAM - Admin & Doctor Only
        Route::middleware('role:admin,doctor')->group(function () {
            Route::resource('odontograms', App\Http\Controllers\OdontogramController::class);
        });
        
        // TREATMENTS - Admin & Doctor Only
        Route::prefix('treatments')->name('treatments.')->middleware('role:admin,doctor')->group(function () {
            Route::get('/', [TreatmentController::class, 'index'])->name('index');
            Route::get('/datatreatments', [TreatmentController::class, 'datatreatments'])->name('datatreatments');
            Route::post('/store', [TreatmentController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [TreatmentController::class, 'edit'])->name('edit');
            Route::put('/{id}', [TreatmentController::class, 'update'])->name('update');
            Route::get('/{id}', [TreatmentController::class, 'show'])->name('show');
            Route::delete('/{id}', [TreatmentController::class, 'destroy'])->name('destroy');
        });
        
        // EXPENSES - Admin Only
        Route::prefix('expenses')->name('expenses.')->middleware('role:admin')->group(function () {
            Route::get('/', [ExpenseController::class, 'index'])->name('index');
            Route::get('/dataexpenses', [ExpenseController::class, 'dataexpenses'])->name('dataexpenses');
            Route::post('/store', [ExpenseController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [ExpenseController::class, 'edit'])->name('edit');
            Route::put('/{id}', [ExpenseController::class, 'update'])->name('update');
            Route::get('/{id}', [ExpenseController::class, 'show'])->name('show');
            Route::delete('/{id}', [ExpenseController::class, 'destroy'])->name('destroy');
        });
        
        // RECEIVABLES - Admin & Resepsionis Only
        Route::prefix('receivables')->name('receivables.')->middleware('role:admin,resepsionis')->group(function () {
            Route::get('/', [ReceivableController::class, 'index'])->name('index');
            Route::get('/datareceivables', [ReceivableController::class, 'datareceivables'])->name('datareceivables');
            Route::post('/store', [ReceivableController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [ReceivableController::class, 'edit'])->name('edit');
            Route::put('/{id}', [ReceivableController::class, 'update'])->name('update');
            Route::get('/{id}', [ReceivableController::class, 'show'])->name('show');
            Route::delete('/{id}', [ReceivableController::class, 'destroy'])->name('destroy');
        });
        
        // INFORMED CONSENT - Admin (Full), Doctor (Full), Resepsionis (View)
        Route::prefix('consents')->name('consents.')->middleware('role:admin,doctor,resepsionis')->group(function () {
            Route::get('/', [ConsentController::class, 'index'])->name('index');
            Route::get('/dataconsents', [ConsentController::class, 'dataconsents'])->name('dataconsents');

            // PDF Download
            Route::get('/{id}/pdf', [ConsentController::class, 'downloadPdf'])->name('pdf');
            
            // Create, Edit, Delete - Only Admin & Doctor
            Route::middleware('role:admin,doctor')->group(function () {
                Route::post('/store', [ConsentController::class, 'store'])->name('store');
                Route::get('/{id}/edit', [ConsentController::class, 'edit'])->name('edit');
                Route::put('/{id}', [ConsentController::class, 'update'])->name('update');
                Route::delete('/{id}', [ConsentController::class, 'destroy'])->name('destroy');
            });
            
            // Show route (All roles can view) - LETAKKAN PALING AKHIR
            Route::get('/{id}', [ConsentController::class, 'show'])->name('show');
        });

        // FINANCIAL CONSENT - Admin (Full), Doctor (View), Resepsionis (Full)
        Route::prefix('financial-consents')->name('financial-consents.')->middleware('role:admin,doctor,resepsionis')->group(function () {
            Route::get('/', [FinancialConsentController::class, 'index'])->name('index');
            Route::get('/datafinancialconsents', [FinancialConsentController::class, 'datafinancialconsents'])->name('datafinancialconsents');
            Route::get('/{id}', [FinancialConsentController::class, 'show'])->name('show');
            
            // Create, Edit, Delete - Only Admin & Resepsionis
            Route::middleware('role:admin,resepsionis')->group(function () {
                Route::post('/store', [FinancialConsentController::class, 'store'])->name('store');
                Route::get('/{id}/edit', [FinancialConsentController::class, 'edit'])->name('edit');
                Route::put('/{id}', [FinancialConsentController::class, 'update'])->name('update');
                Route::delete('/{id}', [FinancialConsentController::class, 'destroy'])->name('destroy');
            });
        });

        // COMBINED CONSENT - Admin Only
        Route::prefix('combined-consents')->name('combined-consents.')->middleware('role:admin')->group(function () {
            Route::get('/', [CombinedConsentController::class, 'index'])->name('index');
            Route::get('/datacombinedconsents', [CombinedConsentController::class, 'datacombinedconsents'])->name('datacombinedconsents');
            Route::post('/store', [CombinedConsentController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [CombinedConsentController::class, 'edit'])->name('edit');
            Route::put('/{id}', [CombinedConsentController::class, 'update'])->name('update');
            Route::get('/{id}', [CombinedConsentController::class, 'show'])->name('show');
            Route::delete('/{id}', [CombinedConsentController::class, 'destroy'])->name('destroy');
        });
    });
    // ========== REPORTS ROUTES ==========
    Route::prefix('reports')->name('reports.')->group(function () {
        
        // Appointments Report - All roles
        Route::middleware('role:admin,doctor,resepsionis')->group(function () {
            Route::get('/appointments', [ReportController::class, 'appointments'])->name('appointments');
            Route::get('/appointments/data', [ReportController::class, 'appointmentsData'])->name('appointments.data');
            Route::get('/appointments/pdf', [ReportController::class, 'appointmentsPDF'])->name('appointments.pdf');
            Route::get('/appointments/excel', [ReportController::class, 'appointmentsExcel'])->name('appointments.excel');
        });
        
        // Treatments Report - Admin & Doctor
        Route::middleware('role:admin,doctor')->group(function () {
            Route::get('/treatments', [ReportController::class, 'treatments'])->name('treatments');
            Route::get('/treatments/data', [ReportController::class, 'treatmentsData'])->name('treatments.data');
            Route::get('/treatments/pdf', [ReportController::class, 'treatmentsPDF'])->name('treatments.pdf');
            Route::get('/treatments/excel', [ReportController::class, 'treatmentsExcel'])->name('treatments.excel');
        });
        
        // Expenses Report - Admin Only
        Route::middleware('role:admin')->group(function () {
            Route::get('/expenses', [ReportController::class, 'expenses'])->name('expenses');
            Route::get('/expenses/data', [ReportController::class, 'expensesData'])->name('expenses.data');
            Route::get('/expenses/pdf', [ReportController::class, 'expensesPDF'])->name('expenses.pdf');
            Route::get('/expenses/excel', [ReportController::class, 'expensesExcel'])->name('expenses.excel');
        });
        
        // Receivables Report - Admin & Resepsionis
        Route::middleware('role:admin,resepsionis')->group(function () {
            Route::get('/receivables', [ReportController::class, 'receivables'])->name('receivables');
            Route::get('/receivables/data', [ReportController::class, 'receivablesData'])->name('receivables.data');
            Route::get('/receivables/pdf', [ReportController::class, 'receivablesPDF'])->name('receivables.pdf');
            Route::get('/receivables/excel', [ReportController::class, 'receivablesExcel'])->name('receivables.excel');
        });
        
        // Inventory Report - Admin & Docotr Only
        Route::middleware('role:admin,doctor')->group(function () {
            Route::get('/inventory', [ReportController::class, 'inventory'])->name('inventory');
            Route::get('/inventory/data', [ReportController::class, 'inventoryData'])->name('inventory.data');
            Route::get('/inventory/pdf', [ReportController::class, 'inventoryPDF'])->name('inventory.pdf');
            Route::get('/inventory/excel', [ReportController::class, 'inventoryExcel'])->name('inventory.excel');
        });
    });
});

// Redirect root to dashboard or login
Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : redirect('/login');
});