<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ClassSubjectController;
use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\TimetableController;
use App\Http\Controllers\StudentAttendanceController;
use App\Http\Controllers\TeacherAttendanceController;
use App\Http\Controllers\ExaminationController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\FeeDashboardController;
use App\Http\Controllers\FeeTypeController;
use App\Http\Controllers\FeeStructureController;
use App\Http\Controllers\StudentFeeController;
use App\Http\Controllers\FeeReminderController;
use App\Http\Controllers\BulkFeeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\AuditLogController;
use App\Http\Middleware\RequireTwoFactor;
use Spatie\Permission\Middlewares\PermissionMiddleware;

// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});

// Locale switcher
Route::post('/locale', [LocaleController::class, 'switch'])->name('locale.switch');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password reset
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'processForgotPassword'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// Protected routes for all authenticated users
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [AuthController::class, 'changePassword'])->name('password.change');
    Route::post('/update-password', [AuthController::class, 'updatePassword'])->name('password.change.update');
});

// Admin routes (general) - require auth + 2FA for privileged users
Route::prefix('admin')->middleware(['auth', RequireTwoFactor::class])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users', [App\Http\Controllers\AdminController::class, 'users'])->name('admin.users');
    Route::get('/users/create', [App\Http\Controllers\AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/users', [App\Http\Controllers\AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/users/{id}/edit', [App\Http\Controllers\AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::post('/users/{id}', [App\Http\Controllers\AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/users/{id}', [App\Http\Controllers\AdminController::class, 'deleteUser'])->name('admin.users.delete');
    // Audit logs
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->middleware(PermissionMiddleware::class.':audit.view_logs')->name('admin.audit-logs.index');
});

// Teacher routes
Route::prefix('teacher')->middleware(['auth', 'role:teacher'])->group(function () {
    Route::get('/dashboard', [TeacherController::class, 'dashboard'])->name('teacher.dashboard');
    // More teacher routes will be added later
});

// Student routes
Route::prefix('student')->middleware(['auth', 'role:student'])->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    // More student routes will be added later
});

// Profile management routes
Route::prefix('profile')->middleware(['auth'])->group(function () {
    Route::get('/', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/change-password', [ProfileController::class, 'showChangePasswordForm'])->name('profile.password');
    Route::put('/update-password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

// Academic Year Management (academics.manage)
Route::prefix('admin')->middleware(['auth', PermissionMiddleware::class.':academics.manage'])->group(function () {
    Route::get('/academic-years', [AcademicYearController::class, 'index'])->name('academic-years.index');
    Route::get('/academic-years/create', [AcademicYearController::class, 'create'])->name('academic-years.create');
    Route::post('/academic-years', [AcademicYearController::class, 'store'])->name('academic-years.store');
    Route::get('/academic-years/{id}/edit', [AcademicYearController::class, 'edit'])->name('academic-years.edit');
    Route::put('/academic-years/{id}', [AcademicYearController::class, 'update'])->name('academic-years.update');
    Route::delete('/academic-years/{id}', [AcademicYearController::class, 'destroy'])->name('academic-years.destroy');
});

// Class Management Routes (academics.manage)
Route::prefix('admin')->middleware(['auth', PermissionMiddleware::class.':academics.manage'])->group(function () {
    Route::get('/classes', [ClassController::class, 'index'])->name('classes.index');
    Route::get('/classes/create', [ClassController::class, 'create'])->name('classes.create');
    Route::post('/classes', [ClassController::class, 'store'])->name('classes.store');
    Route::get('/classes/{id}/edit', [ClassController::class, 'edit'])->name('classes.edit');
    Route::put('/classes/{id}', [ClassController::class, 'update'])->name('classes.update');
    Route::delete('/classes/{id}', [ClassController::class, 'destroy'])->name('classes.destroy');
    Route::get('/classes/{id}/students', [ClassController::class, 'students'])->name('classes.students');
});

// Subject Management Routes (academics.manage)
Route::prefix('admin')->middleware(['auth', PermissionMiddleware::class.':academics.manage'])->group(function () {
    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::get('/subjects/create', [SubjectController::class, 'create'])->name('subjects.create');
    Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
    Route::get('/subjects/{id}/edit', [SubjectController::class, 'edit'])->name('subjects.edit');
    Route::put('/subjects/{id}', [SubjectController::class, 'update'])->name('subjects.update');
    Route::delete('/subjects/{id}', [SubjectController::class, 'destroy'])->name('subjects.destroy');
});

// Class Subject Assignment Routes (academics.manage)
Route::prefix('admin')->middleware(['auth', PermissionMiddleware::class.':academics.manage'])->group(function () {
    Route::get('/classes/{classId}/subjects', [ClassSubjectController::class, 'index'])->name('classes.subjects.index');
    Route::get('/classes/{classId}/subjects/create', [ClassSubjectController::class, 'create'])->name('classes.subjects.create');
    Route::post('/classes/{classId}/subjects', [ClassSubjectController::class, 'store'])->name('classes.subjects.store');
    Route::get('/classes/{classId}/subjects/{id}/edit', [ClassSubjectController::class, 'edit'])->name('classes.subjects.edit');
    Route::put('/classes/{classId}/subjects/{id}', [ClassSubjectController::class, 'update'])->name('classes.subjects.update');
    Route::delete('/classes/{classId}/subjects/{id}', [ClassSubjectController::class, 'destroy'])->name('classes.subjects.destroy');
});

// Curriculum Routes (academics.manage)
Route::middleware(['auth', PermissionMiddleware::class.':academics.manage'])->group(function () {
    Route::get('/curriculum', [CurriculumController::class, 'index'])->name('curriculum.index');
    Route::get('/curriculum/create', [CurriculumController::class, 'create'])->name('curriculum.create');
    Route::post('/curriculum', [CurriculumController::class, 'store'])->name('curriculum.store');
    Route::get('/curriculum/{id}', [CurriculumController::class, 'show'])->name('curriculum.show');
    Route::get('/curriculum/{id}/edit', [CurriculumController::class, 'edit'])->name('curriculum.edit');
    Route::put('/curriculum/{id}', [CurriculumController::class, 'update'])->name('curriculum.update');
    Route::delete('/curriculum/{id}', [CurriculumController::class, 'destroy'])->name('curriculum.destroy');
});

// Timetable Routes (timetable.manage)
Route::middleware(['auth', PermissionMiddleware::class.':timetable.manage'])->group(function () {
    Route::get('/timetable', [TimetableController::class, 'index'])->name('timetable.index');
    Route::get('/timetable/class/{classId}/create', [TimetableController::class, 'create'])->name('timetable.create');
    Route::post('/timetable/class/{classId}', [TimetableController::class, 'store'])->name('timetable.store');
    Route::get('/timetable/class/{classId}/edit/{id}', [TimetableController::class, 'edit'])->name('timetable.edit');
    Route::put('/timetable/class/{classId}/{id}', [TimetableController::class, 'update'])->name('timetable.update');
    Route::delete('/timetable/class/{classId}/{id}', [TimetableController::class, 'destroy'])->name('timetable.destroy');
});

// Student Attendance Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/attendance/student', [StudentAttendanceController::class, 'index'])->name('student.attendance.index');
    Route::post('/attendance/student', [StudentAttendanceController::class, 'store'])->name('student.attendance.store');
    Route::get('/attendance/student/report', [StudentAttendanceController::class, 'report'])->name('student.attendance.report');
    Route::get('/my-attendance', [StudentAttendanceController::class, 'studentReport'])->name('student.attendance.my-report');
});

// Teacher Attendance Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/attendance/teacher', [TeacherAttendanceController::class, 'index'])->name('teacher.attendance.index');
    Route::post('/attendance/teacher', [TeacherAttendanceController::class, 'store'])->name('teacher.attendance.store');
    Route::get('/attendance/teacher/report', [TeacherAttendanceController::class, 'report'])->name('teacher.attendance.report');
    Route::get('/attendance/teacher/export', [TeacherAttendanceController::class, 'export'])->name('teacher.attendance.export');
    Route::get('/attendance/teacher/print', [TeacherAttendanceController::class, 'print'])->name('teacher.attendance.print');
});

// Examination Routes (exams.manage)
Route::middleware(['auth', PermissionMiddleware::class.':exams.manage'])->group(function () {
    Route::get('/examinations', [ExaminationController::class, 'index'])->name('examinations.index');
    Route::get('/examinations/create', [ExaminationController::class, 'create'])->name('examinations.create');
    Route::post('/examinations', [ExaminationController::class, 'store'])->name('examinations.store');
    Route::get('/examinations/{id}', [ExaminationController::class, 'show'])->name('examinations.show');
    Route::get('/examinations/{id}/edit', [ExaminationController::class, 'edit'])->name('examinations.edit');
    Route::put('/examinations/{id}', [ExaminationController::class, 'update'])->name('examinations.update');
    Route::delete('/examinations/{id}', [ExaminationController::class, 'destroy'])->name('examinations.destroy');
    
    // Exam Schedule Routes
    Route::get('/examinations/{id}/schedules', [ExaminationController::class, 'schedules'])->name('examinations.schedules');
    Route::post('/examinations/{id}/schedules', [ExaminationController::class, 'storeSchedule'])->name('examinations.schedules.store');
    Route::get('/examinations/{id}/schedules/{scheduleId}/edit', [ExaminationController::class, 'editSchedule'])->name('examinations.schedules.edit');
    Route::put('/examinations/{id}/schedules/{scheduleId}', [ExaminationController::class, 'updateSchedule'])->name('examinations.schedules.update');
    Route::delete('/examinations/{id}/schedules/{scheduleId}', [ExaminationController::class, 'destroySchedule'])->name('examinations.schedules.destroy');
    
    // Exam Results Routes
    Route::get('/examinations/{id}/results', [ExaminationController::class, 'results'])->name('examinations.results');
    Route::get('/examinations/{id}/results/class/{classId}', [ExaminationController::class, 'classResults'])->name('examinations.class_results');
    Route::get('/examinations/{id}/results/class/{classId}/subject/{subjectId}', [ExaminationController::class, 'enterResults'])->name('examinations.results.enter');
    Route::post('/examinations/{id}/results/class/{classId}/subject/{subjectId}', [ExaminationController::class, 'storeResults'])->name('examinations.results.store');
    Route::get('/my-results', [ExaminationController::class, 'studentResults'])->name('examinations.student_results');
});

// Fees module - restrict by permission and enforce 2FA
Route::middleware(['auth', RequireTwoFactor::class, PermissionMiddleware::class.':fee.manage'])->prefix('fees')->name('fees.')->group(function () {
    // Fee Dashboard
    Route::get('/dashboard', [FeeDashboardController::class, 'index'])->name('dashboard');
    
    // Fee Types
    Route::resource('types', FeeTypeController::class);
    
    // Fee Structures
    Route::resource('structures', FeeStructureController::class);
    Route::get('/structures/get-classes/{academicYearId}', [FeeStructureController::class, 'getClasses'])->name('structures.get-classes');
    Route::get('/structures/{id}/apply-to-students', [FeeStructureController::class, 'applyToStudents'])->name('structures.apply-to-students');
    Route::post('/structures/{id}/process-apply', [FeeStructureController::class, 'processApplyToStudents'])->name('structures.process-apply');
    
    // Student Fees
    Route::get('/students', [StudentFeeController::class, 'index'])->name('students.index');
    Route::get('/students/{id}', [StudentFeeController::class, 'show'])->name('students.show');
    Route::get('/students/{id}/edit', [StudentFeeController::class, 'edit'])->name('students.edit');
    Route::put('/students/{id}', [StudentFeeController::class, 'update'])->name('students.update');
    Route::delete('/students/{id}', [StudentFeeController::class, 'destroy'])->name('students.destroy');
    Route::get('/students/{id}/record-payment', [StudentFeeController::class, 'recordPayment'])->name('students.record-payment');
    Route::post('/students/{id}/store-payment', [StudentFeeController::class, 'storePayment'])->name('students.store-payment');
    
    // Fee reminders
    Route::prefix('reminders')->name('reminders.')->group(function () {
        Route::get('/', [FeeReminderController::class, 'index'])->name('index');
        Route::post('/send', [FeeReminderController::class, 'send'])->name('send');
        Route::get('/log', [FeeReminderController::class, 'log'])->name('log');
        Route::get('/student/{id}', [FeeReminderController::class, 'sendIndividual'])->name('student');
        Route::post('/student/{id}', [FeeReminderController::class, 'processIndividual'])->name('student.process');
    });
    
    // Bulk Operations
    Route::prefix('bulk')->name('bulk.')->group(function () {
        Route::get('/', [BulkFeeController::class, 'index'])->name('index');
        Route::post('/', [BulkFeeController::class, 'process'])->name('process');
        Route::get('/import', [BulkFeeController::class, 'importForm'])->name('import-form');
        Route::post('/import', [BulkFeeController::class, 'importProcess'])->name('import-process');
    });
});

// Payments module - restrict by permission and enforce 2FA
Route::middleware(['auth', RequireTwoFactor::class, PermissionMiddleware::class.':payment.manage'])->prefix('payments')->name('payments.')->group(function () {
    Route::get('/', [PaymentController::class, 'index'])->name('index');
    Route::get('/create', [PaymentController::class, 'create'])->name('create');
    Route::post('/store', [PaymentController::class, 'store'])->name('store');
    
    // Payment Reports (must be before {id} routes)
    Route::get('/reports', [PaymentController::class, 'reports'])->name('reports');
    Route::get('/reports/export', [PaymentController::class, 'exportReport'])->name('reports.export');
    Route::get('/reports/print', [PaymentController::class, 'printReport'])->name('reports.print');
    Route::get('/reports/pdf', [PaymentController::class, 'pdfReport'])->name('reports.pdf');
    
    Route::get('/{id}', [PaymentController::class, 'show'])->name('show');
    Route::get('/{id}/receipt', [PaymentController::class, 'receipt'])->name('receipt');
    Route::get('/{id}/download-receipt', [PaymentController::class, 'downloadReceipt'])->name('download-receipt');
    Route::delete('/{id}', [PaymentController::class, 'destroy'])->name('destroy');
});

// Student Fee Routes
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/fees', [StudentFeeController::class, 'studentFees'])->name('fees.index');
    Route::get('/payments/history', [PaymentController::class, 'studentPayments'])->name('payments.history');
});

