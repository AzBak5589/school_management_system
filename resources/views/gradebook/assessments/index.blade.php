@extends('layouts.app')

@section('title', 'Assessments')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Assessments</h3>
                    @if(auth()->user()->role === 'teacher')
                        <a href="{{ route('gradebook.assessments.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Create Assessment
                        </a>
                    @endif
                </div>
                
                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <select class="form-control" id="statusFilter">
                                <option value="">All Status</option>
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control" id="typeFilter">
                                <option value="">All Types</option>
                                <option value="quiz">Quiz</option>
                                <option value="test">Test</option>
                                <option value="assignment">Assignment</option>
                                <option value="project">Project</option>
                                <option value="presentation">Presentation</option>
                                <option value="practical">Practical</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-control" id="classFilter">
                                <option value="">All Classes</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->class_id }}">{{ $class->full_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="text" class="form-control" id="searchInput" placeholder="Search assessments...">
                        </div>
                    </div>

                    <!-- Assessments Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Subject</th>
                                    <th>Class</th>
                                    <th>Type</th>
                                    <th>Max Marks</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($assessments as $assessment)
                                    <tr>
                                        <td>
                                            <strong>{{ $assessment->title }}</strong>
                                            @if($assessment->description)
                                                <br><small class="text-muted">{{ Str::limit($assessment->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $assessment->subject->subject_name }}</td>
                                        <td>{{ $assessment->class->full_name }}</td>
                                        <td>
                                            <span class="badge badge-info">{{ ucfirst($assessment->type) }}</span>
                                        </td>
                                        <td>{{ $assessment->max_marks }}</td>
                                        <td>
                                            @if($assessment->due_date)
                                                {{ $assessment->due_date->format('M d, Y') }}
                                                @if($assessment->due_date->isPast() && $assessment->status !== 'completed')
                                                    <br><small class="text-danger">Overdue</small>
                                                @endif
                                            @else
                                                <span class="text-muted">Not set</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($assessment->status === 'draft')
                                                <span class="badge badge-secondary">Draft</span>
                                            @elseif($assessment->status === 'published')
                                                <span class="badge badge-success">Published</span>
                                            @elseif($assessment->status === 'completed')
                                                <span class="badge badge-primary">Completed</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('gradebook.assessments.show', $assessment->assessment_id) }}" 
                                                   class="btn btn-sm btn-info" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                @if(auth()->user()->role === 'teacher' && ($assessment->teacher_id === auth()->user()->teacher->teacher_id || auth()->user()->role === 'admin'))
                                                    @if($assessment->status === 'draft')
                                                        <a href="{{ route('gradebook.assessments.edit', $assessment->assessment_id) }}" 
                                                           class="btn btn-sm btn-warning" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form action="{{ route('gradebook.assessments.publish', $assessment->assessment_id) }}" 
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-success" 
                                                                    title="Publish" onclick="return confirm('Are you sure you want to publish this assessment?')">
                                                                <i class="fas fa-paper-plane"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    
                                                    @if($assessment->status === 'published')
                                                        <a href="{{ route('gradebook.grades.index', $assessment->assessment_id) }}" 
                                                           class="btn btn-sm btn-primary" title="Manage Grades">
                                                            <i class="fas fa-clipboard-list"></i>
                                                        </a>
                                                        <form action="{{ route('gradebook.assessments.complete', $assessment->assessment_id) }}" 
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-info" 
                                                                    title="Mark Complete" onclick="return confirm('Are you sure you want to mark this assessment as complete?')">
                                                                <i class="fas fa-check"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                    
                                                    @if($assessment->status === 'completed')
                                                        <a href="{{ route('gradebook.grades.index', $assessment->assessment_id) }}" 
                                                           class="btn btn-sm btn-primary" title="View Grades">
                                                            <i class="fas fa-chart-bar"></i>
                                                        </a>
                                                        <a href="{{ route('gradebook.grades.statistics', $assessment->assessment_id) }}" 
                                                           class="btn btn-sm btn-secondary" title="Statistics">
                                                            <i class="fas fa-chart-line"></i>
                                                        </a>
                                                    @endif
                                                    
                                                    @if($assessment->status === 'draft')
                                                        <form action="{{ route('gradebook.assessments.destroy', $assessment->assessment_id) }}" 
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger" 
                                                                    title="Delete" onclick="return confirm('Are you sure you want to delete this assessment?')">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            <div class="py-4">
                                                <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                                                <h5 class="text-muted">No assessments found</h5>
                                                @if(auth()->user()->role === 'teacher')
                                                    <a href="{{ route('gradebook.assessments.create') }}" class="btn btn-primary mt-2">
                                                        Create Your First Assessment
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($assessments->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $assessments->links() }}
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
    // Filter functionality
    $('#statusFilter, #typeFilter, #classFilter').on('change', function() {
        filterAssessments();
    });
    
    $('#searchInput').on('keyup', function() {
        filterAssessments();
    });
    
    function filterAssessments() {
        var status = $('#statusFilter').val().toLowerCase();
        var type = $('#typeFilter').val().toLowerCase();
        var classId = $('#classFilter').val();
        var search = $('#searchInput').val().toLowerCase();
        
        $('tbody tr').each(function() {
            var row = $(this);
            var rowStatus = row.find('.badge').text().toLowerCase();
            var rowType = row.find('td:nth-child(4) .badge').text().toLowerCase();
            var rowText = row.text().toLowerCase();
            
            var statusMatch = !status || rowStatus.includes(status);
            var typeMatch = !type || rowType.includes(type);
            var searchMatch = !search || rowText.includes(search);
            
            if (statusMatch && typeMatch && searchMatch) {
                row.show();
            } else {
                row.hide();
            }
        });
    }
});
</script>
@endpush
@endsection
