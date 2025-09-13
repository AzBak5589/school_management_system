@extends('layouts.app')

@section('title', 'Record Payment - ' . $student->full_name)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Record Payment - {{ $student->full_name }}</h3>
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
                    @if(session('info'))
                        <div class="alert alert-info">{{ session('info') }}</div>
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

                    <!-- Outstanding Fees -->
                    <h4>Outstanding Fees</h4>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Fee Type</th>
                                    <th>Total Amount</th>
                                    <th>Paid Amount</th>
                                    <th>Outstanding Balance</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($fees as $fee)
                                    @php
                                        $paidAmount = $fee->payments->sum('amount_paid');
                                        $balance = $fee->amount - $paidAmount;
                                    @endphp
                                    <tr>
                                        <td>{{ $fee->feeStructure->feeType->name }}</td>
                                        <td>${{ number_format($fee->amount, 2) }}</td>
                                        <td class="text-success">${{ number_format($paidAmount, 2) }}</td>
                                        <td class="text-danger">
                                            <strong>${{ number_format($balance, 2) }}</strong>
                                        </td>
                                        <td>
                                            {{ $fee->due_date->format('M d, Y') }}
                                            @if($fee->due_date < now())
                                                <span class="badge badge-danger ml-1">Overdue</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($fee->status === 'paid')
                                                <span class="badge badge-success">Paid</span>
                                            @elseif($fee->status === 'partially_paid')
                                                <span class="badge badge-warning">Partially Paid</span>
                                            @else
                                                <span class="badge badge-danger">Unpaid</span>
                                            @endif
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-primary" onclick="recordPayment({{ $fee->fee_id }}, '{{ $fee->feeStructure->feeType->name }}', {{ $balance }})">
                                                <i class="fas fa-credit-card"></i> Pay
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="paymentForm" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentModalLabel">Record Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Fee Type</label>
                                <input type="text" id="feeTypeName" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Outstanding Balance</label>
                                <input type="text" id="outstandingBalance" class="form-control" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="amount_paid" class="form-label">Amount to Pay <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" name="amount_paid" id="amount_paid" class="form-control" step="0.01" min="0.01" required>
                                </div>
                                <div class="form-text">Enter the amount being paid</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="payment_date" class="form-label">Payment Date <span class="text-danger">*</span></label>
                                <input type="date" name="payment_date" id="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                                <select name="payment_method" id="payment_method" class="form-select" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="cash">Cash</option>
                                    <option value="check">Check</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="online">Online Payment</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="transaction_id" class="form-label">Transaction ID</label>
                                <input type="text" name="transaction_id" id="transaction_id" class="form-control" maxlength="100">
                                <div class="form-text">Optional: Reference number for the transaction</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="remarks" class="form-label">Remarks</label>
                        <textarea name="remarks" id="remarks" class="form-control" rows="3" placeholder="Optional notes about this payment"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Record Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function recordPayment(feeId, feeTypeName, balance) {
    // Set form action - use the correct route for storing payments
    document.getElementById('paymentForm').action = '{{ route("fees.students.store-payment", ":id") }}'.replace(':id', feeId);
    
    // Set modal content
    document.getElementById('feeTypeName').value = feeTypeName;
    document.getElementById('outstandingBalance').value = '$' + balance.toFixed(2);
    document.getElementById('amount_paid').max = balance.toFixed(2);
    document.getElementById('amount_paid').value = balance.toFixed(2);
    
    // Reset form validation
    document.getElementById('amount_paid').setCustomValidity('');
    
    // Show modal
    var myModal = new bootstrap.Modal(document.getElementById('paymentModal'), {});
    myModal.show();
}

// Validate payment amount
document.getElementById('amount_paid').addEventListener('input', function() {
    const maxAmount = parseFloat(this.max);
    const enteredAmount = parseFloat(this.value);
    
    if (enteredAmount > maxAmount) {
        this.setCustomValidity('Payment amount cannot exceed the outstanding balance');
    } else if (enteredAmount <= 0) {
        this.setCustomValidity('Payment amount must be greater than 0');
    } else {
        this.setCustomValidity('');
    }
});

// Ensure modal is properly initialized when document is ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap modal if not already initialized
    var myModal = document.getElementById('paymentModal');
    if (!myModal) {
        console.error('Modal element not found');
    }
});
</script>
@endpush
@endsection
