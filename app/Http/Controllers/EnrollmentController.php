<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Classes;
use App\Models\StudentEnrollment;
use Illuminate\Support\Facades\DB;

class EnrollmentController extends Controller
{
    /**
     * Show enrollment management page
     */
    public function index()
    {
        $enrollments = StudentEnrollment::with(['student.user', 'class'])
            ->orderBy('enrollment_date', 'desc')
            ->paginate(20);

        return view('admin.enrollments.index', compact('enrollments'));
    }

    /**
     * Show form to enroll student in class
     */
    public function create()
    {
        $students = Student::with('user')
            ->whereHas('user', function($q) {
                $q->where('is_active', true);
            })
            ->get();
            
        $classes = Classes::all();

        return view('admin.enrollments.create', compact('students', 'classes'));
    }

    /**
     * Store new enrollment
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,student_id',
            'class_id' => 'required|exists:classes,class_id',
            'enrollment_date' => 'required|date',
            'status' => 'required|in:active,inactive',
            'remarks' => 'nullable|string|max:500'
        ]);

        // Check if student is already enrolled in this class
        $existingEnrollment = StudentEnrollment::where('student_id', $request->student_id)
            ->where('class_id', $request->class_id)
            ->first();

        if ($existingEnrollment) {
            return back()->withErrors(['student_id' => 'Student is already enrolled in this class.']);
        }

        StudentEnrollment::create([
            'student_id' => $request->student_id,
            'class_id' => $request->class_id,
            'enrollment_date' => $request->enrollment_date,
            'status' => $request->status,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('admin.enrollments.index')
            ->with('success', 'Student enrolled successfully!');
    }

    /**
     * Show students in a specific class
     */
    public function classStudents($classId)
    {
        $class = Classes::findOrFail($classId);
        $enrollments = StudentEnrollment::with(['student.user'])
            ->where('class_id', $classId)
            ->where('status', 'active')
            ->get();

        return view('admin.enrollments.class-students', compact('class', 'enrollments'));
    }

    /**
     * Update enrollment status
     */
    public function updateStatus(Request $request, $enrollmentId)
    {
        $request->validate([
            'status' => 'required|in:active,inactive,graduated,transferred',
            'remarks' => 'nullable|string|max:500'
        ]);

        $enrollment = StudentEnrollment::findOrFail($enrollmentId);
        $enrollment->update([
            'status' => $request->status,
            'remarks' => $request->remarks,
        ]);

        return back()->with('success', 'Enrollment status updated successfully!');
    }

    /**
     * Bulk enroll students
     */
    public function bulkEnroll(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,class_id',
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,student_id',
            'enrollment_date' => 'required|date',
        ]);

        $enrollments = [];
        $errors = [];

        foreach ($request->student_ids as $studentId) {
            // Check if already enrolled
            $exists = StudentEnrollment::where('student_id', $studentId)
                ->where('class_id', $request->class_id)
                ->exists();

            if (!$exists) {
                $enrollments[] = [
                    'student_id' => $studentId,
                    'class_id' => $request->class_id,
                    'enrollment_date' => $request->enrollment_date,
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            } else {
                $student = Student::with('user')->find($studentId);
                $errors[] = $student->user->username . ' is already enrolled';
            }
        }

        if (!empty($enrollments)) {
            StudentEnrollment::insert($enrollments);
        }

        $message = count($enrollments) . ' students enrolled successfully!';
        if (!empty($errors)) {
            $message .= ' Skipped: ' . implode(', ', $errors);
        }

        return back()->with('success', $message);
    }
}
