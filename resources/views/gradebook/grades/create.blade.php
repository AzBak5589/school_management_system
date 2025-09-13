@extends('layouts.app')

@section('title', 'Add Grade')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Add Grade for: {{ $assessment->title }}
                        <small class="text-muted">({{ $assessment->class->name }} - {{ $assessment->subject->name }})</small>
                    </h3>
                    <div class="card-tools">
                        <a href="{{ route('gradebook.grades.index', $assessment->id) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Grades
                        </a>
                    </div>
                </div>
                
                <form action="{{ route('gradebook.grades.store', $assessment->id) }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <!-- Assessment Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">Assessment Details</h6>
                                        <p class="card-text">
                                            <strong>Subject:</strong> {{ $assessment->subject->name }}<br>
                                            <strong>Class:</strong> {{ $assessment->class->name }}<br>
                                            <strong>Type:</strong> {{ ucfirst($assessment->type) }}<br>
                                            <strong>Maximum Marks:</strong> {{ $assessment->max_marks }}<br>
                                            <strong>Weightage:</strong> {{ $assessment->weightage }}%
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                @if($assessment->instructions)
                                    <div class="card bg-info">
                                        <div class="card-body">
                                            <h6 class="card-title text-white">Instructions</h6>
                                            <p class="card-text text-white">
                                                {{ Str::limit($assessment->instructions, 150) }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <!-- Student Selection -->
                                <div class="form-group">
                                    <label for="student_id">Student <span class="text-danger">*</span></label>
                                    <select class="form-control @error('student_id') is-invalid @enderror" 
                                            id="student_id" name="student_id" required>
                                        <option value="">Select Student</option>
                                        @foreach($students as $student)
                                            <option value="{{ $student->id }}" 
                                                    {{ old('student_id', request('student_id')) == $student->id ? 'selected' : '' }}>
                                                {{ $student->name }} ({{ $student->admission_number }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('student_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Marks Input -->
                                <div class="form-group">
                                    <label for="marks">Marks <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" class="form-control @error('marks') is-invalid @enderror" 
                                               id="marks" name="marks" value="{{ old('marks') }}" 
                                               min="0" max="{{ $assessment->max_marks }}" step="0.5" required>
                                        <div class="input-group-append">
                                            <span class="input-group-text">/ {{ $assessment->max_marks }}</span>
                                        </div>
                                    </div>
                                    @error('marks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Enter marks between 0 and {{ $assessment->max_marks }}</small>
                                </div>

                                <!-- Auto-calculated fields display -->
                                <div class="form-group">
                                    <label>Percentage</label>
                                    <div class="form-control-plaintext" id="percentage-display">
                                        <span class="text-muted">Enter marks to see percentage</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Letter Grade</label>
                                    <div class="form-control-plaintext" id="letter-grade-display">
                                        <span class="text-muted">Enter marks to see letter grade</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <!-- Remarks -->
                                <div class="form-group">
                                    <label for="remarks">Remarks</label>
                                    <textarea class="form-control @error('remarks') is-invalid @enderror" 
                                              id="remarks" name="remarks" rows="4" 
                                              placeholder="Optional remarks about the student's performance">{{ old('remarks') }}</textarea>
                                    @error('remarks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control @error('status') is-invalid @enderror" 
                                            id="status" name="status">
                                        <option value="graded" {{ old('status', 'graded') == 'graded' ? 'selected' : '' }}>Graded</option>
                                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending Review</option>
                                        <option value="absent" {{ old('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                                        <option value="excused" {{ old('status') == 'excused' ? 'selected' : '' }}>Excused</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Grade Preview Card -->
                                <div class="card bg-light" id="grade-preview" style="display: none;">
                                    <div class="card-header">
                                        <h6 class="mb-0">Grade Preview</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6">
                                                <strong>Marks:</strong> <span id="preview-marks">-</span><br>
                                                <strong>Percentage:</strong> <span id="preview-percentage">-</span>
                                            </div>
                                            <div class="col-6">
                                                <strong>Letter Grade:</strong> <span id="preview-letter">-</span><br>
                                                <strong>Grade Points:</strong> <span id="preview-points">-</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Grade
                                </button>
                                <button type="submit" name="action" value="save_and_next" class="btn btn-success">
                                    <i class="fas fa-arrow-right"></i> Save & Next Student
                                </button>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="{{ route('gradebook.grades.index', $assessment->id) }}" class="btn btn-light">
                                    <i class="fas fa-times"></i> Cancel
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    var maxMarks = {{ $assessment->max_marks }};
    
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
        
        if (marks > 0) {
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
            
            $('#grade-preview').show();
            
            // Visual feedback on input
            if (grade.percentage >= 80) {
                $(this).removeClass('is-invalid is-warning').addClass('is-valid');
            } else if (grade.percentage >= 50) {
                $(this).removeClass('is-invalid is-valid').addClass('is-warning');
            } else {
                $(this).removeClass('is-valid is-warning').addClass('is-invalid');
            }
        } else {
            $('#percentage-display').html('<span class="text-muted">Enter marks to see percentage</span>');
            $('#letter-grade-display').html('<span class="text-muted">Enter marks to see letter grade</span>');
            $('#grade-preview').hide();
            $(this).removeClass('is-valid is-warning is-invalid');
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
    $('form').on('submit', function(e) {
        var studentId = $('#student_id').val();
        var marks = $('#marks').val();
        
        if (!studentId) {
            e.preventDefault();
            alert('Please select a student');
            $('#student_id').focus();
            return false;
        }
        
        if (!marks || marks < 0 || marks > maxMarks) {
            e.preventDefault();
            alert('Please enter valid marks between 0 and ' + maxMarks);
            $('#marks').focus();
            return false;
        }
    });
    
    // Auto-focus on marks if student is pre-selected
    if ($('#student_id').val()) {
        $('#marks').focus();
    }
});
</script>
@endpush
@endsection
