<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Assessment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GradeController extends Controller
{
    /**
     * Display grades for a specific assessment.
     */
    public function index($assessmentId)
    {
        $assessment = Assessment::with(['subject', 'class', 'teacher', 'grades.student'])->findOrFail($assessmentId);
        $user = Auth::user();
        
        // Check permissions
        if ($user->role === 'teacher' && $assessment->teacher_id !== $user->id) {
            abort(403, 'You can only view grades for your own assessments.');
        }

        // Get students in the class
        $students = Student::where('class_id', $assessment->class_id)
                          ->orderBy('name')
                          ->get();
                          
        // Get existing grades
        $grades = $assessment->grades;

        return view('gradebook.grades.index', compact('assessment', 'students', 'grades'));
    }

    /**
     * Show the form for entering grades for an assessment.
     */
    public function create($assessmentId)
    {
        $assessment = Assessment::with(['subject', 'class', 'teacher'])->findOrFail($assessmentId);
        $user = Auth::user();
        
        // Only teachers can enter grades
        if ($user->role !== 'teacher') {
            abort(403, 'Only teachers can enter grades.');
        }
        
        // Check permissions
        if ($assessment->teacher_id !== $user->id) {
            abort(403, 'You can only enter grades for your own assessments.');
        }

        // Get students in the class
        $students = Student::where('class_id', $assessment->class_id)
                          ->orderBy('name')
                          ->get();

        return view('gradebook.grades.create', compact('assessment', 'students'));
    }

    /**
     * Store grades for students.
     */
    public function store(Request $request, $assessmentId)
    {
        $assessment = Assessment::findOrFail($assessmentId);
        $user = Auth::user();
        
        // Only teachers can enter grades
        if ($user->role !== 'teacher') {
            abort(403, 'Only teachers can enter grades.');
        }
        
        // Check permissions
        if ($assessment->teacher_id !== $user->id) {
            abort(403, 'You can only enter grades for your own assessments.');
        }

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'marks' => 'required|numeric|min:0|max:' . $assessment->max_marks,
            'remarks' => 'nullable|string|max:500',
            'status' => 'required|in:graded,pending,absent,excused',
        ]);

        $grade = Grade::create([
            'assessment_id' => $assessmentId,
            'student_id' => $request->student_id,
            'marks' => $request->marks,
            'remarks' => $request->remarks,
            'status' => $request->status,
            'graded_by' => $user->id,
        ]);

        if ($request->action === 'save_and_next') {
            // Find next student without grade
            $nextStudent = Student::where('class_id', $assessment->class_id)
                                 ->whereNotIn('id', function($query) use ($assessmentId) {
                                     $query->select('student_id')
                                           ->from('grades')
                                           ->where('assessment_id', $assessmentId);
                                 })
                                 ->orderBy('name')
                                 ->first();
            
            if ($nextStudent) {
                return redirect()->route('gradebook.grades.create', $assessmentId)
                                ->with('success', 'Grade saved successfully.')
                                ->with('student_id', $nextStudent->id);
            }
        }

        return redirect()->route('gradebook.grades.index', $assessmentId)
                        ->with('success', 'Grade saved successfully.');
    }

    /**
     * Show the form for editing a grade.
     */
    public function edit($id)
    {
        $grade = Grade::with(['assessment.subject', 'assessment.class', 'student'])->findOrFail($id);
        $user = Auth::user();
        
        // Check permissions
        if ($user->role === 'teacher' && $grade->assessment->teacher_id !== $user->id) {
            abort(403, 'You can only edit grades for your own assessments.');
        }

        return view('gradebook.grades.edit', compact('grade'));
    }

    /**
     * Update the specified grade.
     */
    public function update(Request $request, $id)
    {
        $grade = Grade::with('assessment')->findOrFail($id);
        $user = Auth::user();
        
        // Check permissions
        if ($user->role === 'teacher' && $grade->assessment->teacher_id !== $user->id) {
            abort(403, 'You can only edit grades for your own assessments.');
        }

        $request->validate([
            'marks' => 'required|numeric|min:0|max:' . $grade->assessment->max_marks,
            'remarks' => 'nullable|string|max:500',
            'status' => 'required|in:graded,pending,absent,excused',
        ]);

        $grade->update([
            'marks' => $request->marks,
            'remarks' => $request->remarks,
            'status' => $request->status,
            'graded_by' => $user->id,
        ]);

        return redirect()->route('gradebook.grades.index', $grade->assessment_id)
                        ->with('success', 'Grade updated successfully.');
    }

    /**
     * Remove the specified grade.
     */
    public function destroy($id)
    {
        $grade = Grade::with('assessment')->findOrFail($id);
        $user = Auth::user();
        
        // Check permissions
        if ($user->role === 'teacher' && $grade->assessment->teacher_id !== $user->id) {
            abort(403, 'You can only delete grades for your own assessments.');
        }

        $assessmentId = $grade->assessment_id;
        $grade->delete();

        return redirect()->route('gradebook.grades.index', $assessmentId)
                        ->with('success', 'Grade deleted successfully.');
    }

    /**
     * Bulk update grades for an assessment.
     */
    public function bulkUpdate(Request $request, $assessmentId)
    {
        $assessment = Assessment::findOrFail($assessmentId);
        $user = Auth::user();
        
        // Check permissions
        if ($user->role !== 'teacher' || $assessment->teacher_id !== $user->id) {
            abort(403, 'You can only update grades for your own assessments.');
        }

        $request->validate([
            'grades' => 'required|array',
            'grades.*.student_id' => 'required|exists:students,id',
            'grades.*.marks' => 'nullable|numeric|min:0|max:' . $assessment->max_marks,
            'grades.*.remarks' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->grades as $gradeData) {
                if (!empty($gradeData['marks'])) {
                    Grade::updateOrCreate([
                        'assessment_id' => $assessmentId,
                        'student_id' => $gradeData['student_id'],
                    ], [
                        'marks' => $gradeData['marks'],
                        'remarks' => $gradeData['remarks'] ?? null,
                        'status' => 'graded',
                        'graded_by' => $user->id,
                    ]);
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Failed to update grades.');
        }

        return redirect()->route('gradebook.grades.index', $assessmentId)
                        ->with('success', 'Grades updated successfully.');
    }

    /**
     * Export grades for an assessment.
     */
    public function export($assessmentId)
    {
        $assessment = Assessment::with(['subject', 'class', 'grades.student'])->findOrFail($assessmentId);
        $user = Auth::user();
        
        // Check permissions
        if ($user->role === 'teacher' && $assessment->teacher_id !== $user->id) {
            abort(403, 'You can only export grades for your own assessments.');
        }

        // This would typically use a package like Laravel Excel
        // For now, return a simple CSV response
        $filename = 'grades_' . $assessment->title . '_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($assessment) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'Student Name',
                'Admission Number',
                'Marks',
                'Percentage',
                'Letter Grade',
                'Remarks',
                'Status'
            ]);
            
            foreach ($assessment->grades as $grade) {
                fputcsv($file, [
                    $grade->student->name,
                    $grade->student->admission_number ?? '',
                    $grade->marks,
                    $grade->percentage,
                    $grade->letter_grade,
                    $grade->remarks,
                    $grade->status
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show statistics for an assessment.
     */
    public function statistics($assessmentId)
    {
        $assessment = Assessment::with(['subject', 'class', 'grades.student'])->findOrFail($assessmentId);
        $user = Auth::user();
        
        // Check permissions
        if ($user->role === 'teacher' && $assessment->teacher_id !== $user->id) {
            abort(403, 'You can only view statistics for your own assessments.');
        }

        $grades = $assessment->grades->where('status', 'graded');
        
        $statistics = [
            'total_students' => Student::where('class_id', $assessment->class_id)->count(),
            'graded_count' => $grades->count(),
            'pending_count' => $assessment->grades->where('status', 'pending')->count(),
            'absent_count' => $assessment->grades->where('status', 'absent')->count(),
            'average_marks' => $grades->avg('marks'),
            'highest_marks' => $grades->max('marks'),
            'lowest_marks' => $grades->min('marks'),
            'pass_count' => $grades->where('percentage', '>=', 50)->count(),
            'fail_count' => $grades->where('percentage', '<', 50)->count(),
            'grade_distribution' => $grades->groupBy('letter_grade')->map->count(),
        ];

        return view('gradebook.grades.statistics', compact('assessment', 'statistics'));
    }
}
