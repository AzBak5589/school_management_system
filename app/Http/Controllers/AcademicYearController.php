<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AcademicYearController extends Controller
{
    public function index(Request $request)
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        
        $academicYears = AcademicYear::orderBy('start_date', 'desc')->paginate(10);
        
        return view('admin.academic_years.index', compact('academicYears'));
    }
    
    public function create()
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        
        return view('admin.academic_years.create');
    }
    
    public function store(Request $request)
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        
        $request->validate([
            'year_name' => 'required|string|max:50|unique:academic_years',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_current' => 'boolean',
        ]);
        
        // If setting this academic year as current, update all others
        if ($request->is_current) {
            AcademicYear::where('is_current', true)->update(['is_current' => false]);
        }
        
        AcademicYear::create([
            'year_name' => $request->year_name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_current' => $request->is_current ? true : false,
        ]);
        
        return redirect()->route('academic-years.index')
            ->with('success', 'Academic year created successfully');
    }
    
    public function edit($id)
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        
        $academicYear = AcademicYear::findOrFail($id);
        
        return view('admin.academic_years.edit', compact('academicYear'));
    }
    
    public function update(Request $request, $id)
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        
        $academicYear = AcademicYear::findOrFail($id);
        
        $request->validate([
            'year_name' => 'required|string|max:50|unique:academic_years,year_name,' . $id . ',academic_year_id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'is_current' => 'boolean',
        ]);
        
        // If setting this academic year as current, update all others
        if ($request->is_current && !$academicYear->is_current) {
            AcademicYear::where('is_current', true)->update(['is_current' => false]);
        }
        
        $academicYear->update([
            'year_name' => $request->year_name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_current' => $request->is_current ? true : false,
        ]);
        
        return redirect()->route('academic-years.index')
            ->with('success', 'Academic year updated successfully');
    }
    
    public function destroy($id)
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        
        $academicYear = AcademicYear::findOrFail($id);
        
        // Check if this is the current academic year
        if ($academicYear->is_current) {
            return redirect()->route('academic-years.index')
                ->with('error', 'Cannot delete the current academic year. Please set another year as current first.');
        }
        
        // Check for related records that would prevent deletion
        $relatedRecords = [];
        
        // Check classes
        if ($academicYear->classes()->count() > 0) {
            $relatedRecords[] = $academicYear->classes()->count() . ' classes';
        }
        
        // Check assessments
        if ($academicYear->assessments()->count() > 0) {
            $relatedRecords[] = $academicYear->assessments()->count() . ' assessments';
        }
        
        // Check grades through assessments
        $gradesCount = DB::table('grades')
            ->join('assessments', 'grades.assessment_id', '=', 'assessments.assessment_id')
            ->where('assessments.academic_year_id', $id)
            ->count();
        
        if ($gradesCount > 0) {
            $relatedRecords[] = $gradesCount . ' grades';
        }
        
        // Check fee structures (direct foreign key to academic_years)
        $feeStructuresCount = DB::table('fee_structure')
            ->where('academic_year_id', $id)
            ->count();
        
        if ($feeStructuresCount > 0) {
            $relatedRecords[] = $feeStructuresCount . ' fee structures';
        }
        
        // Check examinations (direct foreign key to academic_years)
        $examinationsCount = DB::table('examinations')
            ->where('academic_year_id', $id)
            ->count();
        
        if ($examinationsCount > 0) {
            $relatedRecords[] = $examinationsCount . ' examinations';
        }
        
        // Check student fees through fee structures
        $studentFeesCount = DB::table('student_fees')
            ->join('fee_structure', 'student_fees.fee_structure_id', '=', 'fee_structure.fee_structure_id')
            ->where('fee_structure.academic_year_id', $id)
            ->count();
        
        if ($studentFeesCount > 0) {
            $relatedRecords[] = $studentFeesCount . ' student fees';
        }
        
        // Check student enrollments through classes
        $studentEnrollmentsCount = DB::table('student_enrollments')
            ->join('classes', 'student_enrollments.class_id', '=', 'classes.class_id')
            ->where('classes.academic_year_id', $id)
            ->count();
        
        if ($studentEnrollmentsCount > 0) {
            $relatedRecords[] = $studentEnrollmentsCount . ' student enrollments';
        }
        
        if (!empty($relatedRecords)) {
            $recordsList = implode(', ', $relatedRecords);
            dd($relatedRecords); // Debug output
            return redirect()->route('academic-years.index')
                ->with('error', "Cannot delete academic year. It has associated records: {$recordsList}. Please remove or transfer these records first.");
        }
        
        // Temporarily disable foreign key checks for SQLite
        DB::statement('PRAGMA foreign_keys = OFF');
        
        try {
            $academicYear->delete();
            
            return redirect()->route('academic-years.index')
                ->with('success', 'Academic year deleted successfully');
        } finally {
            // Re-enable foreign key checks
            DB::statement('PRAGMA foreign_keys = ON');
        }
    }
}