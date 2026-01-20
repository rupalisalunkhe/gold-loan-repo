<?php

namespace App\Http\Controllers;

use App\Models\ExternalLoan;
use App\Models\ExternalLoanInterestPayment;
use App\Models\GoldPacket;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class ExternalLoanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $loans = ExternalLoan::with('creator')->latest();
            return DataTables::of($loans)
                ->addIndexColumn()
                ->editColumn('loan_amount', function ($row) {
                    return '₹' . number_format($row->loan_amount, 2);
                })
                ->editColumn('interest_rate', function ($row) {
                    return $row->interest_rate . '%';
                })
                ->editColumn('loan_date', function ($row) {
                    return $row->loan_date ? $row->loan_date->format('d-m-Y') : '-';
                })
                ->addColumn('status_badge', function ($row) {
                    $color = match ($row->status) {
                        'active' => 'success',
                        'closed' => 'secondary',
                        'defaulted' => 'danger',
                        default => 'primary',
                    };
                    return '<span class="badge bg-' . $color . '">' . ucfirst($row->status) . '</span>';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="' . route('admin.external-loans.show', $row->id) . '" class="btn btn-sm btn-info" title="View"><i class="fa fa-eye"></i></a> ';
                    $btn .= '<a href="' . route('admin.external_loans.interest_payment.create', $row->id) . '" class="btn btn-sm btn-dark" title="Pay Interest"><i class="fa fa-hand-holding-usd"></i></a>';
                    return $btn;
                })
                ->rawColumns(['status_badge', 'action'])
                ->make(true);
        }

        return view('loans.external_loans.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Fetch packets that are in office (status 'new' or whatever we decide)
        // and belong to disbursed loans.
        $availablePackets = GoldPacket::where('status', '!=', 'external_pledged')
            ->whereHas('customer', function($q) {
                // You might want to filter by loan status as well
            })
            ->with(['customer'])
            ->get();

        // Actually, better to join with loans to ensure they are disbursed
        $availablePackets = GoldPacket::where('gold_packets.status', '!=', 'external_pledged')
            ->join('loans', 'loans.gold_packet_id', '=', 'gold_packets.id')
            ->where('loans.status', 'disbursed')
            ->select('gold_packets.*', 'loans.loan_no', 'loans.application_no')
            ->with('customer')
            ->get();

        return view('loans.external_loans.create', compact('availablePackets'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'external_loan_no' => 'required|unique:external_loans,external_loan_no',
            'bank_name' => 'required|string|max:255',
            'loan_amount' => 'required|numeric|min:0',
            'interest_rate' => 'required|numeric|min:0',
            'loan_date' => 'required|date',
            'duration_months' => 'nullable|integer|min:1',
            'packet_ids' => 'required|array|min:1',
            'packet_ids.*' => 'exists:gold_packets,id',
        ], [
            'packet_ids.required' => 'Please select at least one gold packet to pledge.',
            'packet_ids.min' => 'Please select at least one gold packet to pledge.',
        ]);

        return DB::transaction(function () use ($request) {
            $externalLoan = ExternalLoan::create([
                'external_loan_no' => $request->external_loan_no,
                'bank_name' => $request->bank_name,
                'loan_amount' => $request->loan_amount,
                'interest_rate' => $request->interest_rate,
                'loan_date' => $request->loan_date,
                'duration_months' => $request->duration_months,
                'description' => $request->description,
                'created_by_user_id' => Auth::id(),
                'status' => 'active',
            ]);

            $externalLoan->packets()->attach($request->packet_ids);

            // Update packet status
            GoldPacket::whereIn('id', $request->packet_ids)->update(['status' => 'external_pledged']);

            return redirect()->route('admin.external-loans.index')
                ->with('success', 'External loan recorded successfully.');
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(ExternalLoan $externalLoan)
    {
        $externalLoan->load(['packets.customer', 'interestPayments.creator', 'creator']);
        return view('loans.external_loans.show', compact('externalLoan'));
    }

    /**
     * Show the form for and record an interest payment.
     */
    public function createInterestPayment(ExternalLoan $externalLoan)
    {
        return view('loans.external_loans.interest_payment', compact('externalLoan'));
    }

    public function storeInterestPayment(Request $request, ExternalLoan $externalLoan)
    {
        $request->validate([
            'amount_paid' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_mode' => 'required|string',
            'transaction_ref' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        ExternalLoanInterestPayment::create([
            'external_loan_id' => $externalLoan->id,
            'amount_paid' => $request->amount_paid,
            'payment_date' => $request->payment_date,
            'payment_mode' => $request->payment_mode,
            'transaction_ref' => $request->transaction_ref,
            'remarks' => $request->remarks,
            'created_by_user_id' => Auth::id(),
        ]);

        return redirect()->route('admin.external-loans.show', $externalLoan->id)
            ->with('success', 'Interest payment recorded successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // For now, let's keep it simple and not allow editing external loans after creation
        // to maintain integrity of records.
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
