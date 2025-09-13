<!-- resources/views/fees/payments/reports.blade.php -->
@extends('layouts.app')

@section('title', 'Payment Reports')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Payment Reports</h3>
                    <div class="card-tools">
                        <a href="{{ route('payments.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Payments
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form action="{{ route('payments.reports') }}" method="GET" class="mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">Start Date</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">End Date</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $endDate }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary d-block w-100">
                                        <i class="fas fa-search"></i> Generate Report
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4>${{ number_format($totalCollected, 2) }}</h4>
                                            <p class="mb-0">Total Collected</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-dollar-sign fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4>{{ $paymentsByMethod->sum('total') > 0 ? $paymentsByMethod->count() : 0 }}</h4>
                                            <p class="mb-0">Payment Methods Used</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-credit-card fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4>{{ $dailyTotals->count() }}</h4>
                                            <p class="mb-0">Active Days</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-calendar fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4>${{ $dailyTotals->count() > 0 ? number_format($totalCollected / $dailyTotals->count(), 2) : '0.00' }}</h4>
                                            <p class="mb-0">Daily Average</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-chart-line fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Row -->
                    <div class="row">
                        <!-- Payment Methods Chart -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Payments by Method</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="paymentMethodChart" width="400" height="300"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Daily Collections Chart -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Daily Collections</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="dailyCollectionChart" width="400" height="300"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Methods Breakdown -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Payment Methods Breakdown</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Payment Method</th>
                                                    <th class="text-end">Total Amount</th>
                                                    <th class="text-end">Percentage</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($paymentsByMethod as $method)
                                                    <tr>
                                                        <td>
                                                            @switch($method->payment_method)
                                                                @case('cash')
                                                                    <span class="badge bg-success">Cash</span>
                                                                    @break
                                                                @case('check')
                                                                    <span class="badge bg-warning">Check</span>
                                                                    @break
                                                                @case('bank_transfer')
                                                                    <span class="badge bg-primary">Bank Transfer</span>
                                                                    @break
                                                                @case('online')
                                                                    <span class="badge bg-info">Online</span>
                                                                    @break
                                                                @default
                                                                    <span class="badge bg-secondary">{{ ucfirst($method->payment_method) }}</span>
                                                            @endswitch
                                                        </td>
                                                        <td class="text-end">${{ number_format($method->total, 2) }}</td>
                                                        <td class="text-end">
                                                            {{ $totalCollected > 0 ? number_format(($method->total / $totalCollected) * 100, 1) : 0 }}%
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="3" class="text-center">No payment data found for the selected period.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Export Options -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title">Export Options</h5>
                                </div>
                                <div class="card-body">
                                    <div class="btn-group">
                                        <a href="{{ route('payments.reports.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-success">
                                            <i class="fas fa-file-excel"></i> Export to Excel
                                        </a>
                                        <a href="{{ route('payments.reports.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-danger">
                                            <i class="fas fa-file-pdf"></i> Export to PDF
                                        </a>
                                        <a href="{{ route('payments.reports.print', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-info" target="_blank">
                                            <i class="fas fa-print"></i> Print Report
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Payment Methods Pie Chart
const paymentMethodCtx = document.getElementById('paymentMethodChart').getContext('2d');
const paymentMethodData = {
    labels: [
        @foreach($paymentsByMethod as $method)
            '{{ ucfirst(str_replace("_", " ", $method->payment_method)) }}',
        @endforeach
    ],
    datasets: [{
        data: [
            @foreach($paymentsByMethod as $method)
                {{ $method->total }},
            @endforeach
        ],
        backgroundColor: [
            '#28a745', // Cash - Green
            '#ffc107', // Check - Yellow
            '#007bff', // Bank Transfer - Blue
            '#17a2b8', // Online - Teal
            '#6c757d'  // Other - Gray
        ]
    }]
};

new Chart(paymentMethodCtx, {
    type: 'pie',
    data: paymentMethodData,
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.label + ': $' + context.parsed.toLocaleString();
                    }
                }
            }
        }
    }
});

// Daily Collections Line Chart
const dailyCollectionCtx = document.getElementById('dailyCollectionChart').getContext('2d');
const dailyCollectionData = {
    labels: [
        @foreach($dailyTotals as $daily)
            '{{ \Carbon\Carbon::parse($daily->date)->format("M d") }}',
        @endforeach
    ],
    datasets: [{
        label: 'Daily Collections',
        data: [
            @foreach($dailyTotals as $daily)
                {{ $daily->total }},
            @endforeach
        ],
        borderColor: '#007bff',
        backgroundColor: 'rgba(0, 123, 255, 0.1)',
        tension: 0.4,
        fill: true
    }]
};

new Chart(dailyCollectionCtx, {
    type: 'line',
    data: dailyCollectionData,
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return 'Amount: $' + context.parsed.y.toLocaleString();
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '$' + value.toLocaleString();
                    }
                }
            }
        }
    }
});
</script>
@endpush
@endsection