@extends('layouts.app')

@section('title', 'Payment History - ' . $student->full_name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Payment History - {{ $student->full_name }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('fees.students.show', $student->student_id) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-eye"></i> View Fee Details
                        </a>
                        <a href="{{ route('fees.students.index') }}" class="btn btn-default btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Students
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <!-- Student Information -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-user"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Student Information</span>
                                    <span class="info-box-number">{{ $student->full_name }}</span>
                                    <div class="progress">
                                        <div class="progress-bar" style="width: 100%"></div>
                                    </div>
                                    <span class="progress-description">
                                        ID: {{ $student->student_id }} | 
                                        Class: {{ $student->currentClass->class_name }} - {{ $student->currentClass->section }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment History Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Receipt No.</th>
                                    <th>Payment Date</th>
                                    <th>Fee Type</th>
                                    <th>Amount Paid</th>
                                    <th>Payment Method</th>
                                    <th>Transaction ID</th>
                                    <th>Received By</th>
                                    <th>Remarks</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payments as $payment)
                                    <tr>
                                        <td>
                                            <strong>{{ $payment->receipt_number }}</strong>
                                        </td>
                                        <td>{{ $payment->payment_date->format('M d, Y') }}</td>
                                        <td>
                                            <span class="badge badge-info">
                                                {{ $payment->studentFee->feeStructure->feeType->name }}
                                            </span>
                                        </td>
                                        <td class="text-success">
                                            <strong>${{ number_format($payment->amount_paid, 2) }}</strong>
                                        </td>
                                        <td>
                                            @switch($payment->payment_method)
                                                @case('cash')
                                                    <span class="badge badge-success">Cash</span>
                                                    @break
                                                @case('check')
                                                    <span class="badge badge-warning">Check</span>
                                                    @break
                                                @case('bank_transfer')
                                                    <span class="badge badge-primary">Bank Transfer</span>
                                                    @break
                                                @case('online')
                                                    <span class="badge badge-info">Online</span>
                                                    @break
                                                @default
                                                    <span class="badge badge-secondary">{{ ucfirst($payment->payment_method) }}</span>
                                            @endswitch
                                        </td>
                                        <td>
                                            {{ $payment->transaction_id ?: '-' }}
                                        </td>
                                        <td>
                                            {{ $payment->receiver->name ?? 'N/A' }}
                                        </td>
                                        <td>
                                            {{ $payment->remarks ?: '-' }}
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('payments.receipt', $payment->payment_id) }}" class="btn btn-sm btn-info" target="_blank">
                                                    <i class="fas fa-receipt"></i> Receipt
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            <div class="alert alert-info mb-0">
                                                <i class="fas fa-info-circle"></i>
                                                No payments have been recorded for this student yet.
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($payments->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $payments->links() }}
                        </div>
                    @endif

                    <!-- Summary Statistics -->
                    @if($payments->count() > 0)
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="info-box">
                                    <span class="info-box-icon bg-success"><i class="fas fa-dollar-sign"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Total Payments</span>
                                        <span class="info-box-number">${{ number_format($payments->sum('amount_paid'), 2) }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-box">
                                    <span class="info-box-icon bg-info"><i class="fas fa-list"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Number of Payments</span>
                                        <span class="info-box-number">{{ $payments->total() }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-box">
                                    <span class="info-box-icon bg-warning"><i class="fas fa-calendar"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Last Payment</span>
                                        <span class="info-box-number">
                                            {{ $payments->first() ? $payments->first()->payment_date->format('M d, Y') : 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
