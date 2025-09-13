@extends('layouts.app')

@section('title', 'Create Assessment')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Create New Assessment</h3>
                    <div class="card-tools">
                        <a href="{{ route('gradebook.assessments.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Assessments
                        </a>
                    </div>
                </div>
                
                <form action="{{ route('gradebook.assessments.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <!-- Basic Information -->
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="title">Assessment Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title') }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="instructions">Instructions for Students</label>
                                    <textarea class="form-control @error('instructions') is-invalid @enderror" 
                                              id="instructions" name="instructions" rows="4">{{ old('instructions') }}</textarea>
                                    @error('instructions')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Assessment Details -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="subject_id">Subject <span class="text-danger">*</span></label>
                                    <select class="form-control @error('subject_id') is-invalid @enderror" 
                                            id="subject_id" name="subject_id" required>
                                        <option value="">Select Subject</option>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->subject_id }}" {{ old('subject_id') == $subject->subject_id ? 'selected' : '' }}>
                                                {{ $subject->subject_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('subject_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="class_id">Class <span class="text-danger">*</span></label>
                                    <select class="form-control @error('class_id') is-invalid @enderror" 
                                            id="class_id" name="class_id" required>
                                        <option value="">Select Class</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->class_id }}" {{ old('class_id') == $class->class_id ? 'selected' : '' }}>
                                                {{ $class->full_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('class_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="academic_year_id">Academic Year <span class="text-danger">*</span></label>
                                    <select class="form-control @error('academic_year_id') is-invalid @enderror" 
                                            id="academic_year_id" name="academic_year_id" required>
                                        <option value="">Select Academic Year</option>
                                        @foreach($academicYears as $year)
                                            <option value="{{ $year->academic_year_id }}" {{ old('academic_year_id') == $year->academic_year_id ? 'selected' : '' }}>
                                                {{ $year->year_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('academic_year_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="type">Assessment Type <span class="text-danger">*</span></label>
                                    <select class="form-control @error('type') is-invalid @enderror" 
                                            id="type" name="type" required>
                                        <option value="">Select Type</option>
                                        <option value="quiz" {{ old('type') == 'quiz' ? 'selected' : '' }}>Quiz</option>
                                        <option value="test" {{ old('type') == 'test' ? 'selected' : '' }}>Test</option>
                                        <option value="assignment" {{ old('type') == 'assignment' ? 'selected' : '' }}>Assignment</option>
                                        <option value="project" {{ old('type') == 'project' ? 'selected' : '' }}>Project</option>
                                        <option value="presentation" {{ old('type') == 'presentation' ? 'selected' : '' }}>Presentation</option>
                                        <option value="practical" {{ old('type') == 'practical' ? 'selected' : '' }}>Practical</option>
                                        <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <!-- Scoring & Dates -->
                            <div class="col-md-6">
                                <h5>Scoring Information</h5>
                                
                                <div class="form-group">
                                    <label for="max_marks">Maximum Marks <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('max_marks') is-invalid @enderror" 
                                           id="max_marks" name="max_marks" value="{{ old('max_marks') }}" 
                                           min="1" max="1000" required>
                                    @error('max_marks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="weightage">Weightage (%) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('weightage') is-invalid @enderror" 
                                           id="weightage" name="weightage" value="{{ old('weightage') }}" 
                                           min="1" max="100" step="0.1" required>
                                    @error('weightage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Weight of this assessment in overall grade calculation</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h5>Important Dates</h5>
                                
                                <div class="form-group">
                                    <label for="assigned_date">Assigned Date</label>
                                    <input type="datetime-local" class="form-control @error('assigned_date') is-invalid @enderror" 
                                           id="assigned_date" name="assigned_date" value="{{ old('assigned_date') }}">
                                    @error('assigned_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="assessment_date">Assessment Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('assessment_date') is-invalid @enderror" 
                                           id="assessment_date" name="assessment_date" value="{{ old('assessment_date') }}" required>
                                    @error('assessment_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="due_date">Due Date</label>
                                    <input type="datetime-local" class="form-control @error('due_date') is-invalid @enderror" 
                                           id="due_date" name="due_date" value="{{ old('due_date') }}">
                                    @error('due_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" 
                                               {{ old('is_active', true) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_active">
                                            Active Assessment
                                        </label>
                                        <small class="form-text text-muted">Inactive assessments won't be visible to students</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" name="action" value="save_draft" class="btn btn-secondary">
                                    <i class="fas fa-save"></i> Save as Draft
                                </button>
                                <button type="submit" name="action" value="save_and_publish" class="btn btn-success">
                                    <i class="fas fa-paper-plane"></i> Save & Publish
                                </button>
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="{{ route('gradebook.assessments.index') }}" class="btn btn-light">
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
    // Set default assigned date to now
    if (!$('#assigned_date').val()) {
        var now = new Date();
        now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
        $('#assigned_date').val(now.toISOString().slice(0, 16));
    }
    
    // Validate due date is after assigned date
    $('#due_date, #assigned_date').on('change', function() {
        var assignedDate = new Date($('#assigned_date').val());
        var dueDate = new Date($('#due_date').val());
        
        if (assignedDate && dueDate && dueDate <= assignedDate) {
            alert('Due date must be after assigned date');
            $('#due_date').val('');
        }
    });
    
    // Form validation
    $('form').on('submit', function(e) {
        var title = $('#title').val().trim();
        var subjectId = $('#subject_id').val();
        var classId = $('#class_id').val();
        var maxMarks = $('#max_marks').val();
        var weightage = $('#weightage').val();
        
        if (!title || !subjectId || !classId || !maxMarks || !weightage) {
            e.preventDefault();
            alert('Please fill in all required fields');
            return false;
        }
        
        if (maxMarks < 1 || maxMarks > 1000) {
            e.preventDefault();
            alert('Maximum marks must be between 1 and 1000');
            return false;
        }
        
        if (weightage < 1 || weightage > 100) {
            e.preventDefault();
            alert('Weightage must be between 1 and 100');
            return false;
        }
    });
});
</script>
@endpush
@endsection
