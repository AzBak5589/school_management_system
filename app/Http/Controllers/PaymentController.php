<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\StudentFee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        // Only admin can view all payments
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        
        $paymentMethod = $request->input('payment_method');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        
        // Query builder
        $query = Payment::with(['studentFee.student', 'studentFee.feeStructure.feeType']);
        
        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }
        
        if ($startDate) {
            $query->whereDate('payment_date', '>=', $startDate);
        }
        
        if ($endDate) {
            $query->whereDate('payment_date', '<=', $endDate);
        }
        
        $payments = $query->orderBy('payment_date', 'desc')
                         ->paginate(15);
        
        return view('fees.payments.index', compact('payments', 'paymentMethod', 'startDate', 'endDate'));
    }
    
    public function show($id)
    {
        $payment = Payment::with(['studentFee.student', 'studentFee.feeStructure.feeType', 'receiver'])
                         ->findOrFail($id);
        
        // If it's a student, only allow viewing their own payments
        if (Auth::user()->role === 'student') {
            if (Auth::user()->student->student_id !== $payment->studentFee->student_id) {
                abort(403, 'Unauthorized action.');
            }
        }
        
        return view('fees.payments.show', compact('payment'));
    }
    
    public function receipt($id)
    {
        $payment = Payment::with(['studentFee.student', 'studentFee.feeStructure.feeType', 'receiver'])
                         ->findOrFail($id);
        
        // If it's a student, only allow viewing their own receipts
        if (Auth::user()->role === 'student') {
            if (Auth::user()->student->student_id !== $payment->studentFee->student_id) {
                abort(403, 'Unauthorized action.');
            }
        }
        
        return view('fees.payments.receipt', compact('payment'));
    }
    
    public function delete($id)
    {
        // Only admin can delete payments
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        
        $payment = Payment::with(['studentFee'])->findOrFail($id);
        
        return view('fees.payments.delete', compact('payment'));
    }
    
    public function destroy(Request $request, $id)
    {
        // Only admin can delete payments
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        
        $payment = Payment::with(['studentFee'])->findOrFail($id);
        $studentFee = $payment->studentFee;
        
        // Confirm with password
        $request->validate([
            'password' => 'required|string',
            'reason' => 'required|string',
        ]);
        
        // Check password
        if (!Auth::validate(['email' => Auth::user()->email, 'password' => $request->password])) {
            return redirect()->back()
                ->with('error', 'Invalid password. Payment deletion canceled.');
        }
        
        // Log the payment deletion
        \Log::warning("Payment #{$payment->payment_id} deleted by User ID: " . Auth::id() . 
                     " | Reason: {$request->reason} | Amount: {$payment->amount_paid} | " .
                     "Receipt: {$payment->receipt_number}");
        
        // Delete the payment
        $payment->delete();
        
        // Update the student fee status
        $paidAmount = $studentFee->payments()->sum('amount_paid');
        
        if ($paidAmount <= 0) {
            $studentFee->update(['status' => 'unpaid']);
        } elseif ($paidAmount < $studentFee->amount) {
            $studentFee->update(['status' => 'partially_paid']);
        } else {
            $studentFee->update(['status' => 'paid']);
        }
        
        return redirect()->route('student-fees.show', $studentFee->fee_id)
            ->with('success', 'Payment was successfully deleted and student fee status updated.');
    }
    
    public function studentPayments()
    {
        // For students to view their own payment history
        if (Auth::user()->role !== 'student') {
            abort(403, 'Unauthorized action.');
        }
        
        $student = Auth::user()->student;
        
        // Get all fees for this student
        $studentFees = StudentFee::where('student_id', $student->student_id)->pluck('fee_id');
        
        // Get all payments for these fees
        $payments = Payment::with(['studentFee.feeStructure.feeType'])
                          ->whereIn('fee_id', $studentFees)
                          ->orderBy('payment_date', 'desc')
                          ->paginate(10);
        
        return view('fees.payments.student_payments', compact('student', 'payments'));
    }
    
    public function downloadReceipt($id)
    {
        $payment = Payment::with(['studentFee.student', 'studentFee.feeStructure.feeType', 'receiver'])
                         ->findOrFail($id);
        
        // If it's a student, only allow downloading their own receipts
        if (Auth::user()->role === 'student') {
            if (Auth::user()->student->student_id !== $payment->studentFee->student_id) {
                abort(403, 'Unauthorized action.');
            }
        }
        
        // Generate PDF receipt
        $pdf = \PDF::loadView('fees.payments.receipt_pdf', compact('payment'));
        
        return $pdf->download('receipt-' . $payment->receipt_number . '.pdf');
    }
    
    public function reports(Request $request)
    {
        // Only admin can view payment reports
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        
        // Get summary statistics
        $totalCollected = Payment::whereBetween('payment_date', [$startDate, $endDate])->sum('amount_paid');
        $paymentsByMethod = Payment::whereBetween('payment_date', [$startDate, $endDate])
                                  ->select('payment_method', DB::raw('SUM(amount_paid) as total'))
                                  ->groupBy('payment_method')
                                  ->get();
        
        // Get daily collection totals for chart
        $dailyTotals = Payment::whereBetween('payment_date', [$startDate, $endDate])
                             ->select(DB::raw('DATE(payment_date) as date'), DB::raw('SUM(amount_paid) as total'))
                             ->groupBy('date')
                             ->orderBy('date')
                             ->get();
        
        return view('fees.payments.reports', compact('startDate', 'endDate', 'totalCollected', 
                                                    'paymentsByMethod', 'dailyTotals'));
    }
    
    public function exportReport(Request $request)
    {
        // Validate and prepare filter parameters
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        $paymentMethod = $request->input('payment_method');

        // Query payments based on filters
        $query = Payment::with(['studentFee.student', 'studentFee.feeStructure.feeType'])
            ->whereBetween('payment_date', [$startDate, $endDate]);

        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }

        $payments = $query->get();

        // Generate Excel export
        return Excel::download(new PaymentExport($payments), 'payments_report_' . now()->format('YmdHis') . '.xlsx');
    }

    public function printReport(Request $request)
    {
        // Similar query as exportReport
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        $paymentMethod = $request->input('payment_method');

        $query = Payment::with(['studentFee.student', 'studentFee.feeStructure.feeType'])
            ->whereBetween('payment_date', [$startDate, $endDate]);

        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }

        $payments = $query->get();

        // Generate printable view
        return view('fees.payments.print_report', compact('payments', 'startDate', 'endDate', 'paymentMethod'));
    }

    public function pdfReport(Request $request)
    {
        // Similar query as exportReport
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        $paymentMethod = $request->input('payment_method');

        $query = Payment::with(['studentFee.student', 'studentFee.feeStructure.feeType'])
            ->whereBetween('payment_date', [$startDate, $endDate]);

        if ($paymentMethod) {
            $query->where('payment_method', $paymentMethod);
        }

        $payments = $query->get();

        // Generate PDF
        $pdf = PDF::loadView('fees.payments.pdf_report', compact('payments', 'startDate', 'endDate', 'paymentMethod'));
        return $pdf->download('payments_report_' . now()->format('YmdHis') . '.pdf');
    }

    public function create(Request $request)
    {
        // Only admin can record payments
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        
        $feeId = $request->input('fee_id');
        $studentFee = null;
        
        if ($feeId) {
            $studentFee = StudentFee::with(['student', 'feeType'])->findOrFail($feeId);
        }
        
        return view('fees.payments.create', compact('studentFee'));
    }
    
    public function store(Request $request)
    {
        // Only admin can record payments
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        
        $request->validate([
            'fee_id' => 'required|exists:student_fees,fee_id',
            'amount_paid' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:cash,bank_transfer,check,online',
            'transaction_id' => 'nullable|string|max:255',
            'remarks' => 'nullable|string|max:500',
        ]);
        
        $studentFee = StudentFee::findOrFail($request->fee_id);
        
        // Check if payment amount doesn't exceed remaining balance
        $remainingBalance = $studentFee->amount - $studentFee->payments()->sum('amount_paid');
        if ($request->amount_paid > $remainingBalance) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Payment amount cannot exceed remaining balance of ₹' . number_format($remainingBalance, 2));
        }
        
        // Generate unique receipt number
        $receiptNumber = 'RCP' . date('Ymd') . str_pad(Payment::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
        
        // Create payment record
        $payment = Payment::create([
            'fee_id' => $request->fee_id,
            'amount_paid' => $request->amount_paid,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'received_by' => Auth::id(),
            'receipt_number' => $receiptNumber,
            'remarks' => $request->remarks,
        ]);
        
        // Update student fee status
        $totalPaid = $studentFee->payments()->sum('amount_paid');
        
        if ($totalPaid >= $studentFee->amount) {
            $studentFee->update(['status' => 'paid']);
        } elseif ($totalPaid > 0) {
            $studentFee->update(['status' => 'partially_paid']);
        }
        
        return redirect()->route('fees.students.show', $studentFee->student_id)
            ->with('success', 'Payment recorded successfully. Receipt Number: ' . $receiptNumber);
    }
}