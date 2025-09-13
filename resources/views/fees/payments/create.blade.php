@extends('layouts.app')

@section('title', 'Record Payment')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Record Payment</h3>
                    <div class="card-tools">
                        <a href="{{ url()->previous() }}" class="btn btn-default btn-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                
                <form action="{{ route('payments.store') }}" method="POST">
                    @csrf
                    
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        
                        @if($studentFee)
                            <!-- Student Fee Information -->
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h5 class="card-title">Fee Details</h5>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Student:</strong> {{ $studentFee->student->full_name }}</p>
                                                    <p><strong>Fee Type:</strong> {{ $studentFee->feeType->type_name ?? 'N/A' }}</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Total Amount:</strong> ₹{{ number_format($studentFee->amount, 2) }}</p>
                                                    <p><strong>Paid Amount:</strong> ₹{{ number_format($studentFee->payments()->sum('amount_paid'), 2) }}</p>
                                                    <p><strong>Balance:</strong> ₹{{ number_format($studentFee->amount - $studentFee->payments()->sum('amount_paid'), 2) }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <input type="hidden" name="fee_id" value="{{ $studentFee->fee_id }}">
                        @else
                            <!-- Fee Selection -->
                            <div class="form-group">
                                <label for="fee_id">Select Fee <span class="text-danger">*</span></label>
                                <select name="fee_id" id="fee_id" class="form-control @error('fee_id') is-invalid @enderror" required>
                                    <option value="">Select a fee...</option>
                                    <!-- This would need to be populated with available fees -->
                                </select>
                                @error('fee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif
                        
                        <div class="row">
                            <div class="col-md-6">
                                <!-- Payment Amount -->
                                <div class="form-group">
                                    <label for="amount_paid">Payment Amount <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">₹</span>
                                        </div>
                                        <input type="number" 
                                               name="amount_paid" 
                                               id="amount_paid" 
                                               class="form-control @error('amount_paid') is-invalid @enderror" 
                                               step="0.01" 
                                               min="0.01"
                                               @if($studentFee) max="{{ $studentFee->amount - $studentFee->payments()->sum('amount_paid') }}" @endif
                                               value="{{ old('amount_paid') }}" 
                                               required>
                                        @error('amount_paid')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    @if($studentFee)
                                        <small class="text-muted">Maximum: ₹{{ number_format($studentFee->amount - $studentFee->payments()->sum('amount_paid'), 2) }}</small>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <!-- Payment Date -->
                                <div class="form-group">
                                    <label for="payment_date">Payment Date <span class="text-danger">*</span></label>
                                    <input type="date" 
                                           name="payment_date" 
                                           id="payment_date" 
                                           class="form-control @error('payment_date') is-invalid @enderror" 
                                           value="{{ old('payment_date', date('Y-m-d')) }}" 
                                           required>
                                    @error('payment_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <!-- Payment Method -->
                                <div class="form-group">
                                    <label for="payment_method">Payment Method <span class="text-danger">*</span></label>
                                    <select name="payment_method" id="payment_method" class="form-control @error('payment_method') is-invalid @enderror" required>
                                        <option value="">Select method...</option>
                                        <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                        <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                        <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>Check</option>
                                        <option value="online" {{ old('payment_method') == 'online' ? 'selected' : '' }}>Online Payment</option>
                                    </select>
                                    @error('payment_method')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <!-- Transaction ID -->
                                <div class="form-group">
                                    <label for="transaction_id">Transaction ID</label>
                                    <input type="text" 
                                           name="transaction_id" 
                                           id="transaction_id" 
                                           class="form-control @error('transaction_id') is-invalid @enderror" 
                                           value="{{ old('transaction_id') }}" 
                                           placeholder="Optional">
                                    @error('transaction_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">For bank transfers, checks, or online payments</small>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Remarks -->
                        <div class="form-group">
                            <label for="remarks">Remarks</label>
                            <textarea name="remarks" 
                                      id="remarks" 
                                      class="form-control @error('remarks') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="Optional notes about this payment">{{ old('remarks') }}</textarea>
                            @error('remarks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Record Payment
                        </button>
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const paymentMethodSelect = document.getElementById('payment_method');
    const transactionIdGroup = document.getElementById('transaction_id').closest('.form-group');
    
    function toggleTransactionId() {
        const method = paymentMethodSelect.value;
        if (method === 'cash') {
            transactionIdGroup.style.display = 'none';
            document.getElementById('transaction_id').required = false;
        } else {
            transactionIdGroup.style.display = 'block';
            if (method === 'bank_transfer' || method === 'online') {
                document.getElementById('transaction_id').required = true;
            }
        }
    }
    
    paymentMethodSelect.addEventListener('change', toggleTransactionId);
    toggleTransactionId(); // Initial call
});
</script>
@endsection