// Gradebook Routes
Route::middleware(['auth'])->prefix('gradebook')->name('gradebook.')->group(function () {
    // Assessment routes
    Route::get('/assessments', [AssessmentController::class, 'index'])->name('assessments.index');
    Route::get('/assessments/create', [AssessmentController::class, 'create'])->name('assessments.create');
    Route::post('/assessments', [AssessmentController::class, 'store'])->name('assessments.store');
    Route::get('/assessments/{id}', [AssessmentController::class, 'show'])->name('assessments.show');
    Route::get('/assessments/{id}/edit', [AssessmentController::class, 'edit'])->name('assessments.edit');
    Route::put('/assessments/{id}', [AssessmentController::class, 'update'])->name('assessments.update');
    Route::delete('/assessments/{id}', [AssessmentController::class, 'destroy'])->name('assessments.destroy');
    Route::post('/assessments/{id}/publish', [AssessmentController::class, 'publish'])->name('assessments.publish');
    Route::post('/assessments/{id}/complete', [AssessmentController::class, 'complete'])->name('assessments.complete');
    
    // Grade routes
    Route::get('/assessments/{assessmentId}/grades', [GradeController::class, 'index'])->name('grades.index');
    Route::get('/assessments/{assessmentId}/grades/create', [GradeController::class, 'create'])->name('grades.create');
    Route::post('/assessments/{assessmentId}/grades', [GradeController::class, 'store'])->name('grades.store');
    Route::get('/grades/{id}/edit', [GradeController::class, 'edit'])->name('grades.edit');
    Route::put('/grades/{id}', [GradeController::class, 'update'])->name('grades.update');
    Route::delete('/grades/{id}', [GradeController::class, 'destroy'])->name('grades.destroy');
    Route::put('/assessments/{assessmentId}/grades/bulk', [GradeController::class, 'bulkUpdate'])->name('grades.bulk-update');
    Route::get('/assessments/{assessmentId}/grades/export', [GradeController::class, 'export'])->name('grades.export');
    Route::get('/assessments/{assessmentId}/grades/statistics', [GradeController::class, 'statistics'])->name('grades.statistics');
});

