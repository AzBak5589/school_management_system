@extends('layouts.app')

@section('title', 'Edit Grade')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Edit Grade: {{ $grade->student->name }}
                        <small class="text-muted">({{ $grade->assessment->title }})</small>
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('gradebook.grades.index', $grade->assessment->id) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Grades
                        </a>
                    </div>
                </div>
                
                <form action="{{ route('gradebook.grades.update', $grade->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <!-- Assessment and Student Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">Assessment Details</h6>
                                        <p class="card-text">
                                            <strong>Title:</strong> {{ $grade->assessment->title }}<br>
                                            <strong>Subject:</strong> {{ $grade->assessment->subject->name }}<br>
                                            <strong>Class:</strong> {{ $grade->assessment->class->name }}<br>
                                            <strong>Type:</strong> {{ ucfirst($grade->assessment->type) }}<br>
                                            <strong>Maximum Marks:</strong> {{ $grade->assessment->max_marks }}<br>
                                            <strong>Weightage:</strong> {{ $grade->assessment->weightage }}%
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-info">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Student Information</h6>
                                        <p class="card-text text-white">
                                            <strong>Name:</strong> {{ $grade->student->name }}<br>
                                            <strong>Admission No:</strong> {{ $grade->student->admission_number }}<br>
                                            <strong>Current Grade:</strong> 
                                            <span class="badge badge-light">{{ $grade->marks }}/{{ $grade->assessment->max_marks }}</span>
                                            ({{ number_format($grade->percentage, 1) }}%)
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <!-- Student (Read-only) -->
                                <div class="form-group">
                                    <label>Student</label>
                                    <div class="form-control-plaintext">
                                        <strong>{{ $grade->student->name }}</strong> ({{ $grade->student->admission_number }})
                                    </div>
                                </div>

                                <!-- Marks Input -->
                                <div class="form-group">
                                    <label for="marks">Marks <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" class="form-control @error('marks') is-invalid @enderror" 
                                               id="marks" name="marks" value="{{ old('marks', $grade->marks) }}" 
                                               min="0" max="{{ $grade->assessment->max_marks }}" step="0.5" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text">/ {{ $grade->assessment->max_marks }}</span>
                                        </div>
                                    </div>
                                    @error('marks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Enter marks between 0 and {{ $grade->assessment->max_marks }}</small>
                                </div>

                                <!-- Auto-calculated fields display -->
                                <div class="form-group">
                                    <label>Percentage</label>
                                    <div class="form-control-plaintext" id="percentage-display">
                                        <strong>{{ number_format($grade->percentage, 1) }}%</strong>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Letter Grade</label>
                                    <div class="form-control-plaintext" id="letter-grade-display">
                                        @if($grade->letter_grade)
                                            <span class="badge badge-{{ $grade->letter_grade === 'A' ? 'success' : ($grade->letter_grade === 'B' ? 'info' : ($grade->letter_grade === 'C' ? 'warning' : 'danger')) }}">
                                                {{ $grade->letter_grade }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <!-- Remarks -->
                                <div class="form-group">
                                    <label for="remarks">Remarks</label>
                                    <textarea class="form-control @error('remarks') is-invalid @enderror" 
                                              id="remarks" name="remarks" rows="4" 
                                              placeholder="Optional remarks about the student's performance">{{ old('remarks', $grade->remarks) }}</textarea>
                                    @error('remarks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control @error('status') is-invalid @enderror" 
                                            id="status" name="status">
                                        <option value="graded" {{ old('status', $grade->status) == 'graded' ? 'selected' : '' }}>Graded</option>
                                        <option value="pending" {{ old('status', $grade->status) == 'pending' ? 'selected' : '' }}>Pending Review</option>
                                        <option value="absent" {{ old('status', $grade->status) == 'absent' ? 'selected' : '' }}>Absent</option>
                                        <option value="excused" {{ old('status', $grade->status) == 'excused' ? 'selected' : '' }}>Excused</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Grade Preview Card -->
                                <div class="card bg-light" id="grade-preview">
                                    <div class="card-header">
                                        <h6 class="mb-0">Updated Grade Preview</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6">
                                                <strong>Marks:</strong> <span id="preview-marks">{{ $grade->marks }}/{{ $grade->assessment->max_marks }}</span><br>
                                                <strong>Percentage:</strong> <span id="preview-percentage">{{ number_format($grade->percentage, 1) }}%</span>
                                            </div>
                                            <div class="col-6">
                                                <strong>Letter Grade:</strong> <span id="preview-letter">
                                                    @if($grade->letter_grade)
                                                        <span class="badge badge-{{ $grade->letter_grade === 'A' ? 'success' : ($grade->letter_grade === 'B' ? 'info' : ($grade->letter_grade === 'C' ? 'warning' : 'danger')) }}">
                                                            {{ $grade->letter_grade }}
                                                        </span>
                                                    @endif
                                                </span><br>
                                                <strong>Grade Points:</strong> <span id="preview-points">{{ $grade->grade_points ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Grade History -->
                                <div class="mt-3">
                                    <small class="text-muted">
                                        <strong>Originally graded by:</strong> {{ $grade->gradedBy->name ?? 'Unknown' }}<br>
                                        <strong>Created:</strong> {{ $grade->created_at->format('M d, Y g:i A') }}<br>
                                        @if($grade->updated_at != $grade->created_at)
                                            <strong>Last updated:</strong> {{ $grade->updated_at->format('M d, Y g:i A') }}
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Grade
                                </button>
                                @if($grade->assessment->status === 'published')
                                    <a href="{{ route('gradebook.grades.create', $grade->assessment->id) }}" class="btn btn-success">
                                        <i class="fas fa-plus"></i> Add Another Grade
                                    </a>
                                @endif
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="{{ route('gradebook.grades.index', $grade->assessment->id) }}" class="btn btn-light">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                                @if($grade->assessment->status === 'published')
                                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                                        <i class="fas fa-trash"></i> Delete Grade
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </form>

                @if($grade->assessment->status === 'published')
                    <!-- Hidden delete form -->
                    <form id="delete-form" action="{{ route('gradebook.grades.destroy', $grade->id) }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    var maxMarks = {{ $grade->assessment->max_marks }};
    
    // Grade calculation function
    function calculateGrade(marks) {
        var percentage = (marks / maxMarks) * 100;
        var letterGrade = '';
        var gradePoints = 0;
        
        if (percentage >= 90) {
            letterGrade = 'A+';
            gradePoints = 4.0;
        } else if (percentage >= 80) {
            letterGrade = 'A';
            gradePoints = 3.7;
        } else if (percentage >= 70) {
            letterGrade = 'B';
            gradePoints = 3.0;
        } else if (percentage >= 60) {
            letterGrade = 'C';
            gradePoints = 2.0;
        } else if (percentage >= 50) {
            letterGrade = 'D';
            gradePoints = 1.0;
        } else {
            letterGrade = 'F';
            gradePoints = 0.0;
        }
        
        return {
            percentage: percentage,
            letterGrade: letterGrade,
            gradePoints: gradePoints
        };
    }
    
    // Update displays when marks change
    $('#marks').on('input', function() {
        var marks = parseFloat($(this).val()) || 0;
        var grade = calculateGrade(marks);
        
        // Update individual displays
        $('#percentage-display').html('<strong>' + grade.percentage.toFixed(1) + '%</strong>');
        $('#letter-grade-display').html('<span class="badge badge-' + 
            (grade.letterGrade.startsWith('A') ? 'success' : 
             grade.letterGrade === 'B' ? 'info' : 
             grade.letterGrade === 'C' ? 'warning' : 'danger') + '">' + 
            grade.letterGrade + '</span>');
        
        // Update preview card
        $('#preview-marks').text(marks + '/' + maxMarks);
        $('#preview-percentage').text(grade.percentage.toFixed(1) + '%');
        $('#preview-letter').html('<span class="badge badge-' + 
            (grade.letterGrade.startsWith('A') ? 'success' : 
             grade.letterGrade === 'B' ? 'info' : 
             grade.letterGrade === 'C' ? 'warning' : 'danger') + '">' + 
            grade.letterGrade + '</span>');
        $('#preview-points').text(grade.gradePoints.toFixed(1));
        
        // Visual feedback on input
        if (grade.percentage >= 80) {
            $(this).removeClass('is-invalid is-warning').addClass('is-valid');
        } else if (grade.percentage >= 50) {
            $(this).removeClass('is-invalid is-valid').addClass('is-warning');
        } else {
            $(this).removeClass('is-valid is-warning').addClass('is-invalid');
        }
    });
    
    // Validate marks don't exceed maximum
    $('#marks').on('blur', function() {
        var marks = parseFloat($(this).val());
        
        if (marks > maxMarks) {
            alert('Marks cannot exceed maximum marks (' + maxMarks + ')');
            $(this).val(maxMarks).trigger('input');
        }
    });
    
    // Form validation
    $('form').not('#delete-form').on('submit', function(e) {
        var marks = $('#marks').val();
        
        if (!marks || marks < 0 || marks > maxMarks) {
            e.preventDefault();
            alert('Please enter valid marks between 0 and ' + maxMarks);
            $('#marks').focus();
            return false;
        }
    });
});

function confirmDelete() {
    if (confirm('Are you sure you want to delete this grade? This action cannot be undone.')) {
        document.getElementById('delete-form').submit();
    }
}
</script>
@endpush
@endsection
