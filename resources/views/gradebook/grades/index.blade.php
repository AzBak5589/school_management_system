@extends('layouts.app')

@section('title', 'Manage Grades')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Grades for: {{ $assessment->title }}
                        <small class="text-muted">({{ $assessment->class->name }} - {{ $assessment->subject->name }})</small>
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('gradebook.assessments.show', $assessment->id) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Assessment
                        </a>
                        @if(auth()->user()->role === 'teacher' && ($assessment->teacher_id === auth()->id() || auth()->user()->role === 'admin'))
                            <a href="{{ route('gradebook.grades.create', $assessment->id) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Add Grade
                            </a>
                            <a href="{{ route('gradebook.grades.export', $assessment->id) }}" class="btn btn-success btn-sm">
                                <i class="fas fa-download"></i> Export
                            </a>
                            <a href="{{ route('gradebook.grades.statistics', $assessment->id) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-chart-bar"></i> Statistics
                            </a>
                        @endif
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Assessment Info -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <strong>Maximum Marks:</strong> {{ $assessment->max_marks }}
                        </div>
                        <div class="col-md-3">
                            <strong>Weightage:</strong> {{ $assessment->weightage }}%
                        </div>
                        <div class="col-md-3">
                            <strong>Students Graded:</strong> {{ $grades->count() }}
                        </div>
                        <div class="col-md-3">
                            <strong>Average Score:</strong> 
                            @if($grades->count() > 0)
                                {{ number_format($grades->avg('marks'), 1) }} ({{ number_format(($grades->avg('marks') / $assessment->max_marks) * 100, 1) }}%)
                            @else
                                N/A
                            @endif
                        </div>
                    </div>

                    @if(auth()->user()->role === 'teacher' && ($assessment->teacher_id === auth()->id() || auth()->user()->role === 'admin') && $assessment->status === 'published')
                        <!-- Bulk Grade Entry Form -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#bulkGradeForm">
                                        <i class="fas fa-edit"></i> Bulk Grade Entry
                                    </button>
                                </h5>
                            </div>
                            <div id="bulkGradeForm" class="collapse">
                                <div class="card-body">
                                    <form action="{{ route('gradebook.grades.bulk-update', $assessment->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Student</th>
                                                        <th>Marks (Max: {{ $assessment->max_marks }})</th>
                                                        <th>Remarks</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($students as $student)
                                                        @php
                                                            $existingGrade = $grades->where('student_id', $student->id)->first();
                                                        @endphp
                                                        <tr>
                                                            <td>
                                                                <strong>{{ $student->name }}</strong><br>
                                                                <small class="text-muted">{{ $student->admission_number }}</small>
                                                                <input type="hidden" name="grades[{{ $student->id }}][student_id]" value="{{ $student->id }}">
                                                            </td>
                                                            <td>
                                                                <input type="number" 
                                                                       class="form-control form-control-sm" 
                                                                       name="grades[{{ $student->id }}][marks]" 
                                                                       value="{{ $existingGrade ? $existingGrade->marks : '' }}"
                                                                       min="0" 
                                                                       max="{{ $assessment->max_marks }}" 
                                                                       step="0.5"
                                                                       placeholder="Enter marks">
                                                            </td>
                                                            <td>
                                                                <input type="text" 
                                                                       class="form-control form-control-sm" 
                                                                       name="grades[{{ $student->id }}][remarks]" 
                                                                       value="{{ $existingGrade ? $existingGrade->remarks : '' }}"
                                                                       placeholder="Optional remarks">
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="text-right">
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save"></i> Save All Grades
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Grades Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Admission No.</th>
                                    <th>Marks</th>
                                    <th>Percentage</th>
                                    <th>Letter Grade</th>
                                    <th>Grade Points</th>
                                    <th>Remarks</th>
                                    <th>Graded By</th>
                                    <th>Date</th>
                                    @if(auth()->user()->role === 'teacher' && ($assessment->teacher_id === auth()->id() || auth()->user()->role === 'admin'))
                                        <th>Actions</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $student)
                                    @php
                                        $grade = $grades->where('student_id', $student->id)->first();
                                    @endphp
                                    <tr class="{{ $grade ? '' : 'table-warning' }}">
                                        <td>
                                            <strong>{{ $student->name }}</strong>
                                            @if(!$grade)
                                                <br><small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Not graded</small>
                                            @endif
                                        </td>
                                        <td>{{ $student->admission_number }}</td>
                                        <td>
                                            @if($grade)
                                                <span class="badge badge-{{ $grade->percentage >= 80 ? 'success' : ($grade->percentage >= 60 ? 'warning' : 'danger') }}">
                                                    {{ $grade->marks }}/{{ $assessment->max_marks }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($grade)
                                                {{ number_format($grade->percentage, 1) }}%
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($grade && $grade->letter_grade)
                                                <span class="badge badge-{{ $grade->letter_grade === 'A' ? 'success' : ($grade->letter_grade === 'B' ? 'info' : ($grade->letter_grade === 'C' ? 'warning' : 'danger')) }}">
                                                    {{ $grade->letter_grade }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($grade)
                                                {{ $grade->grade_points ?? '-' }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($grade && $grade->remarks)
                                                <small>{{ Str::limit($grade->remarks, 30) }}</small>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($grade)
                                                {{ $grade->gradedBy->name ?? 'Unknown' }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($grade)
                                                {{ $grade->updated_at->format('M d, Y') }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        @if(auth()->user()->role === 'teacher' && ($assessment->teacher_id === auth()->id() || auth()->user()->role === 'admin'))
                                            <td>
                                                <div class="btn-group" role="group">
                                                    @if($grade)
                                                        <a href="{{ route('gradebook.grades.edit', $grade->id) }}" 
                                                           class="btn btn-sm btn-warning" title="Edit Grade">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        @if($assessment->status === 'published')
                                                            <form action="{{ route('gradebook.grades.destroy', $grade->id) }}" 
                                                                  method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                                        title="Delete Grade" 
                                                                        onclick="return confirm('Are you sure you want to delete this grade?')">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @else
                                                        <a href="{{ route('gradebook.grades.create', $assessment->id) }}?student_id={{ $student->id }}" 
                                                           class="btn btn-sm btn-primary" title="Add Grade">
                                                            <i class="fas fa-plus"></i> Grade
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ auth()->user()->role === 'teacher' ? '10' : '9' }}" class="text-center">
                                            <div class="py-4">
                                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                                <h5 class="text-muted">No students found in this class</h5>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($grades->count() > 0)
                        <hr>
                        <!-- Quick Statistics -->
                        <div class="row">
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-success">
                                        <i class="fas fa-trophy"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Highest Score</span>
                                        <span class="info-box-number">{{ $grades->max('marks') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-warning">
                                        <i class="fas fa-arrow-down"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Lowest Score</span>
                                        <span class="info-box-number">{{ $grades->min('marks') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-info">
                                        <i class="fas fa-users"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Pass Rate</span>
                                        <span class="info-box-number">
                                            {{ number_format(($grades->where('percentage', '>=', 50)->count() / $grades->count()) * 100, 1) }}%
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="info-box">
                                    <span class="info-box-icon bg-primary">
                                        <i class="fas fa-star"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">A Grades</span>
                                        <span class="info-box-number">{{ $grades->where('letter_grade', 'A')->count() }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-calculate percentage when marks are entered
    $('input[name*="[marks]"]').on('input', function() {
        var marks = parseFloat($(this).val()) || 0;
        var maxMarks = {{ $assessment->max_marks }};
        var percentage = (marks / maxMarks) * 100;
        
        // You could add visual feedback here
        if (percentage >= 80) {
            $(this).removeClass('is-invalid is-warning').addClass('is-valid');
        } else if (percentage >= 50) {
            $(this).removeClass('is-invalid is-valid').addClass('is-warning');
        } else if (marks > 0) {
            $(this).removeClass('is-valid is-warning').addClass('is-invalid');
        } else {
            $(this).removeClass('is-valid is-warning is-invalid');
        }
    });
    
    // Validate marks don't exceed maximum
    $('input[name*="[marks]"]').on('blur', function() {
        var marks = parseFloat($(this).val());
        var maxMarks = {{ $assessment->max_marks }};
        
        if (marks > maxMarks) {
            alert('Marks cannot exceed maximum marks (' + maxMarks + ')');
            $(this).val(maxMarks);
        }
    });
});
</script>
@endpush
@endsection
