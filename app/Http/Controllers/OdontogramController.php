<?php
namespace App\Http\Controllers;

use App\Models\Odontogram;
use App\Models\Patient;
use Illuminate\Http\Request;

class OdontogramController extends Controller
{
    public function index()
    {
        $odontograms = Odontogram::with('patient')->latest()->paginate(10);
        return view('odontograms.index', compact('odontograms'));
    }

    public function create()
    {
        $patients = Patient::orderBy('first_name')->get();
        return view('odontograms.create', compact('patients'));
    }

    public function store(Request $request)
    {
        \Log::info('Odontogram Store Request', [
            'patient_id' => $request->patient_id,
            'tooth_data' => $request->tooth_data,
            'notes' => $request->notes
        ]);

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'tooth_data' => 'required|json',
            'notes' => 'nullable|string'
        ]);

        try {
            $odontogram = Odontogram::create($validated);
            
            \Log::info('Odontogram Created', ['id' => $odontogram->id]);
            
            return redirect()->route('odontograms.index')
                ->with('success', 'Odontogram berhasil disimpan');
        } catch (\Exception $e) {
            \Log::error('Odontogram Store Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan odontogram: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $odontogram = Odontogram::with('patient')->findOrFail($id);
        return view('odontograms.show', compact('odontogram'));
    }

    public function edit($id)
    {
        $odontogram = Odontogram::findOrFail($id);
        $patients = Patient::orderBy('first_name')->get();
        return view('odontograms.edit', compact('odontogram', 'patients'));
    }

    public function update(Request $request, $id)
    {
        $odontogram = Odontogram::findOrFail($id);
        
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'tooth_data' => 'required|json',
            'notes' => 'nullable|string'
        ]);

        try {
            $odontogram->update($validated);
            
            return redirect()->route('odontograms.index')
                ->with('success', 'Odontogram berhasil diperbarui');
        } catch (\Exception $e) {
            \Log::error('Odontogram Update Error', [
                'message' => $e->getMessage()
            ]);
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui odontogram: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $odontogram = Odontogram::findOrFail($id);
        $odontogram->delete();
        
        return redirect()->route('odontograms.index')
            ->with('success', 'Odontogram berhasil dihapus');
    }
}