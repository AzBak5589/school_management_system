@extends('layouts.app')

@section('title', 'Assessment Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ $assessment->title }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('gradebook.assessments.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Assessments
                        </a>
                        @if(auth()->user()->role === 'teacher' && ($assessment->teacher_id === auth()->id() || auth()->user()->role === 'admin'))
                            @if($assessment->status === 'draft')
                                <a href="{{ route('gradebook.assessments.edit', $assessment->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            @endif
                            @if($assessment->status === 'published' || $assessment->status === 'completed')
                                <a href="{{ route('gradebook.grades.index', $assessment->id) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-clipboard-list"></i> Manage Grades
                                </a>
                            @endif
                        @endif
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <!-- Assessment Information -->
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Subject:</strong> {{ $assessment->subject->name }}<br>
                                    <strong>Class:</strong> {{ $assessment->class->name }}<br>
                                    <strong>Academic Year:</strong> {{ $assessment->academicYear->year }}<br>
                                    <strong>Teacher:</strong> {{ $assessment->teacher->name }}
                                </div>
                                <div class="col-md-6">
                                    <strong>Type:</strong> 
                                    <span class="badge badge-info">{{ ucfirst($assessment->type) }}</span><br>
                                    <strong>Status:</strong> 
                                    @if($assessment->status === 'draft')
                                        <span class="badge badge-secondary">Draft</span>
                                    @elseif($assessment->status === 'published')
                                        <span class="badge badge-success">Published</span>
                                    @elseif($assessment->status === 'completed')
                                        <span class="badge badge-primary">Completed</span>
                                    @endif<br>
                                    <strong>Active:</strong> 
                                    @if($assessment->is_active)
                                        <span class="badge badge-success">Yes</span>
                                    @else
                                        <span class="badge badge-danger">No</span>
                                    @endif
                                </div>
                            </div>

                            @if($assessment->description)
                                <hr>
                                <h5>Description</h5>
                                <p>{{ $assessment->description }}</p>
                            @endif

                            @if($assessment->instructions)
                                <hr>
                                <h5>Instructions for Students</h5>
                                <div class="alert alert-info">
                                    {!! nl2br(e($assessment->instructions)) !!}
                                </div>
                            @endif
                        </div>

                        <!-- Assessment Stats -->
                        <div class="col-md-4">
                            <div class="info-box">
                                <span class="info-box-icon bg-blue">
                                    <i class="fas fa-star"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Maximum Marks</span>
                                    <span class="info-box-number">{{ $assessment->max_marks }}</span>
                                </div>
                            </div>

                            <div class="info-box">
                                <span class="info-box-icon bg-green">
                                    <i class="fas fa-percentage"></i>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Weightage</span>
                                    <span class="info-box-number">{{ $assessment->weightage }}%</span>
                                </div>
                            </div>

                            @if($assessment->status !== 'draft')
                                <div class="info-box">
                                    <span class="info-box-icon bg-yellow">
                                        <i class="fas fa-users"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Students Graded</span>
                                        <span class="info-box-number">{{ $assessment->grades->count() }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <!-- Important Dates -->
                    <div class="row">
                        <div class="col-md-4">
                            <h6><i class="fas fa-calendar-plus text-info"></i> Assigned Date</h6>
                            @if($assessment->assigned_date)
                                <p>{{ $assessment->assigned_date->format('M d, Y g:i A') }}</p>
                            @else
                                <p class="text-muted">Not set</p>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <h6><i class="fas fa-calendar-check text-warning"></i> Due Date</h6>
                            @if($assessment->due_date)
                                <p>
                                    {{ $assessment->due_date->format('M d, Y g:i A') }}
                                    @if($assessment->due_date->isPast() && $assessment->status !== 'completed')
                                        <br><small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Overdue</small>
                                    @endif
                                </p>
                            @else
                                <p class="text-muted">Not set</p>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <h6><i class="fas fa-clock text-success"></i> Created</h6>
                            <p>{{ $assessment->created_at->format('M d, Y g:i A') }}</p>
                        </div>
                    </div>

                    @if($assessment->status !== 'draft' && $assessment->grades->count() > 0)
                        <hr>
                        
                        <!-- Grade Statistics -->
                        <div class="row">
                            <div class="col-12">
                                <h5><i class="fas fa-chart-bar"></i> Grade Statistics</h5>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-3">
                                <div class="small-box bg-info">
                                    <div class="inner">
                                        <h3>{{ number_format($assessment->grades->avg('marks'), 1) }}</h3>
                                        <p>Average Score</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-calculator"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="small-box bg-success">
                                    <div class="inner">
                                        <h3>{{ $assessment->grades->max('marks') ?? 0 }}</h3>
                                        <p>Highest Score</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-trophy"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="small-box bg-warning">
                                    <div class="inner">
                                        <h3>{{ $assessment->grades->min('marks') ?? 0 }}</h3>
                                        <p>Lowest Score</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-arrow-down"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="small-box bg-danger">
                                    <div class="inner">
                                        <h3>{{ $assessment->grades->where('marks', '<', $assessment->max_marks * 0.5)->count() }}</h3>
                                        <p>Below 50%</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <a href="{{ route('gradebook.grades.statistics', $assessment->id) }}" class="btn btn-info">
                                    <i class="fas fa-chart-line"></i> View Detailed Statistics
                                </a>
                                <a href="{{ route('gradebook.grades.export', $assessment->id) }}" class="btn btn-success">
                                    <i class="fas fa-download"></i> Export Grades
                                </a>
                            </div>
                        </div>
                    @endif

                    @if(auth()->user()->role === 'teacher' && ($assessment->teacher_id === auth()->id() || auth()->user()->role === 'admin'))
                        <hr>
                        
                        <!-- Action Buttons -->
                        <div class="row">
                            <div class="col-12">
                                @if($assessment->status === 'draft')
                                    <form action="{{ route('gradebook.assessments.publish', $assessment->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success" onclick="return confirm('Are you sure you want to publish this assessment? Students will be able to see it.')">
                                            <i class="fas fa-paper-plane"></i> Publish Assessment
                                        </button>
                                    </form>
                                    <form action="{{ route('gradebook.assessments.destroy', $assessment->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this assessment? This action cannot be undone.')">
                                            <i class="fas fa-trash"></i> Delete Assessment
                                        </button>
                                    </form>
                                @elseif($assessment->status === 'published')
                                    <form action="{{ route('gradebook.assessments.complete', $assessment->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-info" onclick="return confirm('Are you sure you want to mark this assessment as complete? No more grades can be entered after this.')">
                                            <i class="fas fa-check"></i> Mark as Complete
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
