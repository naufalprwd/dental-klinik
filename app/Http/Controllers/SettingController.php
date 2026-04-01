<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('settings.index', compact('user'));
    }

    public function update(Request $request)
    {
        // Implementasi update settings sesuai kebutuhan
        // Misalnya untuk notification preferences, theme, dll
        
        return redirect()->route('settings.index')
            ->with('success', 'Settings berhasil diperbarui');
    }
}