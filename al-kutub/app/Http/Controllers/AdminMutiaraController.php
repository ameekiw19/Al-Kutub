<?php

namespace App\Http\Controllers;

use App\Models\MutiaraHikmah;
use Illuminate\Http\Request;

class AdminMutiaraController extends Controller
{
    /**
     * Set up admin auth and audit middlewares.
     */
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin', 'audit']);
    }

    /**
     * Display a listing of the wisdom quotes.
     */
    public function index()
    {
        $quotes = MutiaraHikmah::orderBy('created_at', 'desc')->get();
        return view('admin.mutiara.index', compact('quotes'));
    }

    /**
     * Store a newly created wisdom quote in database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'quote' => 'required|string',
            'author' => 'required|string|max:255',
        ]);

        $mutiara = MutiaraHikmah::create($validated);

        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::log('mutiara_created', auth()->user(), auth()->user()->id, null, [
                'id' => $mutiara->id,
                'author' => $mutiara->author,
            ]);
        }

        return redirect()->route('admin.mutiara.index')->with('success', 'Mutiara Hikmah berhasil ditambahkan!');
    }

    /**
     * Update the specified wisdom quote in database.
     */
    public function update(Request $request, $id)
    {
        $mutiara = MutiaraHikmah::findOrFail($id);

        $validated = $request->validate([
            'quote' => 'required|string',
            'author' => 'required|string|max:255',
        ]);

        $mutiara->update($validated);

        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::log('mutiara_updated', auth()->user(), auth()->user()->id, null, [
                'id' => $mutiara->id,
                'author' => $mutiara->author,
            ]);
        }

        return redirect()->route('admin.mutiara.index')->with('success', 'Mutiara Hikmah berhasil diperbarui!');
    }

    /**
     * Remove the specified wisdom quote from database.
     */
    public function destroy($id)
    {
        $mutiara = MutiaraHikmah::findOrFail($id);
        $mutiara->delete();

        if (class_exists(\App\Models\AuditLog::class)) {
            \App\Models\AuditLog::log('mutiara_deleted', auth()->user(), auth()->user()->id, null, [
                'id' => $id,
            ]);
        }

        return redirect()->route('admin.mutiara.index')->with('success', 'Mutiara Hikmah berhasil dihapus!');
    }
}
