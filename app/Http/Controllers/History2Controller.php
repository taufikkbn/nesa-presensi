<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use Illuminate\Http\Request;

class History2Controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Absence::with(['student.classroom'])
            ->orderBy('created_at', 'DESC');

        // Filter by specific student if provided
        if ($request->has('student_id') && $request->student_id) {
            $query->where('nipd', $request->student_id);
        }

        $data = $query->get();

        // Calculate totals for each absence type
        $totals = [
            'hadir' => $data->where('absence_type', 'hadir')->count(),
            'izin' => $data->where('absence_type', 'izin')->count(),
            'sakit' => $data->where('absence_type', 'sakit')->count(),
            'alfa' => $data->where('absence_type', 'alfa')->count(),
        ];

        // Get all students for the dropdown filter
        $students = \App\Models\Student::with('classroom')->orderBy('name')->get();

        // Get selected student info if filtering
        $selectedStudent = null;
        if ($request->has('student_id') && $request->student_id) {
            $selectedStudent = \App\Models\Student::with('classroom')->find($request->student_id);
        }

        return view('pages.history.index2', compact('data', 'totals', 'students', 'selectedStudent'));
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
            'absence_type' => 'required|in:hadir,sakit,izin,alfa',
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