// Student-specific fee management for admin - protect with fee.manage
Route::middleware(['auth', RequireTwoFactor::class, PermissionMiddleware::class.':fee.manage'])->prefix('admin/students')->name('admin.students.')->group(function () {
    Route::get('/{id}/fees', 'StudentController@fees')->name('fees');
    Route::get('/{id}/add-fee', 'StudentController@addFee')->name('add-fee');
    Route::post('/{id}/store-fee', 'StudentController@storeFee')->name('store-fee');
    Route::get('/{id}/fee-statement', 'StudentController@feeStatement')->name('fee-statement');
    Route::get('/{id}/payment-history', 'StudentController@paymentHistory')->name('payment-history');
});

Route::middleware(['auth', RequireTwoFactor::class, PermissionMiddleware::class.':fee.manage'])->prefix('fees/students')->name('fees.students.')->group(function () {
    Route::get('/{id}', [StudentFeeController::class, 'show'])->name('show');
    Route::get('/{id}/fees', [StudentFeeController::class, 'studentFees'])->name('fees');
    Route::get('/{id}/add-fee', [StudentFeeController::class, 'addFee'])->name('add-fee');
    Route::post('/{id}/store-fee', [StudentFeeController::class, 'storeFee'])->name('store-fee');
    Route::get('/{id}/statement', [StudentFeeController::class, 'statement'])->name('statement');
    Route::get('/{id}/payments', [StudentFeeController::class, 'payments'])->name('payments');
    Route::get('/{id}/record-payment', [StudentFeeController::class, 'recordPaymentForStudent'])->name('record-payment');
    Route::post('/{id}/store-payment', [StudentFeeController::class, 'storePayment'])->name('store-payment');
});

