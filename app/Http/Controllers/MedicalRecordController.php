<?php

namespace App\Http\Controllers;

use App\Models\MedicalRecord;
use App\Models\Patient;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function index()
    {
        $records = MedicalRecord::with('patient')->latest()->paginate(10);
        return view('medical-records.index', compact('records'));
    }

    public function create()
    {
        $patients = Patient::all();
        return view('medical-records.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'visit_date' => 'required|date',
            'diagnosis' => 'required|string',
            'treatment' => 'required|string',
            'prescription' => 'required|string',
        ]);

        MedicalRecord::create($validated);
        return redirect()->route('medical-records.index')->with('success', 'Rekam medis berhasil ditambahkan');
    }

    public function show(MedicalRecord $medicalRecord)
    {
        return view('medical-records.show', compact('medicalRecord'));
    }

    public function edit(MedicalRecord $medicalRecord)
    {
        $patients = Patient::all();
        return view('medical-records.edit', compact('medicalRecord', 'patients'));
    }

    public function update(Request $request, MedicalRecord $medicalRecord)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'visit_date' => 'required|date',
            'diagnosis' => 'required|string',
            'treatment' => 'required|string',
            'prescription' => 'required|string',
        ]);

        $medicalRecord->update($validated);
        return redirect()->route('medical-records.index')->with('success', 'Rekam medis berhasil diperbarui');
    }

    public function destroy(MedicalRecord $medicalRecord)
    {
        $medicalRecord->delete();
        return redirect()->route('medical-records.index')->with('success', 'Rekam medis berhasil dihapus');
    }
}