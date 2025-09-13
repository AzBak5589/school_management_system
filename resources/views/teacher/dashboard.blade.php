@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Teacher Dashboard</h1>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Welcome</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $teacher->full_name }}</div>
                            <div class="text-muted">{{ $teacher->employee_id }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- More cards will be added here as functionality is expanded -->
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Teacher Information</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <tr>
                                <th width="200">Name</th>
                                <td>{{ $teacher->full_name }}</td>
                            </tr>
                            <tr>
                                <th>Employee ID</th>
                                <td>{{ $teacher->employee_id }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ auth()->user()->email }}</td>
                            </tr>
                            <tr>
                                <th>Qualification</th>
                                <td>{{ $teacher->qualification ?: 'Not specified' }}</td>
                            </tr>
                            <tr>
                                <th>Join Date</th>
                                <td>{{ $teacher->join_date->format('F d, Y') }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $teacher->phone ?: 'Not specified' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7 connectedSortable">
            <!-- Custom tabs (Charts with tabs)-->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Sales
                    </h3>
                    <div class="card-tools">
                        <ul class="nav nav-pills ml-auto">
                            <li class="nav-item">
                                <a class="nav-link active" href="#revenue-chart" data-toggle="tab">Area</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#sales-chart" data-toggle="tab">Donut</a>
                            </li>
                        </ul>
                    </div>
                </div><!-- /.card-header -->
                <div class="card-body">
                    <div class="tab-content p-0">
                        <!-- Morris chart - Sales -->
                        <div class="chart tab-pane active" id="revenue-chart"
                             style="position: relative; height: 300px;">
                            <canvas id="revenue-chart-canvas" height="300" style="height: 300px;"></canvas>
                        </div>
                        <div class="chart tab-pane" id="sales-chart" style="position: relative; height: 300px;">
                            <canvas id="sales-chart-canvas" height="300" style="height: 300px;"></canvas>
                        </div>
                    </div>
                </div><!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
        <!-- /.Left col -->

        <!-- right col (We are only adding the ID to make the widgets sortable)-->
        <section class="col-lg-5 connectedSortable">
            <!-- Gradebook Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-list mr-1"></i>
                        Gradebook
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <a href="{{ route('gradebook.assessments.index') }}" class="btn btn-primary btn-block mb-2">
                                <i class="fas fa-list"></i> View All Assessments
                            </a>
                            <a href="{{ route('gradebook.assessments.create') }}" class="btn btn-success btn-block mb-2">
                                <i class="fas fa-plus"></i> Create New Assessment
                            </a>
                        </div>
                    </div>

                    <!-- Recent Assessments -->
                    <h6 class="mt-3 mb-2">Recent Assessments</h6>
                    <div class="list-group list-group-flush">
                        <!-- This would be populated with actual data from controller -->
                        <div class="list-group-item d-flex justify-content-between align-items-center p-2">
                            <div>
                                <strong>Math Quiz 1</strong><br>
                                <small class="text-muted">Grade 1A - Published</small>
                            </div>
                            <span class="badge badge-success">12/15 Graded</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center p-2">
                            <div>
                                <strong>Science Test</strong><br>
                                <small class="text-muted">Grade 1B - Draft</small>
                            </div>
                            <span class="badge badge-secondary">Draft</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center p-2">
                            <div>
                                <strong>English Assignment</strong><br>
                                <small class="text-muted">Grade 2A - Completed</small>
                            </div>
                            <span class="badge badge-primary">Completed</span>
                        </div>
                    </div>

                    <div class="text-center mt-3">
                        <a href="{{ route('gradebook.assessments.index') }}" class="btn btn-sm btn-outline-primary">
                            View All Assessments <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- /.card -->

            <!-- Calendar -->
            <div class="card bg-gradient-success">
                <div class="card-header border-0">
                    <h3 class="card-title">
                        <i class="far fa-calendar-alt"></i>
                        Calendar
                    </h3>
                    <!-- tools card -->
                    <div class="card-tools">
                        <!-- button with a dropdown -->
                        <div class="btn-group">
                            <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-toggle="dropdown" data-offset="-52">
                                <i class="fas fa-bars"></i>
                            </button>
                            <div class="dropdown-menu" role="menu">
                                <a href="#" class="dropdown-item">Add new event</a>
                                <a href="#" class="dropdown-item">Clear events</a>
                                <div class="dropdown-divider"></div>
                                <a href="#" class="dropdown-item">View calendar</a>
                            </div>
                        </div>
                        <button type="button" class="btn btn-success btn-sm" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                        <button type="button" class="btn btn-success btn-sm" data-card-widget="remove">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <!-- /. tools -->
                </div>
                <!-- /.card-header -->
                <div class="card-body pt-0">
                    <!--The calendar -->
                    <div id="calendar" style="width: 100%"></div>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </section>
        <!-- right col -->
    </div>
    <!-- /.row (main row) -->
</div><!-- /.container-fluid -->
@endsection