<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerKycDocument;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Branch;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\CustomerNominee;
use App\Models\CustomerBank;
use App\Models\CustomerAddress;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index()
    {
        return view('customers.index');
    }

    public function datatable()
    {
        $customers = Customer::with('branch')->select([
            'id',
            'kyc_id',
            'kyc_date',
            'name',
            'mobile_number',
            'aadhaar_number',
            'pan_number',
            'branch_id',
            'created_at'
        ])->orderBy('id', 'DESC');

        return DataTables::of($customers)
            ->addIndexColumn()

            ->editColumn('created_at', function ($row) {
                return $row->created_at
                    ? $row->created_at->format('d-m-Y')
                    : '-';
            })
            ->editColumn('kyc_date', function ($row) {
                return $row->kyc_date ? \Carbon\Carbon::parse($row->kyc_date)->format('d-m-Y') : '-';
            })

            ->addColumn('branch', function ($row) {
                return $row->branch->name ?? 'N/A';
            })

            ->addColumn('action', function ($row) {
                $editUrl   = route('admin.customers.edit', $row->id);
                $showUrl   = route('admin.customers.show', $row->id);
                $printUrl  = route('admin.customers.print-kyc', $row->id);
                return '
                    <a href="' . $editUrl . '" class="btn btn-sm btn-success" title="Edit">
                        <i class="fa fa-edit"></i>
                    </a>

                    <a href="' . $showUrl . '" class="btn btn-sm btn-warning" title="View">
                        <i class="fa fa-eye"></i>
                    </a>

                    <a href="' . $printUrl . '" target="_blank" class="btn btn-sm btn-info" title="Print KYC">
                        <i class="fa fa-print"></i>
                    </a>

                    <button type="button"
                        class="btn btn-sm btn-danger delete-customer"
                        data-id="' . $row->id . '"
                        data-name="' . e($row->name) . '"
                        title="Delete">
                        <i class="fa fa-trash"></i>
                    </button>
                ';
            })

            ->rawColumns(['action'])
            ->make(true);
    }

    public function create()
    {
        $lastCustomer = Customer::select('kyc_id')
            ->where('kyc_id', 'like', 'CDRN-%')
            ->orderBy('id', 'DESC')
            ->first();
        // dd(substr($lastCustomer->kyc_id, 5));
        $nextNumber = 1;
        if ($lastCustomer) {
            $lastNumber = (int) substr($lastCustomer->kyc_id, 5); // extract number after CDRN-
            $nextNumber = $lastNumber + 1;
        }

        $kycId = 'CDRN-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
        return view('customers.create', compact('kycId'));
    }

    public function store(Request $request)
    {
        // dd($request->kyc_id);
        // Validation rules based on your form
        $validated = $request->validate([
            // General Details
            'kyc_id'                => 'required|unique:customers,kyc_id',
            'kyc_date'              => 'required|date',
            'name'                  => 'required|string|max:255',
            'father_husband_name'   => 'nullable|string|max:255',
            'mobile_number'         => 'required|digits:10|unique:customers,mobile_number',
            'email'                 => 'nullable|email|max:255|unique:customers,email',
            'pan_number'            => 'required|string|size:10|unique:customers,pan_number',
            'aadhaar_number'        => 'required|digits:12|unique:customers,aadhaar_number',
            'date_of_birth'         => 'nullable|date',
            'age'                   => 'nullable|integer|min:18|max:100',
            'marital_status'        => 'nullable|in:married,unmarried,other',
            'education'             => 'nullable|string|max:255',
            'gender'                => 'required|in:Male,Female,Other',
            'religions'             => 'nullable|string|max:255',
            'residential_status'    => 'nullable|string|max:255',
            'residential_since'     => 'nullable|string|max:255',
            'residential_address'   => 'required|string',
            'permanent_address'     => 'nullable|string',
            'loan_type'             => 'required|in:Secured,Unsecured',
            'is_signed_document'    => 'required',

            // Nominee Details
            'nominee_name'          => 'required|string|max:255',
            'nominee_relationship'  => 'required|string|max:255',
            'nominee_mobile'        => 'required|digits:10',
            'nominee_dob'           => 'nullable|date',

            // Reference Details
            'reference1_name'       => 'nullable|string|max:255',
            'reference1_contact'    => 'nullable|digits:10',
            'reference2_name'       => 'nullable|string|max:255',
            'reference2_contact'    => 'nullable|digits:10',

            // Bank Details
            'customer_name'         => 'required|string|max:255',
            'bank_name'             => 'required|string|max:255',
            'bank_account_no'       => 'required|string|max:100',
            'bank_ifsc'             => 'required|string',
            'bank_branch'           => 'required|string|max:255',
            'bank_address'          => 'nullable|string|max:100',

            // Files
            'customer_photo'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'customer_photo_captured'   => 'nullable|string',
            'documents.pan_card'        => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'documents.aadhaar_card'    => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'documents.light_bill'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'documents.gas_bill'        => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'documents.rent_agreement'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'documents.account_detail_xerox' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'documents.other'           => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Custom validation for photo
        if (!$request->hasFile('customer_photo') && !$request->filled('customer_photo_captured')) {
            return redirect()->back()->withInput()->withErrors(['customer_photo' => 'The customer photo field is required.']);
        }

        DB::beginTransaction();

        try {
            // Create main customer record
            $customer = Customer::create([
                'kyc_id'              => $request->kyc_id,
                'kyc_date'            => $request->kyc_date,
                'loan_type'           => $request->loan_type,
                'name'                => $request->name,
                'father_husband_name' => $request->father_husband_name,
                'date_of_birth'       => $request->date_of_birth,
                'age'                 => $request->age,
                'gender'              => $request->gender,
                'marital_status'      => $request->marital_status,
                'education'           => $request->education,
                'religions'           => $request->religions,
                'residential_status'  => $request->residential_status,
                'residential_since'   => $request->residential_since,
                'mobile_number'       => $request->mobile_number,
                'email'               => $request->email,
                'aadhaar_number'      => $request->aadhaar_number,
                'pan_number'          => strtoupper($request->pan_number),
                'reference1_name'     => $request->reference1_name,
                'reference1_contact'  => $request->reference1_contact,
                'reference2_name'     => $request->reference2_name,
                'reference2_contact'  => $request->reference2_contact,
                'branch_id'           => Auth::user()->branch_id ?? 1,
                'created_by_user_id'  => Auth::id(),
                'is_signed_document'  => $request->is_signed_document
            ]);

            // Upload and save customer photo
            if ($request->hasFile('customer_photo')) {
                $photoPath = $request->file('customer_photo')->store('customers/photos', 'public');
                $customer->update(['customer_photo_path' => $photoPath]);
            } elseif ($request->filled('customer_photo_captured')) {
                $imageData = $request->customer_photo_captured;
                $imageData = str_replace('data:image/png;base64,', '', $imageData);
                $imageData = str_replace(' ', '+', $imageData);
                $imageBinary = base64_decode($imageData);
                
                $fileName = 'captured_' . time() . '_' . uniqid() . '.png';
                $photoPath = 'customers/photos/' . $fileName;
                Storage::disk('public')->put($photoPath, $imageBinary);
                $customer->update(['customer_photo_path' => $photoPath]);
            }

            // Save Addresses (using separate table)
            if ($request->filled('residential_address')) {
                CustomerAddress::create([
                    'customer_id'       => $customer->id,
                    'address_type'      => 'correspondence', // or 'residential' if you prefer
                    'address'           => $request->residential_address,
                    'is_current'        => 1,
                    'effective_from'    => now()->format('Y-m-d'),
                    'changed_by_user_id' => Auth::id(),
                ]);
            }

            if ($request->filled('permanent_address')) {
                CustomerAddress::create([
                    'customer_id'       => $customer->id,
                    'address_type'      => 'permanent',
                    'address'           => $request->permanent_address,
                    'is_current'        => 1,
                    'effective_from'    => now()->format('Y-m-d'),
                    'changed_by_user_id' => Auth::id(),
                ]);
            }

            // Save Nominee
            if ($request->filled('nominee_name')) {
                CustomerNominee::create([
                    'customer_id'       => $customer->id,
                    'nominee_name'      => $request->nominee_name,
                    'relationship'      => $request->nominee_relationship,
                    'age'               => $request->nominee_dob ? now()->diffInYears($request->nominee_dob) : null,
                    'nominee_dob'       => $request->nominee_dob ? : null,
                    'mobile'            => $request->nominee_mobile,
                    'is_current'        => 1,
                    'effective_from'    => now()->format('Y-m-d'),
                    'changed_by_user_id' => Auth::id(),
                ]);
            }

            // Save Bank Details
            if ($request->filled('bank_name')) {
                CustomerBank::create([
                    'customer_id'       => $customer->id,
                    'customer_name'     => $request->customer_name,
                    'bank_name'         => $request->bank_name,
                    'account_no'        => $request->bank_account_no,
                    'ifsc_code'         => strtoupper($request->bank_ifsc),
                    'branch'            => $request->bank_branch,
                    'is_current'        => 1,
                    'effective_from'    => now()->format('Y-m-d'),
                    'changed_by_user_id' => Auth::id(),
                ]);
            }

            // Save KYC Documents
            $docTypes = [
                'pan_card'          => 'pan_card',
                'aadhaar_card'      => 'aadhaar_card',
                'light_bill'        => 'light_bill',
                'gas_bill'          => 'gas_bill',
                'rent_agreement'    => 'rent_agreement',
                'account_detail_xerox' => 'account_detail_xerox',
                'other'             => 'other',
            ];

            foreach ($docTypes as $inputKey => $docType) {
                if ($request->hasFile("documents.{$inputKey}")) {
                    $file = $request->file("documents.{$inputKey}");
                    $fileName = time() . '_' . $inputKey . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('customers/documents/' . $customer->id, $fileName, 'public');

                    CustomerKycDocument::create([
                        'customer_id'        => $customer->id,
                        'document_type'      => $docType,
                        'file_path'          => $path,
                        'file_name'          => $file->getClientOriginalName(),
                        'uploaded_by_user_id' => Auth::id(),
                        'verified'           => 0,
                        'created_at'         => now(),
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.customers.index')
                ->with('success', 'Customer KYC created successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Customer creation failed: ' . $e->getMessage());

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to create customer. Please try again.');
        }
    }
    public function edit(Customer $customer)
    {
        $nominee = $customer->nominees()->where('is_current', 1)->first();
        $bank = $customer->banks()->where('is_current', 1)->first();
        $documents = $customer->kycDocuments()
            ->where('is_current', 1)
            ->pluck('file_path', 'document_type')
            ->toArray();
        $kycId = $customer->kyc_id;

        return view('customers.edit', compact('customer', 'nominee', 'bank', 'documents', 'kycId'));
    }

    public function update(Request $request, Customer $customer)
    {
        //dd($request->all());
        $validated = $request->validate([
            // General
            'kyc_id'                => 'required|unique:customers,kyc_id,' . $customer->id,
            'kyc_date'              => 'nullable|date',
            'name'                  => 'required|string|max:255',
            'father_husband_name'   => 'nullable|string|max:255',
            'mobile_number'         => 'required|digits:10|unique:customers,mobile_number,' . $customer->id,
            'email'                 => 'nullable|email|max:255|unique:customers,email,' . $customer->id,
            'pan_number'            => 'required|string|size:10|unique:customers,pan_number,' . $customer->id,
            'aadhaar_number'        => 'required|digits:12|unique:customers,aadhaar_number,' . $customer->id,
            'date_of_birth'         => 'nullable|date',
            'age'                   => 'nullable|integer|min:18|max:120',
            'marital_status'        => 'nullable|in:married,unmarried,other',
            'gender'                => 'required|in:Male,Female,Other',
            'education'             => 'nullable|string|max:255',
            'religions'             => 'nullable|string|max:255',
            'residential_status'    => 'nullable|in:own,rented,parental,other',
            'residential_since'     => 'nullable|string|max:255',
            'loan_type'             => 'required|in:Secured,Unsecured',
            'is_signed_document'    => 'required',

            // Addresses
            'residential_address'   => 'nullable|string',
            'permanent_address'     => 'nullable|string',

            // Nominee
            'nominee_name'          => 'required|string|max:255',
            'nominee_relationship'  => 'required|string|max:255',
            'nominee_mobile'        => 'required|digits:10',
            'nominee_dob'           => 'nullable|date',

            // References
            'reference1_name'       => 'nullable|string|max:255',
            'reference1_contact'    => 'nullable|digits:10',
            'reference2_name'       => 'nullable|string|max:255',
            'reference2_contact'    => 'nullable|digits:10',

            // Bank
            'customer_name'         => 'required|string|max:255',
            'bank_name'             => 'required|string|max:255',
            'bank_account_no'       => 'required|string|max:100',
            'bank_ifsc'             => 'required|string',
            'bank_branch'           => 'required|string|max:255',

            // Files
            'customer_photo'        =>  [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg',
                'max:2048',
                // $customer->customer_photo_path ? 'sometimes' : 'required'
            ],
            'customer_photo_captured' => 'nullable|string',
            'documents.pan_card'    =>  [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
                $customer->kycDocuments()->where('document_type', 'pan_card')->where('is_current', 1)->exists() ? 'sometimes' : 'required',
            ],
            'documents.aadhaar_card' =>  [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
                $customer->kycDocuments()->where('document_type', 'aadhaar_card')->where('is_current', 1)->exists() ? 'sometimes' : 'required',
            ],
            'documents.light_bill'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'documents.gas_bill'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'documents.rent_agreement' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'documents.other'       => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',

        ]);

        // Custom validation for photo if not already exists
        if (!$customer->customer_photo_path && !$request->hasFile('customer_photo') && !$request->filled('customer_photo_captured')) {
            return redirect()->back()->withInput()->withErrors(['customer_photo' => 'The customer photo field is required.']);
        }

        DB::beginTransaction();

        try {
            // Update main customer record
            $customer->update([
                'kyc_id'              => $request->kyc_id,
                'kyc_date'            => $request->kyc_date,
                'name'                => $request->name,
                'father_husband_name' => $request->father_husband_name,
                'date_of_birth'       => $request->date_of_birth,
                'age'                 => $request->age,
                'marital_status'      => $request->marital_status,
                'gender'              => $request->gender,
                'education'           => $request->education,
                'religions'           => $request->religions,
                'residential_status'  => $request->residential_status,
                'residential_since'   => $request->residential_since,
                'mobile_number'       => $request->mobile_number,
                'email'               => $request->email,
                'pan_number'          => strtoupper($request->pan_number),
                'aadhaar_number'      => $request->aadhaar_number,
                'loan_type'           => $request->loan_type,
                'reference1_name'     => $request->reference1_name,
                'reference1_contact'  => $request->reference1_contact,
                'reference2_name'     => $request->reference2_name,
                'reference2_contact'  => $request->reference2_contact,
                'is_signed_document'  => $request->is_signed_document
            ]);

            // Update customer photo
            if ($request->hasFile('customer_photo')) {
                if ($customer->customer_photo_path && Storage::disk('public')->exists($customer->customer_photo_path)) {
                    Storage::disk('public')->delete($customer->customer_photo_path);
                }
                $photoPath = $request->file('customer_photo')->store('customers/photos', 'public');
                $customer->update(['customer_photo_path' => $photoPath]);
            } elseif ($request->filled('customer_photo_captured')) {
                if ($customer->customer_photo_path && Storage::disk('public')->exists($customer->customer_photo_path)) {
                    Storage::disk('public')->delete($customer->customer_photo_path);
                }
                $imageData = $request->customer_photo_captured;
                $imageData = str_replace('data:image/png;base64,', '', $imageData);
                $imageData = str_replace(' ', '+', $imageData);
                $imageBinary = base64_decode($imageData);
                
                $fileName = 'captured_' . time() . '_' . uniqid() . '.png';
                $photoPath = 'customers/photos/' . $fileName;
                Storage::disk('public')->put($photoPath, $imageBinary);
                $customer->update(['customer_photo_path' => $photoPath]);
            }

            // === 3. Update Residential Address - Only if changed ===
            $currentResidential = $customer->addresses()
                ->where('address_type', 'correspondence')
                ->where('is_current', 1)
                ->first();

            if (
                $request->filled('residential_address') &&
                (!$currentResidential || $currentResidential->address !== $request->residential_address)
            ) {

                // Mark old as inactive
                $customer->addresses()->where('address_type', 'correspondence')->update(['is_current' => 0]);

                // Create new
                CustomerAddress::create([
                    'customer_id'        => $customer->id,
                    'address_type'       => 'correspondence',
                    'address'            => $request->residential_address,
                    'is_current'         => 1,
                    'effective_from'     => now()->format('Y-m-d'),
                    'changed_by_user_id' => Auth::id(),
                ]);
            }

            // === 4. Update Permanent Address - Only if changed ===
            $currentPermanent = $customer->addresses()
                ->where('address_type', 'permanent')
                ->where('is_current', 1)
                ->first();

            if (
                $request->filled('permanent_address') &&
                (!$currentPermanent || $currentPermanent->address !== $request->permanent_address)
            ) {

                $customer->addresses()->where('address_type', 'permanent')->update(['is_current' => 0]);

                CustomerAddress::create([
                    'customer_id'        => $customer->id,
                    'address_type'       => 'permanent',
                    'address'            => $request->permanent_address,
                    'is_current'         => 1,
                    'effective_from'     => now()->format('Y-m-d'),
                    'changed_by_user_id' => Auth::id(),
                ]);
            }

            // === 5. Update Nominee - Only if any field changed ===
            $currentNominee = $customer->nominees()->where('is_current', 1)->first();

            $nomineeChanged = $request->filled('nominee_name') && (
                !$currentNominee ||
                $currentNominee->nominee_name !== $request->nominee_name ||
                $currentNominee->relationship !== $request->nominee_relationship ||
                $currentNominee->mobile !== $request->nominee_mobile ||
                ($request->nominee_dob &&
                    $currentNominee->age &&
                    now()->diffInYears($request->nominee_dob) !== $currentNominee->age)
            );

            if ($nomineeChanged) {
                $customer->nominees()->update(['is_current' => 0]);

                $nomineeAge = $request->nominee_dob
                    ? now()->diffInYears($request->nominee_dob)
                    : null;

                CustomerNominee::create([
                    'customer_id'        => $customer->id,
                    'nominee_name'       => $request->nominee_name,
                    'relationship'       => $request->nominee_relationship,
                    'age'                => $nomineeAge,
                    'nominee_dob'       => $request->nominee_dob ? : null,
                    'mobile'             => $request->nominee_mobile,
                    'is_current'         => 1,
                    'effective_from'     => now()->format('Y-m-d'),
                    'changed_by_user_id' => Auth::id(),
                ]);
            }

            // === 6. Update Bank Details - Only if changed ===
            $currentBank = $customer->banks()->where('is_current', 1)->first();

            $bankChanged = $request->filled('bank_name') && (
                !$currentBank ||
                $currentBank->bank_name !== $request->bank_name ||
                $currentBank->account_no !== $request->bank_account_no ||
                $currentBank->ifsc_code !== strtoupper($request->bank_ifsc) ||
                $currentBank->branch !== $request->bank_branch
            );

            if ($bankChanged) {
                $customer->banks()->update(['is_current' => 0]);

                CustomerBank::create([
                    'customer_id'        => $customer->id,
                    'customer_name'      => $request->customer_name,
                    'bank_name'          => $request->bank_name,
                    'account_no'         => $request->bank_account_no,
                    'ifsc_code'          => strtoupper($request->bank_ifsc),
                    'branch'             => $request->bank_branch,
                    'is_current'         => 1,
                    'effective_from'     => now()->format('Y-m-d'),
                    'changed_by_user_id' => Auth::id(),
                ]);
            }

            // === 7. Handle Document Uploads (Only new files) ===
            $docTypes = [
                'pan_card'          => 'pan_card',
                'aadhaar_card'      => 'aadhaar_card',
                'light_bill'        => 'light_bill',
                'gas_bill'          => 'gas_bill',
                'rent_agreement'    => 'rent_agreement',
                'account_detail_xerox' => 'account_detail_xerox',
                'other'             => 'other',
            ];

            foreach ($docTypes as $inputKey => $docType) {
                if ($request->hasFile("documents.{$inputKey}")) {
                    // Mark old version as inactive
                    $customer->kycDocuments()
                        ->where('document_type', $docType)
                        ->where('is_current', 1)
                        ->update(['is_current' => 0]);

                    $file = $request->file("documents.{$inputKey}");
                    $fileName = time() . "_{$inputKey}_" . $file->getClientOriginalName();
                    $path = $file->storeAs("customers/documents/{$customer->id}", $fileName, 'public');

                    CustomerKycDocument::create([
                        'customer_id'         => $customer->id,
                        'document_type'       => $docType,
                        'file_path'           => $path,
                        'file_name'           => $file->getClientOriginalName(),
                        'uploaded_by_user_id' => Auth::id(),
                        'verified'            => 0,
                        'is_current'          => 1,
                        'version'             => $customer->kycDocuments()->where('document_type', $docType)->max('version') + 1 ?? 1,
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('admin.customers.index')
                ->with('success', "Customer KYC updated successfully! KYC ID: {$customer->kyc_id}");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Customer update failed: ' . $e->getMessage());

            return back()
                ->withInput()
                ->with('error', 'Failed to update customer. Please try again.');
        }
    }

    public function show(Customer $customer)
    {
        $details = $customer->kyc_details;

        return view('customers.show', compact('customer', 'details'));
    }

    public function destroy(Customer $customer)
    {
        //dd($customer);
        try {
            DB::beginTransaction();

            // Delete photo
            if ($customer->customer_photo_path && Storage::disk('public')->exists($customer->customer_photo_path)) {
                Storage::disk('public')->delete($customer->customer_photo_path);
            }

            // Delete all KYC documents
            foreach ($customer->kycDocuments as $doc) {
                if ($doc->file_path && Storage::disk('public')->exists($doc->file_path)) {
                    Storage::disk('public')->delete($doc->file_path);
                }
            }

            $customer->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Customer deleted successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete customer.'
            ], 500);
        }
    }

    public function printKyc(Customer $customer)
    {
        $customer->load(['branch', 'addresses', 'nominees', 'banks', 'kycDocuments']);
        
        $details = $customer->kyc_details;
        $address = $customer->addresses()->where('is_current', 1)->where('address_type', 'correspondence')->first();
        $permAddress = $customer->addresses()->where('is_current', 1)->where('address_type', 'permanent')->first();
        $nominee = $customer->nominees()->where('is_current', 1)->first();
        $bank = $customer->banks()->where('is_current', 1)->first();

        // Calculate document status for the YES/NO checkboxes
        $docStatus = $customer->kycDocuments()->where('is_current', 1)->pluck('document_type')->flip()->toArray();

        // Generate the main KYC PDF
        $pdf = Pdf::loadView('pdf.customer_kyc', compact('customer', 'details', 'address', 'permAddress', 'nominee', 'bank', 'docStatus'));
        
        // Get PDF documents that need to be merged
        $pdfDocuments = $customer->kycDocuments()
            ->where('is_current', 1)
            ->get()
            ->filter(function($doc) {
                $filePath = public_path('storage/' . $doc->file_path);
                if(file_exists($filePath)) {
                    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                    return $ext === 'pdf';
                }
                return false;
            });

        if($pdfDocuments->count() > 0) {
            $tempMainPdf = storage_path('app/temp_kyc_main_' . $customer->id . '.pdf');
            $pdf->save($tempMainPdf);

            $fpdi = new \setasign\Fpdi\Fpdi();
            
            $a4Width = 210;
            $a4Height = 297;

            $pageCount = $fpdi->setSourceFile($tempMainPdf);
            for ($i = 1; $i <= $pageCount; $i++) {
                $template = $fpdi->importPage($i);
                $size = $fpdi->getTemplateSize($template);
                
                $fpdi->AddPage('P', 'A4');
                
                $scaleX = $a4Width / $size['width'];
                $scaleY = $a4Height / $size['height'];
                $scale = min($scaleX, $scaleY);
                
                $x = ($a4Width - ($size['width'] * $scale)) / 2;
                $y = ($a4Height - ($size['height'] * $scale)) / 2;
                
                $fpdi->useTemplate($template, $x, $y, $size['width'] * $scale, $size['height'] * $scale);
            }

            foreach($pdfDocuments as $doc) {
                $filePath = public_path('storage/' . $doc->file_path);
                try {
                    $pageCount = $fpdi->setSourceFile($filePath);
                    for ($i = 1; $i <= $pageCount; $i++) {
                        $template = $fpdi->importPage($i);
                        $size = $fpdi->getTemplateSize($template);
                        
                        $fpdi->AddPage('P', 'A4');
                        
                        $scaleX = $a4Width / $size['width'];
                        $scaleY = $a4Height / $size['height'];
                        $scale = min($scaleX, $scaleY);
                        
                        $x = ($a4Width - ($size['width'] * $scale)) / 2;
                        $y = ($a4Height - ($size['height'] * $scale)) / 2;
                        
                        $fpdi->useTemplate($template, $x, $y, $size['width'] * $scale, $size['height'] * $scale);
                    }
                } catch (\Exception $e) {
                    Log::error('Failed to merge PDF: ' . $doc->file_path . ' - ' . $e->getMessage());
                }
            }

            $mergedPdfContent = $fpdi->Output('S');
            
            if(file_exists($tempMainPdf)) {
                unlink($tempMainPdf);
            }

            return response($mergedPdfContent)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="kyc_' . $customer->kyc_id . '.pdf"');
        }

        return $pdf->stream('kyc_' . $customer->kyc_id . '.pdf');
    }

    public function deleteDocument(Customer $customer, $documentType)
    {
        try {
            // Find the document
            $document = $customer->kycDocuments()
                ->where('document_type', $documentType)
                ->where('is_current', 1)
                ->first();

            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found.'
                ], 404);
            }

            // Mark document as inactive instead of deleting
            $document->update(['is_current' => 0]);

            // Optionally delete the physical file
            if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
                Storage::disk('public')->delete($document->file_path);
            }

            return response()->json([
                'success' => true,
                'message' => 'Document deleted successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Document deletion failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete document.'
            ], 500);
        }
    }

}
