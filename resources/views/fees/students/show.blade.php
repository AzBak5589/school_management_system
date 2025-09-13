<!-- resources/views/fees/students/show.blade.php -->
@extends('layouts.app')

@section('title', 'Student Fee Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Student Fee Details - {{ $student->full_name }}</h3>
                    <div class="card-tools">
                        <a href="{{ url()->previous() }}" class="btn btn-default btn-sm">
                            <i class="fas fa-arrow-left"></i> Back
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

                    <div class="row">
                        <div class="col-md-6">
                            <h5>Student Information</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Student ID:</th>
                                    <td>{{ $student->student_id }}</td>
                                </tr>
                                <tr>
                                    <th>Name:</th>
                                    <td>{{ $student->full_name }}</td>
                                </tr>
                                <tr>
                                    <th>Class:</th>
                                    <td>{{ $student->currentClass->class_name ?? 'N/A' }} {{ $student->currentClass->section ?? '' }}</td>
                                </tr>
                                <tr>
                                    <th>Academic Year:</th>
                                    <td>{{ $currentYear->year_name }}</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h5>Fee Summary</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th>Total Fees:</th>
                                    <td>₹{{ number_format($totalFees, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Total Paid:</th>
                                    <td>₹{{ number_format($totalPaid, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>Balance:</th>
                                    <td class="{{ $balance > 0 ? 'text-danger' : 'text-success' }}">
                                        ₹{{ number_format($balance, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        @if($balance == 0)
                                            <span class="badge badge-success">Fully Paid</span>
                                        @elseif($totalPaid > 0)
                                            <span class="badge badge-warning">Partially Paid</span>
                                        @else
                                            <span class="badge badge-danger">Unpaid</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5>Fee Details</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Fee Type</th>
                                            <th>Amount</th>
                                            <th>Due Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($fees as $fee)
                                            <tr>
                                                <td>{{ $fee->feeType->type_name ?? 'N/A' }}</td>
                                                <td>₹{{ number_format($fee->amount, 2) }}</td>
                                                <td>{{ $fee->due_date ? $fee->due_date->format('d-m-Y') : 'N/A' }}</td>
                                                <td>
                                                    @if($fee->status == 'paid')
                                                        <span class="badge badge-success">Paid</span>
                                                    @elseif($fee->status == 'partially_paid')
                                                        <span class="badge badge-warning">Partially Paid</span>
                                                    @else
                                                        <span class="badge badge-danger">Unpaid</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if(Auth::user()->role === 'admin')
                                                        <a href="{{ route('student-fees.edit', $fee->fee_id) }}" class="btn btn-sm btn-info">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </a>
                                                        <a href="{{ route('payments.create', ['fee_id' => $fee->fee_id]) }}" class="btn btn-sm btn-success">
                                                            <i class="fas fa-money-bill"></i> Pay
                                                        </a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">No fees found for this student.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <h5>Payment History</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Receipt No.</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Method</th>
                                            <th>Received By</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($student->payments as $payment)
                                            <tr>
                                                <td>{{ $payment->receipt_number }}</td>
                                                <td>{{ $payment->payment_date->format('d-m-Y') }}</td>
                                                <td>₹{{ number_format($payment->amount_paid, 2) }}</td>
                                                <td>{{ ucfirst($payment->payment_method) }}</td>
                                                <td>{{ $payment->receiver->name ?? 'N/A' }}</td>
                                                <td>
                                                    <a href="{{ route('payments.receipt', $payment->payment_id) }}" class="btn btn-sm btn-success">
                                                        <i class="fas fa-receipt"></i> Receipt
                                                    </a>
                                                    @if(Auth::user()->role === 'admin')
                                                        <form action="{{ route('payments.destroy', $payment->payment_id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-danger">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">No payment records found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection