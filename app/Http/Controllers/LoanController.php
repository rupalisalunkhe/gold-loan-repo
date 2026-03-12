<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Customer;
use App\Models\GoldPacket;
use App\Models\GoldItemPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\GoldRate;

class LoanController extends Controller
{
    // 1. List Page with DataTable
    public function index()
    {
        // Fetch customers for filter dropdown
        $customers = Customer::select('id', 'name','kyc_id')
            ->orderBy('name')
            ->get();
            
        return view('loans.index', compact('customers'));
    }



    public function datatable(Request $request)
    {
        $loans = Loan::with(['customer', 'goldPacket', 'branch', 'creator'])
            ->select([
                'id',
                'application_no',
                'loan_no',
                'customer_id',
                'gold_packet_id',
                'requested_amount',
                'loan_amount',
                'status',
                'application_date',
                'loan_date',
                'branch_id'
            ])
            // Filters
            ->when($request->status, function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->customer_id, function ($q) use ($request) {
                $q->where('customer_id', $request->customer_id);
            })
            ->when($request->start_date, function ($q) use ($request) {
                $q->whereDate('application_date', '>=', $request->start_date);
            })
            ->when($request->end_date, function ($q) use ($request) {
                $q->whereDate('application_date', '<=', $request->end_date);
            })
            ->where('status', '!=', 'closed')
            ->latest('application_date');

        return DataTables::of($loans)
            ->addIndexColumn()

            // Loan No + Packet No
            ->editColumn('loan_no', function ($row) {
                $packetNo = $row->goldPacket->packet_no ?? '-';
                return '
                    <span class="badge bg-outline-success" style="font-size: 0.7rem;">' . $row->loan_no . '</span><br>
                    <small class="text-muted" style="color: #864d24 !important; font-weight: bold;">Gold Packet No: ' . $packetNo . '</small>
                ';
            })

            // Dates
            ->editColumn('application_date', function ($row) {
                return $row->application_date
                    ? $row->application_date->format('d-m-Y')
                    : '-';
            })
            ->editColumn('loan_date', function ($row) {
                return $row->loan_date
                    ? $row->loan_date->format('d-m-Y')
                    : '-';
            })

            // Amounts

            ->editColumn('loan_amount', function ($row) {
                return $row->loan_amount
                    ? '₹' . number_format($row->loan_amount)
                    : '-';
            })

            // Customer Details (Composite Column)
            ->addColumn('customer_details', function ($row) {
                if (!$row->customer) {
                    return '-';
                }

                return '
                    <strong>' . ($row->customer->name ?? '-') . '</strong><br>
                    <small><strong>KYC Id:</strong> ' . ($row->customer->kyc_id ?? '-') . '</small><br>
                    <small><strong>Mobile:</strong> ' . ($row->customer->mobile_number ?? '-') . '</small><br>
                    <small><strong>Aadhaar:</strong> ' . ($row->customer->aadhaar_number ?? '-') . '</small><br>
                    <small><strong>PAN:</strong> ' . ($row->customer->pan_number ?? '-') . '</small>
                ';

            })

            // Gold Gross Weight
            ->addColumn('gross_weight', function ($row) {
                return (round($row->goldPacket->gross_weight, 2) ?? 0) . ' g';
            })

            // Gold Net Weight
            ->addColumn('net_weight', function ($row) {
                return (round($row->goldPacket->net_weight, 2) ?? 0) . ' g';
            })

            // Branch
            ->addColumn('branch_name', function ($row) {
                return $row->branch->name ?? 'N/A';
            })

            // Status Badge
            ->addColumn('status_badge', function ($row) {
                $color = match ($row->status) {
                    'draft'            => 'secondary',
                    'pending_approval' => 'warning',
                    'approved'         => 'info',
                    'rejected'         => 'danger',
                    'disbursed'        => 'success',
                    'closed'           => 'dark',
                    'defaulted'        => 'danger',
                    default            => 'primary',
                };

                return '<span class="badge bg-' . $color . '">' .
                    ucwords(str_replace('_', ' ', $row->status)) .
                '</span>';
            })

            // Action Buttons
            ->addColumn('action', function ($row) {
                $showUrl = route('admin.loans.show', $row->id);

                $buttons = '<div class="d-flex gap-1">
                    <a href="' . $showUrl . '" class="btn btn-sm btn-warning" title="View">
                        <i class="fa fa-eye"></i>
                    </a>';

                if (in_array($row->status, ['draft', 'pending_approval'])) {
                    $editUrl = route('admin.loans.edit', $row->id);
                    $buttons .= '
                        <a href="' . $editUrl . '" class="btn btn-sm btn-success" title="Edit">
                            <i class="fa fa-edit"></i>
                        </a>';
                }

                if ($row->status === 'disbursed') {
                    $borrowerUrl = route('admin.loans.print_receipt', ['loan' => $row->id, 'type' => 'borrower']);
                    $branchUrl = route('admin.loans.print_receipt', ['loan' => $row->id, 'type' => 'branch']);
                    
                    $buttons .= '
                        <a href="' . $borrowerUrl . '" target="_blank" class="btn btn-sm btn-info" title="Borrower Receipt">
                            <i class="fa fa-user"></i>
                        </a>
                        <a href="' . $branchUrl . '" target="_blank" class="btn btn-sm btn-primary" title="Branch Copy (Full)">
                            <i class="fa fa-building"></i>
                        </a>';
                        // <a href="' . route('admin.loans.interest_payment.create', $row->id) . '" class="btn btn-sm btn-dark" title="Pay Interest">
                        //     <i class="fa fa-hand-holding-usd"></i>
                        // </a>';
                }
                // if (in_array($row->status, ['closed'])) {
                //     $closeUrl = route('admin.loan-closing.print-receipt', $row->id);
                //     $buttons .= '
                //         <a href="' . $closeUrl . '" class="btn btn-sm btn-danger" title="Close Receipt" target="_blank">
                //             <i class="fa fa-file"></i>
                //         </a>';
                // }

                $buttons .= '</div>';

                return $buttons;
            })

            // IMPORTANT: Allow HTML rendering
            ->rawColumns([
                'loan_no',
                'customer_details',
                'status_badge',
                'action'
            ])

            ->make(true);
    }


    // 2. Create New Application Form
    public function create()
    {
        $customers = Customer::where('loan_type', 'Secured')
            ->orderBy('name')
            ->get();

        // Fetch dynamic gold rates
        $today = now()->format('Y-m-d');

        $goldRates = GoldRate::where('is_active', 1)
            ->where('rate_date', '<=', $today)
            ->whereIn('caret', [18, 20, 21, 22, 24])
            ->orderByDesc('rate_date')
            ->distinct()
            ->pluck('rate_per_gram', 'caret')
            ->toArray();

        // $defaultRates = [18 => 10300, 22 => 12600, 24 => 13700];
        // $goldRates = array_merge($defaultRates, $goldRates); 

        $schemes = \App\Models\GoldLoanScheme::where('is_active', 1)->get();

      //  $schemes = \App\Models\GoldLoanScheme::where('is_active', 1)->get();

        // Check for Renewal params
        $renewCustomerId = request('renew_customer_id');
        $renewOldLoanNo = request('renew_old_loan_no');
        $preSelectedCustomer = null;
        
        if ($renewCustomerId) {
            $preSelectedCustomer = $customers->firstWhere('id', $renewCustomerId);
        }

        // Fetch employees
        $employees = \App\Models\User::where('role', 'employee')->where('status', 'active')->orderBy('name')->get();

        return view('loans.create', compact('customers', 'goldRates', 'schemes', 'preSelectedCustomer', 'renewOldLoanNo', 'employees'));
    }

    public function checkApplicationNo(Request $request)
    {
        $appNo = $request->get('application_no');
        $exists = Loan::where('application_no', $appNo)->exists();
        return response()->json(['exists' => $exists]);
    }

    public function checkLoanNo(Request $request)
    {
        $loanNo = $request->get('loan_no');
        $exists = Loan::where('loan_no', $loanNo)->exists();
        return response()->json(['exists' => $exists]);
    }

