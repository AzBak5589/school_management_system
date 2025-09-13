<!-- resources/views/fees/payments/receipt.blade.php -->
@extends('layouts.app')

@section('title', 'Payment Receipt')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Payment Receipt</h3>
                    <div class="card-tools">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <button onclick="window.print()" class="btn btn-primary btn-sm">
                            <i class="fas fa-print"></i> Print
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="receipt-content">
                        <!-- Header -->
                        <div class="row">
                            <div class="col-md-12 text-center mb-4">
                                <h2>{{ config('app.name', 'School Management System') }}</h2>
                                <p>School Address, City, State, ZIP</p>
                                <h4 class="mt-3 text-primary">OFFICIAL RECEIPT</h4>
                            </div>
                        </div>
                        
                        <!-- Receipt Details -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h5>Receipt Information</h5>
                                <p><strong>Receipt No:</strong> {{ $payment->receipt_number }}</p>
                                <p><strong>Date:</strong> {{ $payment->payment_date->format('F d, Y') }}</p>
                                <p><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</p>
                                @if($payment->transaction_id)
                                    <p><strong>Transaction ID:</strong> {{ $payment->transaction_id }}</p>
                                @endif
                                <p><strong>Received By:</strong> {{ $payment->receiver->name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-6">
                                <h5>Student Information</h5>
                                <p><strong>Student ID:</strong> {{ $payment->studentFee->student->student_id }}</p>
                                <p><strong>Student Name:</strong> {{ $payment->studentFee->student->full_name }}</p>
                                <p><strong>Class:</strong> {{ $payment->studentFee->student->currentClass->class_name }} - {{ $payment->studentFee->student->currentClass->section }}</p>
                            </div>
                        </div>
                        
                        <!-- Payment Details -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5>Payment Details</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Fee Type</th>
                                                <th>Description</th>
                                                <th class="text-end">Amount Paid</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>{{ $payment->studentFee->feeStructure->feeType->name }}</td>
                                                <td>Payment for {{ $payment->studentFee->feeStructure->feeType->name }}</td>
                                                <td class="text-end">${{ number_format($payment->amount_paid, 2) }}</td>
                                            </tr>
                                        </tbody>
                                        <tfoot class="table-light">
                                            <tr>
                                                <th colspan="2" class="text-end">Total Amount Paid:</th>
                                                <th class="text-end">${{ number_format($payment->amount_paid, 2) }}</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Remarks -->
                        @if($payment->remarks)
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <h5>Remarks</h5>
                                    <p>{{ $payment->remarks }}</p>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Footer -->
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <hr>
                                <p class="text-muted">
                                    <small>
                                        This is an official receipt generated on {{ now()->format('F d, Y \a\t g:i A') }}<br>
                                        Thank you for your payment.
                                    </small>
                                </p>
                            </div>
                        </div>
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
    
    .receipt-content {
        font-size: 14px;
    }
}
</style>
@endsection