<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Classes;
use App\Models\Student;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssessmentController extends Controller
{
    /**
     * Display a listing of assessments for the teacher.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Only teachers and admins can access assessments
        if (!in_array($user->role, ['teacher', 'admin'])) {
            abort(403, 'Unauthorized action.');
        }

        $query = Assessment::with(['subject', 'class', 'academicYear']);
        
        // If teacher, only show their assessments
        if ($user->role === 'teacher') {
            $query->byTeacher($user->teacher->teacher_id);
        }
        
        // Apply filters
        if ($request->filled('subject_id')) {
            $query->bySubject($request->subject_id);
        }
        
        if ($request->filled('class_id')) {
            $query->byClass($request->class_id);
        }
        
        if ($request->filled('type')) {
            $query->byType($request->type);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $assessments = $query->orderBy('assessment_date', 'desc')->paginate(15);
        
        // Get filter options
        $subjects = $user->role === 'teacher' 
            ? $user->teacher->subjects 
            : Subject::all();
            
        // Get current academic year or fallback to first available
        $currentAcademicYear = AcademicYear::current();
        $academicYearId = $currentAcademicYear ? $currentAcademicYear->academic_year_id : AcademicYear::first()?->academic_year_id;
        
        $classes = Classes::when($academicYearId, function($query, $yearId) {
                            return $query->where('academic_year_id', $yearId);
                        })
                         ->orderBy('class_name')
                         ->orderBy('section')
                         ->get();

        return view('gradebook.assessments.index', compact('assessments', 'subjects', 'classes'));
    }

    /**
     * Show the form for creating a new assessment.
     */
    public function create()
    {
        $user = Auth::user();
        
        if ($user->role !== 'teacher') {
            abort(403, 'Only teachers can create assessments.');
        }

        // Ensure the user has a teacher record
        if (!$user->teacher) {
            return redirect()->back()->with('error', 'Teacher profile not found. Please contact administrator to create your teacher profile.');
        }

        $subjects = Subject::all();
        
        // Get current academic year or fallback to first available
        $currentAcademicYear = AcademicYear::current();
        $academicYearId = $currentAcademicYear ? $currentAcademicYear->academic_year_id : AcademicYear::first()?->academic_year_id;
        
        $classes = Classes::when($academicYearId, function($query, $yearId) {
                            return $query->where('academic_year_id', $yearId);
                        })
                         ->orderBy('class_name')
                         ->orderBy('section')
                         ->get();
                         
        $academicYears = AcademicYear::orderBy('year_name', 'desc')->get();

        return view('gradebook.assessments.create', compact('subjects', 'classes', 'academicYears'));
    }

    /**
     * Store a newly created assessment.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        if ($user->role !== 'teacher') {
            abort(403, 'Only teachers can create assessments.');
        }

        // Ensure the user has a teacher record
        if (!$user->teacher) {
            return redirect()->back()->with('error', 'Teacher profile not found. Please contact administrator to create your teacher profile.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject_id' => 'required|exists:subjects,subject_id',
            'class_id' => 'required|exists:classes,class_id',
            'academic_year_id' => 'required|exists:academic_years,academic_year_id',
            'type' => 'required|in:quiz,test,assignment,project,presentation,practical,other',
            'max_marks' => 'required|numeric|min:1|max:1000',
            'weightage' => 'required|numeric|min:1|max:100',
            'assigned_date' => 'nullable|date',
            'assessment_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:assigned_date',
            'instructions' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $status = 'draft';
        if ($request->action === 'save_and_publish') {
            $status = 'published';
        }

        $assessment = Assessment::create([
            'title' => $request->title,
            'description' => $request->description,
            'subject_id' => $request->subject_id,
            'class_id' => $request->class_id,
            'teacher_id' => $user->teacher->teacher_id,
            'academic_year_id' => $request->academic_year_id,
            'type' => $request->type,
            'max_marks' => $request->max_marks,
            'weightage' => $request->weightage,
            'assigned_date' => $request->assigned_date,
            'assessment_date' => $request->assessment_date,
            'due_date' => $request->due_date,
            'instructions' => $request->instructions,
            'status' => $status,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('gradebook.assessments.show', $assessment->assessment_id)
            ->with('success', 'Assessment created successfully.');
    }

    /**
     * Display the specified assessment.
     */
    public function show($id)
    {
        $assessment = Assessment::with(['subject', 'class', 'teacher', 'academicYear', 'grades.student'])
                                ->findOrFail($id);

        $user = Auth::user();
        
        // Check permissions
        if ($user->role === 'teacher' && $assessment->teacher_id !== $user->id) {
            abort(403, 'You can only view your own assessments.');
        }

        return view('gradebook.assessments.show', compact('assessment'));
    }

    /**
     * Show the form for editing the assessment.
     */
    public function edit($id)
    {
        $assessment = Assessment::findOrFail($id);
        $user = Auth::user();
        
        // Check permissions
        if ($user->role === 'teacher' && $assessment->teacher_id !== $user->id) {
            abort(403, 'You can only edit your own assessments.');
        }

        if ($assessment->status === 'completed') {
            return redirect()->route('gradebook.assessments.show', $id)
                ->with('error', 'Completed assessments cannot be edited.');
        }

        $subjects = Subject::all();
        
        // Get current academic year or fallback to first available
        $currentAcademicYear = AcademicYear::current();
        $academicYearId = $currentAcademicYear ? $currentAcademicYear->academic_year_id : AcademicYear::first()?->academic_year_id;
        
        $classes = Classes::when($academicYearId, function($query, $yearId) {
                            return $query->where('academic_year_id', $yearId);
                        })
                         ->orderBy('class_name')
                         ->orderBy('section')
                         ->get();
                         
        $academicYears = AcademicYear::orderBy('year_name', 'desc')->get();

        return view('gradebook.assessments.edit', compact('assessment', 'subjects', 'classes', 'academicYears'));
    }

    /**
     * Update the specified assessment.
     */
    public function update(Request $request, $id)
    {
        $assessment = Assessment::findOrFail($id);
        $user = Auth::user();
        
        // Check permissions
        if ($user->role === 'teacher' && $assessment->teacher_id !== $user->id) {
            abort(403, 'You can only edit your own assessments.');
        }

        if ($assessment->status === 'completed') {
            return redirect()->route('gradebook.assessments.show', $id)
                ->with('error', 'Completed assessments cannot be edited.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject_id' => 'required|exists:subjects,subject_id',
            'class_id' => 'required|exists:classes,class_id',
            'academic_year_id' => 'required|exists:academic_years,academic_year_id',
            'type' => 'required|in:quiz,test,assignment,project,presentation,practical,other',
            'max_marks' => 'required|numeric|min:1|max:1000',
            'weightage' => 'required|numeric|min:1|max:100',
            'assigned_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:assigned_date',
            'instructions' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $assessment->update([
            'title' => $request->title,
            'description' => $request->description,
            'subject_id' => $request->subject_id,
            'class_id' => $request->class_id,
            'academic_year_id' => $request->academic_year_id,
            'type' => $request->type,
            'max_marks' => $request->max_marks,
            'weightage' => $request->weightage,
            'assigned_date' => $request->assigned_date,
            'due_date' => $request->due_date,
            'instructions' => $request->instructions,
            'is_active' => $request->has('is_active'),
        ]);

        if ($request->action === 'save_and_publish' && $assessment->status === 'draft') {
            $assessment->update(['status' => 'published']);
        }

        return redirect()->route('gradebook.assessments.show', $assessment->assessment_id)
            ->with('success', 'Assessment updated successfully.');
    }

    /**
     * Remove the specified assessment.
     */
    public function destroy($id)
    {
        $assessment = Assessment::findOrFail($id);
        $user = Auth::user();
        
        // Check permissions
        if ($user->role === 'teacher' && $assessment->teacher_id !== $user->id) {
            abort(403, 'You can only delete your own assessments.');
        }

        if ($assessment->status !== 'draft') {
            return redirect()->route('gradebook.assessments.show', $id)
                ->with('error', 'Only draft assessments can be deleted.');
        }

        $assessment->delete();

        return redirect()->route('gradebook.assessments.index')
            ->with('success', 'Assessment deleted successfully.');
    }

    /**
     * Publish the assessment (make it available to students).
     */
    public function publish($id)
    {
        $assessment = Assessment::findOrFail($id);
        $user = Auth::user();
        
        // Check permissions
        if ($user->role === 'teacher' && $assessment->teacher_id !== $user->id) {
            abort(403, 'You can only publish your own assessments.');
        }

        if ($assessment->status !== 'draft') {
            return redirect()->route('gradebook.assessments.show', $id)
                ->with('error', 'Only draft assessments can be published.');
        }

        $assessment->update(['status' => 'published']);

        return redirect()->route('gradebook.assessments.show', $assessment->assessment_id)
            ->with('success', 'Assessment published successfully.');
    }

    /**
     * Complete the assessment (mark as completed).
     */
    public function complete($id)
    {
        $assessment = Assessment::findOrFail($id);
        $user = Auth::user();
        
        // Check permissions
        if ($user->role === 'teacher' && $assessment->teacher_id !== $user->id) {
            abort(403, 'You can only complete your own assessments.');
        }

        if ($assessment->status !== 'published') {
            return redirect()->route('gradebook.assessments.show', $id)
                ->with('error', 'Only published assessments can be completed.');
        }

        $assessment->update(['status' => 'completed']);

        return redirect()->route('gradebook.assessments.show', $assessment->assessment_id)
            ->with('success', 'Assessment marked as completed.');
    }
}