Route::get('fees/bulk/download-template', [BulkFeeController::class, 'downloadTemplate'])->name('fees.bulk.download-template');

// Two-Factor Authentication Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/two-factor/setup', [TwoFactorController::class, 'setup'])->name('two-factor.setup');
    Route::post('/two-factor/verify', [TwoFactorController::class, 'verify'])->name('two-factor.verify');
    Route::get('/two-factor/challenge', [TwoFactorController::class, 'challenge'])->name('two-factor.challenge');
    Route::post('/two-factor/verify-challenge', [TwoFactorController::class, 'verifyChallenge'])->name('two-factor.verify-challenge');
    Route::get('/two-factor/recovery-codes', [TwoFactorController::class, 'generateRecoveryCodes'])->name('two-factor.recovery-codes');
    Route::post('/two-factor/disable', [TwoFactorController::class, 'disable'])->name('two-factor.disable');
});

// Admin 2FA Management Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/two-factor/manage', [TwoFactorController::class, 'adminManage'])->name('two-factor.manage');
    Route::post('/two-factor/reset/{userId}', [TwoFactorController::class, 'adminReset'])->name('two-factor.reset');
});

// Student Enrollment Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::get('/enrollments/create', [EnrollmentController::class, 'create'])->name('enrollments.create');
    Route::post('/enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
    Route::get('/enrollments/class/{classId}', [EnrollmentController::class, 'classStudents'])->name('enrollments.class-students');
    Route::put('/enrollments/{enrollmentId}/status', [EnrollmentController::class, 'updateStatus'])->name('enrollments.update-status');
    Route::post('/enrollments/bulk', [EnrollmentController::class, 'bulkEnroll'])->name('enrollments.bulk');
});