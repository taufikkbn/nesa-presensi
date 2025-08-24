<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // join with student
        $data = Absence::with(['student.classroom'])
            ->whereDate('absence_date', Carbon::today())
            ->orderBy('created_at', 'DESC')
            ->get();
        return view('pages.history.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $absence = Absence::with(['student.classroom'])->findOrFail($id);

        return response()->json([
            'id' => $absence->id,
            'nipd' => $absence->nipd,
            'absence_type' => $absence->absence_type,
            'absence_note' => $absence->absence_note,
            'absence_date' => $absence->absence_date,
            'student' => [
                'name' => $absence->student->name,
                'classroom' => $absence->student->classroom->class_name ?? '-'
            ]
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'absence_type' => 'required|in:sakit,izin,alfa',
            'absence_note' => 'nullable|string|max:500'
        ]);

        $absence = Absence::findOrFail($id);

        $absence->update([
            'absence_type' => $request->absence_type,
            'absence_note' => $request->absence_note
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data absensi berhasil diperbarui',
            'data' => $absence
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
