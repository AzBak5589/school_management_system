@extends('layouts.app')

@section('title', 'Enroll Student')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Enroll Student</h1>
        <a href="{{ route('admin.enrollments.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Enrollments
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Individual Enrollment</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.enrollments.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="student_id">Student <span class="text-danger">*</span></label>
                            <select name="student_id" id="student_id" class="form-control" required>
                                <option value="">Select Student</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->student_id }}" {{ old('student_id') == $student->student_id ? 'selected' : '' }}>
                                        {{ $student->user->username }} ({{ $student->user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="class_id">Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="class_id" class="form-control" required>
                                <option value="">Select Class</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->class_id }}" {{ old('class_id') == $class->class_id ? 'selected' : '' }}>
                                        {{ $class->class_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="enrollment_date">Enrollment Date <span class="text-danger">*</span></label>
                            <input type="date" name="enrollment_date" id="enrollment_date" class="form-control" 
                                   value="{{ old('enrollment_date', date('Y-m-d')) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="status">Status <span class="text-danger">*</span></label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="remarks">Remarks</label>
                            <textarea name="remarks" id="remarks" class="form-control" rows="3" 
                                      placeholder="Optional remarks about this enrollment">{{ old('remarks') }}</textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Enroll Student
                            </button>
                            <a href="{{ route('admin.enrollments.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Bulk Enrollment</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.enrollments.bulk') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="bulk_class_id">Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="bulk_class_id" class="form-control" required>
                                <option value="">Select Class</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->class_id }}">{{ $class->class_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="bulk_enrollment_date">Enrollment Date <span class="text-danger">*</span></label>
                            <input type="date" name="enrollment_date" id="bulk_enrollment_date" 
                                   class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="form-group">
                            <label>Students <span class="text-danger">*</span></label>
                            <div style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px;">
                                @foreach($students as $student)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="student_ids[]" 
                                               value="{{ $student->student_id }}" id="bulk_student_{{ $student->student_id }}">
                                        <label class="form-check-label" for="bulk_student_{{ $student->student_id }}">
                                            {{ $student->user->username }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-success btn-block">
                                <i class="fas fa-users"></i> Bulk Enroll Selected Students
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
