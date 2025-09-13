@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Class Results: {{ $examination->exam_name }}</h1>
        <div>
            <a href="{{ route('examinations.results', $examination->exam_id) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Classes
            </a>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                {{ $class->class_name }} - {{ $class->section }} | Academic Year: {{ $examination->academicYear->year_name }}
            </h6>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <p><strong>Exam Period:</strong> {{ $examination->start_date->format('M d, Y') }} - {{ $examination->end_date->format('M d, Y') }}</p>
                    <p><strong>Total Students:</strong> {{ $students->count() }}</p>
                </div>
                <div class="col-md-6">
                    @php
                        $now = \Carbon\Carbon::now();
                        $status = '';
                        if ($now->lt($examination->start_date)) {
                            $status = '<span class="badge bg-info">Upcoming</span>';
                        } elseif ($now->gt($examination->end_date)) {
                            $status = '<span class="badge bg-success">Completed</span>';
                        } else {
                            $status = '<span class="badge bg-warning text-dark">In Progress</span>';
                        }
                    @endphp
                    <p><strong>Status:</strong> {!! $status !!}</p>
                </div>
            </div>
        </div>
    </div>

    @if($subjects->count() > 0)
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Subjects & Results Management</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($subjects as $subject)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="h6 mb-0 font-weight-bold text-gray-800">{{ $subject->subject_name }}</div>
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                {{ $subject->subject_code }}
                                            </div>
                                            @php
                                                $subjectResults = $results->flatten()->where('subject_id', $subject->subject_id);
                                                $resultsEntered = $subjectResults->count();
                                            @endphp
                                            <div class="text-xs text-gray-600">
                                                Results: {{ $resultsEntered }}/{{ $students->count() }} students
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <a href="{{ route('examinations.results.enter', [$examination->exam_id, $class->class_id, $subject->subject_id]) }}" 
                                               class="btn btn-sm {{ $resultsEntered > 0 ? 'btn-success' : 'btn-primary' }}">
                                                <i class="fas {{ $resultsEntered > 0 ? 'fa-edit' : 'fa-plus' }}"></i>
                                                {{ $resultsEntered > 0 ? 'Edit' : 'Enter' }} Results
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        @if($students->count() > 0 && $results->count() > 0)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Student Results Overview</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Admission No.</th>
                                    @foreach($subjects as $subject)
                                        <th>{{ $subject->subject_code }}</th>
                                    @endforeach
                                    <th>Total</th>
                                    <th>Average</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($students as $student)
                                    @php
                                        $studentResults = $results->get($student->student_id, collect());
                                        $totalMarks = $studentResults->sum('marks_obtained');
                                        $totalMaxMarks = $studentResults->sum('total_marks');
                                        $average = $totalMaxMarks > 0 ? round(($totalMarks / $totalMaxMarks) * 100, 1) : 0;
                                    @endphp
                                    <tr>
                                        <td>{{ $student->full_name }}</td>
                                        <td>{{ $student->admission_number }}</td>
                                        @foreach($subjects as $subject)
                                            @php
                                                $subjectResult = $studentResults->where('subject_id', $subject->subject_id)->first();
                                            @endphp
                                            <td>
                                                @if($subjectResult)
                                                    <span class="badge bg-success">{{ $subjectResult->marks_obtained }}/{{ $subjectResult->total_marks }}</span>
                                                    <small class="text-muted d-block">{{ $subjectResult->grade }}</small>
                                                @else
                                                    <span class="badge bg-secondary">Not Entered</span>
                                                @endif
                                            </td>
                                        @endforeach
                                        <td><strong>{{ $totalMarks }}/{{ $totalMaxMarks }}</strong></td>
                                        <td>
                                            @if($average > 0)
                                                <span class="badge {{ $average >= 80 ? 'bg-success' : ($average >= 60 ? 'bg-warning' : 'bg-danger') }}">
                                                    {{ $average }}%
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">N/A</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    @else
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="alert alert-info">
                    No subjects are assigned to this class. Please assign subjects before entering examination results.
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