    // 3. Store New Application
    public function store(Request $request)
    {
       // dd($request->items);
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'employee_id' => 'required|exists:users,id',
            'application_no' => [
                'nullable',
                'string',
                'max:50',
                'unique:loans,application_no'
            ],
            'loan_no' => [
                'required',
                'string',
                'max:50',
                'unique:loans,loan_no'
            ],
            'loan_date' => 'required|date',
            'scheme' => 'required|string|max:255',
            'duration_months' => 'required|integer|min:1|max:36',
            'interest_rate' => 'required|numeric|min:0|max:30',
            'requested_amount' => 'required|numeric|min:100',
            'interest_payment_frequency' => 'required|string',
            'purpose_of_loan' => 'required|string|max:255',
            'borrower_type' => 'required|string|max:50',
            'locking_days' => 'required|integer|min:0',
            'items' => 'required|array|min:1',
            'items.*.ornament' => 'required|string',
            'items.*.count' => 'required|integer|min:1',
            'items.*.gross_weight' => 'required|numeric|min:0.001',
            // 'items.*.carat' => 'required|in:18,22,24',
            // 'items.*.stone_deduction' => 'nullable|numeric|min:0',
            // 'items.*.impurity' => 'nullable|numeric|min:0',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:5120',
            'customer_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'customer_photo_captured' => 'nullable|string',
        ], [
            'application_no.unique' => 'This Application Number already exists.',
            'loan_no.unique' => 'This Loan Number already exists.',
        ]);

        return DB::transaction(function () use ($request) {
            $customer = Customer::findOrFail($request->customer_id);

            // Calculate gold packet details
            $items = $request->items;
            $totalGross = 0;
            $totalNet = 0;
            $totalValuation = 0;

            foreach ($items as &$item) {
                $gross = (float)$item['gross_weight'];
                $stone = (float)($item['stone_deduction'] ?? 0);
                $impurity = (float)($item['impurity'] ?? 0);
                $net = $gross - $stone - $impurity;

                // Default carat to 22 if not provided (handled in view via hidden input, but safe fallback here)
                $carat = $item['carat'] ?? 22;
                $spg = $carat == 24 ? DB::table('gold_rates')->where('caret', 24)->first()->rate_per_gram : ($carat == 22 ? DB::table('gold_rates')->where('caret', 22)->first()->rate_per_gram : DB::table('gold_rates')->where('caret', 18)->first()->rate_per_gram);

                $item['net_weight'] = $net;
                $item['spg'] = $spg;
                $item['valuation'] = $net * $spg;
                //$item['carat'] = $carat; // Ensure carat is set

                $totalGross += $gross;
                $totalNet += $net;
                $totalValuation += $item['valuation'];
            }

            // Create Gold Packet
            $packet = GoldPacket::create([
                'packet_no' => 'GP' . now()->format('Ymd') . Str::upper(Str::random(4)),
                'customer_id' => $customer->id,
                'gross_weight' => $totalGross,
                'net_weight' => $totalNet,
                'no_of_items' => count($items),
                'description' => json_encode($items),
                'valuation_amount' => $totalValuation,
                'status' => 'new',
                'branch_id' => Auth::user()->branch_id,
                'created_by_user_id' => Auth::id(),
            ]);

            // Save Photos (Common for packet)
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $file) {
                    $path = $file->store('gold_photos', 'public');
                    GoldItemPhoto::create([
                        'gold_packet_id' => $packet->id,
                        'file_path' => $path,
                        'description' => 'Start Photo',
                    ]);
                }
            }

            // Generate or use provided Application No
            if (!empty($request->application_no)) {
                // Use manually entered application number (for old data)
                $appNo = trim($request->application_no);
            } else {
                // Auto-generate unique application number for new entries
                $prefix = 'LA' . now()->format('Ymd');
                $counter = 1;
                
                // Find the highest existing number for today
                $lastAppNo = Loan::where('application_no', 'LIKE', $prefix . '%')
                    ->orderBy('application_no', 'desc')
                    ->value('application_no');
                
                if ($lastAppNo) {
                    // Extract the counter part and increment
                    $counter = (int)substr($lastAppNo, -4) + 1;
                }
                
                // Ensure uniqueness (in rare cases of race conditions)
                do {
                    $appNo = $prefix . str_pad($counter, 4, '0', STR_PAD_LEFT);
                    $counter++;
                } while (Loan::where('application_no', $appNo)->exists());
            }

            // Handle Customer Photo
            $customerPhotoPath = null;
            if ($request->hasFile('customer_photo')) {
                $customerPhotoPath = $request->file('customer_photo')->store('loan_customer_photos', 'public');
            } elseif ($request->filled('customer_photo_captured')) {
                // Decode base64
                $imageData = $request->customer_photo_captured;
                $imageData = preg_replace('#^data:image/\w+;base64,#i', '', $imageData);
                $imageData = str_replace(' ', '+', $imageData);
                $imageBinary = base64_decode($imageData);
                
                if($imageBinary) {
                    $fileName = 'loan_cust_' . time() . '_' . uniqid() . '.png';
                    $customerPhotoPath = 'loan_customer_photos/' . $fileName;
                    Storage::disk('public')->put($customerPhotoPath, $imageBinary);
                }
            }

            // Create Loan Record
            $loan = Loan::create([
                'application_no' => $appNo,
                'loan_no' => $request->loan_no, // Manual Entry If Any
                'loan_date' => $request->loan_date,
                'gold_packet_id' => $packet->id,
                'customer_id' => $customer->id,
                'created_by_user_id' => Auth::id(),
                'branch_id' => Auth::user()->branch_id,
                'requested_amount' => $request->requested_amount,
                'scheme' => $request->scheme,
                'duration_months' => $request->duration_months,
                'interest_rate' => $request->interest_rate,
                'interest_payment_frequency' => $request->interest_payment_frequency,
                'purpose_of_loan' => $request->purpose_of_loan,
                'borrower_type' => $request->borrower_type,
                'locking_days' => $request->locking_days,
                'application_date' =>  $request->loan_date, //now(),
                'customer_photo_path' => $customerPhotoPath,
                'employee_id' => $request->employee_id,
                'renewal_old_loan_number' => $request->renewal_old_loan_number,
            ]);

            $message = $request->action === 'submit'
                ? 'Loan application submitted for approval.'
                : 'Loan application saved as draft.';

            return redirect()->route('admin.loans.show', $loan)
                ->with('success', $message);
        });
    }

    public function show(Loan $loan)
    {
        $loan->load(['customer', 'goldPacket.photos', 'creator', 'approver', 'branch']);
        
        $items = json_decode($loan->goldPacket->description, true);
        
        // Fetch scheme details for Step 2 logic
        $schemeDetails = \App\Models\GoldLoanScheme::where('scheme_name', $loan->scheme)
            ->with(['loanValueRates'])
            ->first();

        // Scheme Specific Rates (Map Grade to Rate for JS usage)
        // A=24K, B=22K, C=20K, D=18K
        $schemeRates = [];
        if($schemeDetails && $schemeDetails->loanValueRates) {
            foreach($schemeDetails->loanValueRates as $rate) {
                // Key by Grade directly (A, B, C, D)
                $schemeRates[$rate->grade] = $rate->rate_per_gram;
            }
        }
        
        // Ensure we have defaults if scheme rates are missing??
        // For now, trust the scheme data or view will handle 0.

        // Calculate Interest Days
        $totalDaysDue = 0;
        $totalDaysPaid = 0;
        $pendingDays = 0;

        if (in_array($loan->status, ['disbursed', 'closed', 'defaulted'])) {
            $startDate = $loan->loan_date ? \Carbon\Carbon::parse($loan->loan_date)->startOfDay() : now()->startOfDay();
            $today = now()->startOfDay();
            
            $totalDaysDue = $startDate->diffInDays($today);
            $totalDaysPaid = (int) $loan->interestPayments()->sum('days_paid');
            $pendingDays = max($totalDaysDue - $totalDaysPaid, 0);
        }

        return view('loans.show', compact('loan', 'items', 'schemeDetails', 'schemeRates', 'totalDaysDue', 'totalDaysPaid', 'pendingDays'));
    }

    // 5. Edit (only draft)
    public function edit(Loan $loan)
    {
        if ($loan->status !== 'draft' && $loan->status !== 'pending_approval') {
            return redirect()->route('admin.loans.show', $loan)
                ->with('error', 'Only draft or pending approval applications can be edited.');
        }

        $loan->load(['goldPacket.photos']); // Load photos
        $customers = Customer::where('loan_type', 'Secured')->get();
        $items = json_decode($loan->goldPacket->description, true);

        // Fetch dynamic gold rates
        $today = now()->format('Y-m-d');
        $goldRates = GoldRate::where('is_active', 1)
            ->where('rate_date', '<=', $today)
            ->whereIn('caret', [18, 20, 21, 22, 24])
            ->orderByDesc('rate_date')
            ->distinct()
            ->pluck('rate_per_gram', 'caret')
            ->toArray();

        $schemes = \App\Models\GoldLoanScheme::where('is_active', 1)->get();
        $employees = \App\Models\User::where('role', 'employee')->where('status', 'active')->orderBy('name')->get();

        return view('loans.edit', compact('loan', 'customers', 'items', 'goldRates', 'schemes', 'employees'));
    }

    // 6. Update (similar to store, but update existing packet)
    public function update(Request $request, Loan $loan)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'employee_id' => 'required|exists:users,id',
            'application_no' => [
                'nullable',
                'string',
                'max:50',
                'unique:loans,application_no,' . $loan->id
            ],
            'loan_no' => [
                'required',
                'string',
                'max:50',
                'unique:loans,loan_no,' . $loan->id
            ],
            'loan_date' => 'required|date',
            'scheme' => 'required|string|max:255',
            'duration_months' => 'required|integer|min:1|max:36',
            'interest_rate' => 'required|numeric|min:0|max:30',
            'requested_amount' => 'required|numeric|min:100',
            'interest_payment_frequency' => 'required|string',
            'purpose_of_loan' => 'required|string|max:255',
            'borrower_type' => 'required|string|max:50',
            'locking_days' => 'required|integer|min:0',
            'items' => 'required|array|min:1',
            'items.*.ornament' => 'required|string',
            'items.*.count' => 'required|integer|min:1',
            'items.*.gross_weight' => 'required|numeric|min:0.001',
            // 'items.*.carat' => 'required|in:18,22,24',
            // 'items.*.stone_deduction' => 'nullable|numeric|min:0',
            // 'items.*.impurity' => 'nullable|numeric|min:0',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg|max:5120',
            'customer_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'customer_photo_captured' => 'nullable|string',
        ], [
            'customer_photo_captured' => 'nullable|string',
        ], [
            'application_no.unique' => 'This Application Number already exists.',
            'loan_no.unique' => 'This Loan Number already exists.',
        ]);

        return DB::transaction(function () use ($request, $loan) {

            $customer = Customer::findOrFail($request->customer_id);

            /** ---------------------------
             * Recalculate Gold Items
             * --------------------------- */
            $items = $request->items;
            $totalGross = 0;
            $totalNet = 0;
            $totalValuation = 0;

            foreach ($items as &$item) {
                $gross = (float) $item['gross_weight'];
                $stone = (float) ($item['stone_deduction'] ?? 0);
                $impurity = (float) ($item['impurity'] ?? 0);
                $net = $gross - $stone - $impurity;

                $carat = $item['carat'] ?? 22;
                $spg = $carat == 24 ? 7600 : ($carat == 22 ? 6600 : 5800);

                $item['net_weight'] = $net;
                $item['spg'] = $spg;
                $item['valuation'] = $net * $spg;
                $item['carat'] = $carat;

                $totalGross += $gross;
                $totalNet += $net;
                $totalValuation += $item['valuation'];
            }

            /** ---------------------------
             * Update Gold Packet
             * --------------------------- */
            $packet = $loan->goldPacket;

            $packet->update([
                'customer_id' => $customer->id,
                'gross_weight' => $totalGross,
                'net_weight' => $totalNet,
                'no_of_items' => count($items),
                'description' => json_encode($items),
                'valuation_amount' => $totalValuation,
                'branch_id' => Auth::user()->branch_id,
            ]);

            /** ---------------------------
             * Save New Photos (append)
             * --------------------------- */
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $file) {
                    $path = $file->store('gold_photos', 'public');

                    GoldItemPhoto::create([
                        'gold_packet_id' => $packet->id,
                        'file_path' => $path,
                        'description' => 'Updated Photo',
                    ]);
                }
            }

            /** ---------------------------
             * Application Number Handling
             * --------------------------- */
            if (!empty($request->application_no)) {
                $appNo = trim($request->application_no);
            } else {
            }

             // Handle Customer Photo Update
             $customerPhotoPath = $loan->customer_photo_path; 
             if ($request->hasFile('customer_photo')) {
                 $customerPhotoPath = $request->file('customer_photo')->store('loan_customer_photos', 'public');
             } elseif ($request->filled('customer_photo_captured')) {
                 $imageData = $request->customer_photo_captured;
                 $imageData = preg_replace('#^data:image/\w+;base64,#i', '', $imageData);
                 $imageData = str_replace(' ', '+', $imageData);
                 $imageBinary = base64_decode($imageData);
                 
                 if($imageBinary) {
                     $fileName = 'loan_cust_' . time() . '_' . uniqid() . '.png';
                     $customerPhotoPath = 'loan_customer_photos/' . $fileName;
                     Storage::disk('public')->put($customerPhotoPath, $imageBinary);
                 }
             }

            /** ---------------------------
             * Update Loan
             * --------------------------- */
            $loan->update([
                'application_no' => $appNo,
                'loan_no' => $request->loan_no,
                'loan_date' => $request->loan_date,
                'customer_id' => $customer->id,
                'requested_amount' => $request->requested_amount,
                'scheme' => $request->scheme,
                'duration_months' => $request->duration_months,
                'interest_rate' => $request->interest_rate,
                'interest_payment_frequency' => $request->interest_payment_frequency,
                'purpose_of_loan' => $request->purpose_of_loan,
                'borrower_type' => $request->borrower_type,
                'locking_days' => $request->locking_days,
                'status' => $request->action === 'submit'
                    ? 'pending_approval'
                    : 'draft',
                'customer_photo_path' => $customerPhotoPath,
                'employee_id' => $request->employee_id,
                'renewal_old_loan_number' => $request->renewal_old_loan_number,
            ]);

            $message = $request->action === 'submit'
                ? 'Loan application updated and submitted for approval.'
                : 'Loan application updated successfully.';

            return redirect()
                ->route('admin.loans.show', $loan)
                ->with('success', $message);
        });
    }


    // 7. Submit for Approval
    public function submit(Loan $loan)
    {
        if ($loan->status !== 'draft') {
            return back()->with('error', 'Only draft applications can be submitted.');
        }

        $loan->update(['status' => 'pending_approval']);

        return back()->with('success', 'Application submitted for approval successfully.');
    }

    // 8. Approve
    public function approve(Loan $loan)
    {
        if ($loan->status !== 'pending_approval') {
            return back()->with('error', 'Only pending applications can be approved.');
        }

        $loan->update([
            'status' => 'approved',
            'approved_by_user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Loan application approved successfully.');
    }

    // 9. Reject
    public function reject(Request $request, Loan $loan)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000'
        ]);

        if ($loan->status !== 'pending_approval') {
            return back()->with('error', 'Only pending applications can be rejected.');
        }

        $loan->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Loan application rejected.');
    }

    // 10. Disburse Loan (Final Step)
    public function disburse(Loan $loan)
    {
        if ($loan->status !== 'approved') {
            return back()->with('error', 'Only approved applications can be disbursed.');
        }

        return DB::transaction(function () use ($loan) {
            
            // Generate Loan No only if not already set (e.g. manually entered)
            $loanNo = $loan->loan_no;
            if (!$loanNo) {
                $loanNo = 'LNRB' . now()->format('Ymd') . str_pad(Loan::whereNotNull('loan_no')->count() + 1, 4, '0', STR_PAD_LEFT);
            }

            // Generate PDFs
            $receiptPath = $this->generateReceiptPdf($loan);
            $promissoryPath = $this->generatePromissoryPdf($loan);

            // Update loan record
            $loan->update([
                'loan_no' => $loanNo,
                'loan_amount' => $loan->requested_amount, // or allow override
                'loan_date' => $loan->loan_date ?? now(),
                'status' => 'disbursed',
                'receipt_pdf_path' => $receiptPath,
                'branch_signatory_name' => Auth::user()->name,
            ]);

            return back()->with('success', 'Loan disbursed successfully! Receipt & Promissory Note generated.');
        });
    }

    // 11. Complete Step 2 (Sanction & Payment)
    public function completeStep2(Request $request, Loan $loan)
    {
       
        $request->validate([
            'loan_amount' => 'required|numeric|min:0',

            'items' => 'required|array|min:1',
            'items.*.ornament' => 'required|string',
            'items.*.count' => 'required|integer|min:1',
            'items.*.gross_weight' => 'required|numeric|min:0.001',
            'items.*.stone_deduction' => 'nullable|numeric|min:0',
            'items.*.impurity' => 'nullable|numeric|min:0',
            'items.*.carat' => 'required',

            'payment_cash' => 'nullable|numeric|min:0|required_without:payment_bank',
            'payment_bank' => 'nullable|numeric|min:0|required_without:payment_cash',
            'payment_others' => 'nullable|numeric|min:0',

            'processing_fee' => 'nullable|numeric|min:0',
            'pf_payment_status' => 'required|in:0,1',

            'payment_bank_name' => 'nullable|required_if:payment_bank,gt:0|string',
            'payment_transaction_ref' => 'nullable|string',
        ]);

        $sanctionAmount = (float) $request->loan_amount;
        $cash = (float) ($request->payment_cash ?? 0);
        $bank = (float) ($request->payment_bank ?? 0);
        $others = (float) ($request->payment_others ?? 0);

        $totalDisbursement = $cash + $bank + $others;

        if ($sanctionAmount != $totalDisbursement) {
            return back()
                ->withErrors([
                    'loan_amount' => 'Sanction amount must be equal to total disbursement (Cash + Bank + Others).'
                ])
                ->withInput();
        }

        if ($loan->status !== 'pending_approval' && $loan->status !== 'draft') {
            return back()->with('error', 'Loan must be in draft or pending approval state to complete Step 2.');
        }

        return DB::transaction(function () use ($request, $loan) {

            $items = $request->items;
            $totalGross = 0;
            $totalNet = 0;
            $totalValuation = 0;

            foreach ($items as &$item) {

                $gross = (float) $item['gross_weight'];
                $stone = (float) ($item['stone_deduction'] ?? 0);
                $impurity = (float) ($item['impurity'] ?? 0);

                $net = $gross - $stone - $impurity;

                $item['net_weight'] = $net;

                $carat = $item['carat'] ?? 22;

                $spg = $carat == 24 ? 7600 : ($carat == 22 ? 6600 : 5800);

                if (!isset($item['valuation'])) {
                    $item['spg'] = $spg;
                    $item['valuation'] = $net * $spg;
                }

                $totalGross += $gross;
                $totalNet += $net;
                $totalValuation += (float) $item['valuation'];
            }

            $loan->goldPacket->update([
                'gross_weight' => $totalGross,
                'net_weight' => $totalNet,
                'no_of_items' => count($items),
                'description' => json_encode($items),
                'valuation_amount' => $totalValuation,
            ]);
            if ($totalValuation < $loan->requested_amount) {
                return back()
                    ->withErrors([
                        'loan_amount' => 'Cannot sanction loan. Total gold valuation (₹' .
                            number_format($totalValuation, 2) .
                            ') is less than the requested amount (₹' .
                            number_format($loan->requested_amount, 2) .
                            ').'
                    ])
                    ->withInput();
            }

            if (!$loan->loan_no) {

                $loanNo = 'LNRB' . now()->format('Ymd') .
                    str_pad(
                        Loan::whereNotNull('loan_no')->count() + 1,
                        4,
                        '0',
                        STR_PAD_LEFT
                    );

                $loan->loan_no = $loanNo;
            }

            $loan->update([
                'loan_amount' => $request->loan_amount,

                'payment_cash' => $request->payment_cash ?? 0,
                'payment_bank' => $request->payment_bank ?? 0,
                'payment_others' => $request->payment_others ?? 0,

                'processing_fee' => $request->processing_fee ?? 0,
                'pf_payment_status' => $request->pf_payment_status,

                'payment_bank_name' => $request->payment_bank_name,
                'payment_transaction_ref' => $request->payment_transaction_ref,

                'status' => 'disbursed',

                'branch_signatory_name' => Auth::user()->name,
                'approved_by_user_id' => Auth::id(),
            ]);

            return back()
                ->with('success', 'Loan sanctioned and disbursed successfully! Receipt is ready.')
                ->with('print_receipt', true);
        });
    }

    
    // PDF Generators
    public function printReceipt(Loan $loan, Request $request)
    {
        $type = $request->query('type', 'borrower');
        $loan->load(['customer', 'goldPacket', 'branch']);
        $items = json_decode($loan->goldPacket->description, true) ?? [];
       // dd($loan);
        $scheme = \App\Models\GoldLoanScheme::where('scheme_name', $loan->scheme)
            ->with('interestSlabs')
            ->first();
        $copyType = $type;
       
        if ($type === 'branch') {
            // Branch Copy includes both Receipt and Promissory Note
            $pdf = Pdf::loadView('pdf.branch_copy', compact('loan', 'items', 'scheme', 'copyType'));
           
        } else {
            // Borrower Copy only includes Receipt
            $pdf = Pdf::loadView('pdf.receipt', compact('loan', 'items', 'scheme', 'copyType'));
        }

        return $pdf->stream('receipt_' . $loan->loan_no . '.pdf');
    }

    
}
