@extends('layouts.app')

@section('title', 'Fee Statement - ' . $student->full_name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Fee Statement</h3>
                    <div class="card-tools">
                        <button onclick="window.print()" class="btn btn-primary btn-sm">
                            <i class="fas fa-print"></i> Print Statement
                        </button>
                        <a href="{{ route('fees.students.index') }}" class="btn btn-default btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Students
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Student Information -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h4>Student Information</h4>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Student ID:</strong></td>
                                    <td>{{ $student->student_id }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td>{{ $student->full_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Class:</strong></td>
                                    <td>{{ $student->currentClass->class_name }} - {{ $student->currentClass->section }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Academic Year:</strong></td>
                                    <td>{{ $currentYear->year_name }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h4>Fee Summary</h4>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Total Fees:</strong></td>
                                    <td class="text-right">${{ number_format($totalFees, 2) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Total Paid:</strong></td>
                                    <td class="text-right text-success">${{ number_format($totalPaid, 2) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Outstanding Balance:</strong></td>
                                    <td class="text-right {{ $balance > 0 ? 'text-danger' : 'text-success' }}">
                                        ${{ number_format($balance, 2) }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Fee Details -->
                    <h4>Fee Details</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Fee Type</th>
                                    <th>Amount</th>
                                    <th>Due Date</th>
                                    <th>Paid Amount</th>
                                    <th>Balance</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($fees as $fee)
                                    @php
                                        $paidAmount = $fee->payments->sum('amount_paid');
                                        $feeBalance = $fee->amount - $paidAmount;
                                    @endphp
                                    <tr>
                                        <td>{{ $fee->feeStructure->feeType->name }}</td>
                                        <td>${{ number_format($fee->amount, 2) }}</td>
                                        <td>{{ $fee->due_date->format('M d, Y') }}</td>
                                        <td class="text-success">${{ number_format($paidAmount, 2) }}</td>
                                        <td class="{{ $feeBalance > 0 ? 'text-danger' : 'text-success' }}">
                                            ${{ number_format($feeBalance, 2) }}
                                        </td>
                                        <td>
                                            @if($fee->status === 'paid')
                                                <span class="badge badge-success">Paid</span>
                                            @elseif($fee->status === 'partially_paid')
                                                <span class="badge badge-warning">Partially Paid</span>
                                            @elseif($fee->due_date < now() && $fee->status === 'unpaid')
                                                <span class="badge badge-danger">Overdue</span>
                                            @else
                                                <span class="badge badge-secondary">Unpaid</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No fees found for this academic year.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Payment History -->
                    @if($fees->isNotEmpty())
                        <h4 class="mt-4">Recent Payments</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Fee Type</th>
                                        <th>Amount</th>
                                        <th>Method</th>
                                        <th>Receipt No.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $allPayments = $fees->flatMap(function($fee) {
                                            return $fee->payments->map(function($payment) use ($fee) {
                                                $payment->fee_type = $fee->feeStructure->feeType->name;
                                                return $payment;
                                            });
                                        })->sortByDesc('payment_date')->take(10);
                                    @endphp
                                    @forelse($allPayments as $payment)
                                        <tr>
                                            <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                                            <td>{{ $payment->fee_type }}</td>
                                            <td>${{ number_format($payment->amount_paid, 2) }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
                                            <td>{{ $payment->receipt_number }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">No payments recorded yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <div class="mt-4 text-center">
                        <small class="text-muted">
                            Statement generated on {{ now()->format('F d, Y \a\t g:i A') }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .card-header .card-tools,
    .btn,
    .sidebar,
    .navbar {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    body {
        background: white !important;
    }
}
</style>
@endsection
