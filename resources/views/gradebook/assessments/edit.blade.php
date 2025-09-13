@extends('layouts.app')

@section('title', 'Edit Assessment')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Assessment: {{ $assessment->title }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('gradebook.assessments.show', $assessment->id) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Assessment
                        </a>
                    </div>
                </div>
                
                <form action="{{ route('gradebook.assessments.update', $assessment->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <!-- Basic Information -->
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="title">Assessment Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                           id="title" name="title" value="{{ old('title', $assessment->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="description">Description</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="3">{{ old('description', $assessment->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="instructions">Instructions for Students</label>
                                    <textarea class="form-control @error('instructions') is-invalid @enderror" 
                                              id="instructions" name="instructions" rows="4">{{ old('instructions', $assessment->instructions) }}</textarea>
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
                                            <option value="{{ $subject->id }}" {{ old('subject_id', $assessment->subject_id) == $subject->id ? 'selected' : '' }}>
                                                {{ $subject->name }}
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
                                            <option value="{{ $class->id }}" {{ old('class_id', $assessment->class_id) == $class->id ? 'selected' : '' }}>
                                                {{ $class->name }}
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
                                            <option value="{{ $year->id }}" {{ old('academic_year_id', $assessment->academic_year_id) == $year->id ? 'selected' : '' }}>
                                                {{ $year->year }}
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
                                        <option value="quiz" {{ old('type', $assessment->type) == 'quiz' ? 'selected' : '' }}>Quiz</option>
                                        <option value="test" {{ old('type', $assessment->type) == 'test' ? 'selected' : '' }}>Test</option>
                                        <option value="assignment" {{ old('type', $assessment->type) == 'assignment' ? 'selected' : '' }}>Assignment</option>
                                        <option value="project" {{ old('type', $assessment->type) == 'project' ? 'selected' : '' }}>Project</option>
                                        <option value="presentation" {{ old('type', $assessment->type) == 'presentation' ? 'selected' : '' }}>Presentation</option>
                                        <option value="practical" {{ old('type', $assessment->type) == 'practical' ? 'selected' : '' }}>Practical</option>
                                        <option value="other" {{ old('type', $assessment->type) == 'other' ? 'selected' : '' }}>Other</option>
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
                                           id="max_marks" name="max_marks" value="{{ old('max_marks', $assessment->max_marks) }}" 
                                           min="1" max="1000" required>
                                    @error('max_marks')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="weightage">Weightage (%) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('weightage') is-invalid @enderror" 
                                           id="weightage" name="weightage" value="{{ old('weightage', $assessment->weightage) }}" 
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
                                           id="assigned_date" name="assigned_date" 
                                           value="{{ old('assigned_date', $assessment->assigned_date ? $assessment->assigned_date->format('Y-m-d\TH:i') : '') }}">
                                    @error('assigned_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="due_date">Due Date</label>
                                    <input type="datetime-local" class="form-control @error('due_date') is-invalid @enderror" 
                                           id="due_date" name="due_date" 
                                           value="{{ old('due_date', $assessment->due_date ? $assessment->due_date->format('Y-m-d\TH:i') : '') }}">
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
                                               {{ old('is_active', $assessment->is_active) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_active">
                                            Active Assessment
                                        </label>
                                        <small class="form-text text-muted">Inactive assessments won't be visible to students</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($assessment->status !== 'draft')
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Note:</strong> This assessment has been published. Some changes may affect existing grades.
                            </div>
                        @endif
                    </div>

                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Assessment
                                </button>
                                @if($assessment->status === 'draft')
                                    <button type="submit" name="action" value="save_and_publish" class="btn btn-success">
                                        <i class="fas fa-paper-plane"></i> Update & Publish
                                    </button>
                                @endif
                            </div>
                            <div class="col-md-6 text-right">
                                <a href="{{ route('gradebook.assessments.show', $assessment->id) }}" class="btn btn-light">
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
