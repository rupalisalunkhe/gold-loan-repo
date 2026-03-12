<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GoldLoanScheme;
use App\Models\SchemeInterestSlab;
use App\Models\SchemeLoanValueRate; // Add this
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class GoldLoanSchemeController extends Controller
{
    public function index()
    {
        return view('schemes.index');
    }

    public function datatable()
    {
        $schemes = GoldLoanScheme::latest();

        return DataTables::of($schemes)
            ->addIndexColumn()
            ->addColumn('status', function ($row) {
                return $row->is_active
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('action', function ($row) {
                return '
                    <a href="' . route('admin.schemes.edit', $row->id) . '" class="btn btn-sm btn-primary">
                        <i class="fa fa-edit"></i>
                    </a>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="' . $row->id . '">
                        <i class="fa fa-trash"></i>
                    </button>
                    ';
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    public function create()
    {
        // Fetch current active gold rates
        $today = now()->format('Y-m-d');
        $goldRates = \App\Models\GoldRate::where('is_active', 1)
            ->where('rate_date', '<=', $today)
            ->whereIn('caret', [18, 20, 21, 22, 24])
            ->orderByDesc('rate_date')
            ->distinct()
            ->pluck('rate_per_gram', 'caret')
            ->toArray();
        
        return view('schemes.create', compact('goldRates'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'scheme_name' => 'required|string|max:150',
            'monthly_interest_rate' => 'required|numeric|min:0',
            'min_interest_days' => 'nullable|integer|min:1',
            'tenure_days' => 'required|integer|min:1',
            'part_payment_allowed' => 'nullable|in:0,1',
            'part_release_allowed' => 'nullable|in:0,1',
            'pre_closing_charge_percent' => 'nullable|numeric|min:0',
            'gold_disbursement' => 'required|in:SAME_DAY,NEXT_DAY',
            'takeover_charge' => 'nullable|numeric|min:0',
            'processing_fee_type' => 'required|in:PERCENT,FIXED',
            'processing_fee_value' => 'required|numeric|min:0',
            'min_loan_amount' => 'required|numeric|min:0',
            'max_loan_amount' => 'required|numeric|gte:min_loan_amount',
            'slabs' => 'required|array|min:1',
            'slabs.*.from' => 'required|integer|min:0',
            'slabs.*.to' => 'required|integer|gte:slabs.*.from',
            'slabs.*.pm' => 'required|numeric|min:0',
            'slabs.*.pa' => 'required|numeric|min:0',
            'rates' => 'required|array',
            'rates.A' => 'required|numeric|min:0',
            'rates.B' => 'required|numeric|min:0',
            'rates.C' => 'required|numeric|min:0',
            'rates.D' => 'required|numeric|min:0',
            'rates.E' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $schemeData = $request->only([
                'scheme_name',
                'monthly_interest_rate',
                'min_interest_days',
                'tenure_days',
                'part_payment_allowed',
                'part_release_allowed',
                'pre_closing_charge_percent',
                'gold_disbursement',
                'takeover_charge',
                'processing_fee_type',
                'processing_fee_value',
                'min_loan_amount',
                'max_loan_amount',
                'is_active'
            ]);

            // Set defaults if null
            $schemeData['part_payment_allowed'] ??= 0;
            $schemeData['part_release_allowed'] ??= 0;
            $schemeData['pre_closing_charge_percent'] ??= 0.00;
            $schemeData['takeover_charge'] ??= 0.00;
            $schemeData['min_interest_days'] ??= 30;

            $scheme = GoldLoanScheme::create($schemeData);

            // Interest Slabs
            foreach ($request->slabs as $slab) {
                SchemeInterestSlab::create([
                    'scheme_id' => $scheme->id,
                    'days_from' => $slab['from'],
                    'days_to' => $slab['to'],
                    'interest_pm' => $slab['pm'],
                    'interest_pa' => $slab['pa'],
                    'penalty_percent' => $slab['penalty'] ?? 0.00,
                ]);
            }

            // Fetch current gold rates for calculation
            $today = now()->format('Y-m-d');
            $goldRates = \App\Models\GoldRate::where('is_active', 1)
                ->where('rate_date', '<=', $today)
                ->whereIn('caret', [18, 20, 21, 22, 24])
                ->orderByDesc('rate_date')
                ->distinct()
                ->pluck('rate_per_gram', 'caret')
                ->toArray();
            
            // Map grades to carats: A=24K, B=22K, C=21K, D=20K, E=18K
            $gradeCaratMap = [
                'A' => 24,
                'B' => 22,
                'C' => 21,
                'D' => 20,
                'E' => 18,
            ];
            
            // Loan Value Rates (A, B, C, D, E)
            foreach ($gradeCaratMap as $grade => $carat) {
                $rateInput = $request->rates[$grade];
                $goldRate = $goldRates[$carat] ?? 0;
                
                // Calculate logic: Input is now Amount (Rate Per Gram)
                // We still store percentage for backward compatibility or reference
                if ($goldRate > 0) {
                    $loanValuePercent = ($rateInput / $goldRate) * 100;
                } else {
                    $loanValuePercent = 0;
                }
                
                $ratePerGram = $rateInput;
                
                SchemeLoanValueRate::create([
                    'scheme_id' => $scheme->id,
                    'grade' => $grade,
                    'loan_value_percent' => $loanValuePercent,
                    'rate_per_gram' => $ratePerGram,
                ]);
            }
        });

        return redirect()->route('admin.schemes.index')
            ->with('success', 'Scheme created successfully');
    }

    public function edit($id)
    {
        $scheme = GoldLoanScheme::with(['interestSlabs', 'loanValueRates'])->findOrFail($id);
        
        // Fetch current active gold rates
        $today = now()->format('Y-m-d');
        $goldRates = \App\Models\GoldRate::where('is_active', 1)
            ->where('rate_date', '<=', $today)
            ->whereIn('caret', [18, 20, 21, 22, 24])
            ->orderByDesc('rate_date')
            ->distinct()
            ->pluck('rate_per_gram', 'caret')
            ->toArray();
        
        return view('schemes.create', compact('scheme', 'goldRates'));
    }

    public function update(Request $request, $id)
    {
        // Same validation as store
        $request->validate([
            'scheme_name' => 'required|string|max:150',
            'monthly_interest_rate' => 'required|numeric|min:0',
            'min_interest_days' => 'nullable|integer|min:1',
            'tenure_days' => 'required|integer|min:1',
            'part_payment_allowed' => 'nullable|in:0,1',
            'part_release_allowed' => 'nullable|in:0,1',
            'pre_closing_charge_percent' => 'nullable|numeric|min:0',
            'gold_disbursement' => 'required|in:SAME_DAY,NEXT_DAY',
            'takeover_charge' => 'nullable|numeric|min:0',
            'processing_fee_type' => 'required|in:PERCENT,FIXED',
            'processing_fee_value' => 'required|numeric|min:0',
            'min_loan_amount' => 'required|numeric|min:0',
            'max_loan_amount' => 'required|numeric|gte:min_loan_amount',
            'slabs' => 'required|array|min:1',
            'slabs.*.from' => 'required|integer|min:0',
            'slabs.*.to' => 'required|integer|gte:slabs.*.from',
            'slabs.*.pm' => 'required|numeric|min:0',
            'slabs.*.pa' => 'required|numeric|min:0',
            'rates' => 'required|array',
            'rates.A' => 'required|numeric|min:0',
            'rates.B' => 'required|numeric|min:0',
            'rates.C' => 'required|numeric|min:0',
            'rates.D' => 'required|numeric|min:0',
            'rates.E' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $id) {
            $scheme = GoldLoanScheme::findOrFail($id);

            $schemeData = $request->only([
                'scheme_name',
                'monthly_interest_rate',
                'min_interest_days',
                'tenure_days',
                'part_payment_allowed',
                'part_release_allowed',
                'pre_closing_charge_percent',
                'gold_disbursement',
                'takeover_charge',
                'processing_fee_type',
                'processing_fee_value',
                'min_loan_amount',
                'max_loan_amount',
                'is_active'
            ]);

            $schemeData['part_payment_allowed'] ??= 0;
            $schemeData['part_release_allowed'] ??= 0;
            $schemeData['pre_closing_charge_percent'] ??= 0.00;
            $schemeData['takeover_charge'] ??= 0.00;
            $schemeData['min_interest_days'] ??= 30;

            $scheme->update($schemeData);

            // Delete and recreate slabs
            SchemeInterestSlab::where('scheme_id', $id)->delete();
            foreach ($request->slabs as $slab) {
                SchemeInterestSlab::create([
                    'scheme_id' => $id,
                    'days_from' => $slab['from'],
                    'days_to' => $slab['to'],
                    'interest_pm' => $slab['pm'],
                    'interest_pa' => $slab['pa'],
                    'penalty_percent' => $slab['penalty'] ?? 0.00,
                ]);
            }

            // Fetch current gold rates for calculation
            $today = now()->format('Y-m-d');
            $goldRates = \App\Models\GoldRate::where('is_active', 1)
                ->where('rate_date', '<=', $today)
                ->whereIn('caret', [18, 20, 21, 22, 24])
                ->orderByDesc('rate_date')
                ->distinct()
                ->pluck('rate_per_gram', 'caret')
                ->toArray();
            
            // Map grades to carats: A=24K, B=22K, C=21K, D=20K, E=18K
            $gradeCaratMap = [
                'A' => 24,
                'B' => 22,
                'C' => 21,
                'D' => 20,
                'E' => 18,
            ];
            
            // Update loan value rates (delete & recreate)
            SchemeLoanValueRate::where('scheme_id', $id)->delete();
            foreach ($gradeCaratMap as $grade => $carat) {
                $rateInput = $request->rates[$grade];
                $goldRate = $goldRates[$carat] ?? 0;
                
                 // Calculate logic: Input is now Amount (Rate Per Gram)
                // We still store percentage for backward compatibility or reference
                if ($goldRate > 0) {
                    $loanValuePercent = ($rateInput / $goldRate) * 100;
                } else {
                    $loanValuePercent = 0;
                }
                
                $ratePerGram = $rateInput;
                
                SchemeLoanValueRate::create([
                    'scheme_id' => $id,
                    'grade' => $grade,
                    'loan_value_percent' => $loanValuePercent,
                    'rate_per_gram' => $ratePerGram,
                ]);
            }
        });

        return redirect()->route('admin.schemes.index')
            ->with('success', 'Scheme updated successfully');
    }

    public function destroy($id)
    {
        GoldLoanScheme::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }
}
