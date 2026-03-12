<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use \Carbon\Carbon;

class Customer extends Model
{
    protected $fillable = [
        'kyc_id',
        'kyc_date',
        'loan_type',
        'name',
        'father_husband_name',
        'date_of_birth',
        'age',
        'marital_status',
        'gender',
        'education',
        'religions',
        'residential_status',
        'residential_since',
        'residential_address', // optional: if you still want to keep old column
        'permanent_address',   // optional
        'mobile_number',
        'email',
        'aadhaar_number',
        'pan_number',
        'reference1_name',
        'reference1_contact',
        'reference2_name',
        'reference2_contact',
        'customer_photo_path',
        'branch_id',
        'created_by_user_id',
        'is_signed_document'
    ];

    // Relationship: Customer has many addresses (historical)
    public function addresses(): HasMany
    {
        return $this->hasMany(CustomerAddress::class);
    }

    // Relationship: Current addresses (convenient scope)
    public function currentAddresses(): HasMany
    {
        return $this->addresses()->where('is_current', 1);
    }

    // Relationship: Customer has many nominees (historical)
    public function nominees(): HasMany
    {
        return $this->hasMany(CustomerNominee::class);
    }

    // Relationship: Current nominee
    public function currentNominee()
    {
        return $this->nominees()->where('is_current', 1)->first();
    }

    // Relationship: Customer has many bank details (historical)
    public function banks(): HasMany
    {
        return $this->hasMany(CustomerBank::class);
    }

    // Relationship: Current bank
    public function currentBank()
    {
        return $this->banks()->where('is_current', 1)->first();
    }

    // Relationship: Customer has many KYC documents
    public function kycDocuments(): HasMany
    {
        return $this->hasMany(CustomerKycDocument::class);
    }

    // Relationship: Current KYC documents (by type)
    public function currentKycDocuments()
    {
        return $this->kycDocuments()->where('is_current', 1);
    }

    // Optional: Belongs to branch and creator
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }


    public function getKycDetailsAttribute()
    {
        return [
            // General
            'kyc_id'               => $this->kyc_id,
            'name'                 => $this->name,
            'father_husband_name'  => $this->father_husband_name,
            'loan_type'            => ucfirst($this->loan_type),
            'aadhaar_number'      => $this->aadhaar_number,
            'pan_number'           => $this->pan_number,
            'customer_age'         => $this->age,
            'gender'               => ucfirst($this->gender),
            'marital_status'       => ucfirst($this->marital_status),
            'mother_name'          => $this->mother_name ?? '-',
            'residential_status'   => $this->residential_status ?? '-',
            'education'            => $this->education ?? '-',
            'religions'             => $this->religions ?? '-',
            'residential_since'    => $this->residential_since ?? '-',
            'date_of_birth'        => $this->date_of_birth ? Carbon::parse($this->date_of_birth)->format('d-m-Y')  : '-',
            'residential_address'  => $this->addresses()->where('address_type', 'correspondence')->where('is_current', 1)->first()?->address ?? '-',
            'permanent_address'    => $this->addresses()->where('address_type', 'permanent')->where('is_current', 1)->first()?->address ?? '-',
            'pin_code'             => '', // You can add pin_code field later or extract from address
            'mobile_no'            => $this->mobile_number,
            'email_id'             => $this->email ?? '-',

            // Nominee
            'nominee_name'         => $this->nominees()->where('is_current', 1)->first()?->nominee_name ?? '-',
            'relationship_with_cust' => $this->nominees()->where('is_current', 1)->first()?->relationship ?? '-',
            'nominee_dob'          => $this->nominees()->where('is_current', 1)->first()?->age ?
                \Carbon\Carbon::today()->subYears($this->nominees()->where('is_current', 1)->first()->age)->format('d-m-Y') : '-',
            'nominee_mobile'       => $this->nominees()->where('is_current', 1)->first()?->mobile ?? '-',

            // References
            'reference_1_name'     => $this->reference1_name ?? '-',
            'reference_1_contact'  => $this->reference1_contact ?? '-',
            'reference_2_name'     => $this->reference2_name ?? '-',
            'reference_2_contact'  => $this->reference2_contact ?? '-',

            // Bank
            'customer_name'        => $this->banks()->where('is_current', 1)->first()?->customer_name ?? '-',
            'bank_name'            => $this->banks()->where('is_current', 1)->first()?->bank_name ?? '-',
            'account_no'           => $this->banks()->where('is_current', 1)->first()?->account_no ?? '-',
            'branch'               => $this->banks()->where('is_current', 1)->first()?->branch ?? '-',
            'ifsc_code'            => $this->banks()->where('is_current', 1)->first()?->ifsc_code ?? '-',
            'bank_address'        => $this->banks()->where('is_current', 1)->first()?->bank_address ?? '-',

            // Documents
            'pan_card'             => $this->kycDocuments()->where('document_type', 'pan_card')->where('is_current', 1)->first()?->file_path,
            'aadhaar_card'         => $this->kycDocuments()->where('document_type', 'aadhaar_card')->where('is_current', 1)->first()?->file_path,
            'light_bill'           => $this->kycDocuments()->where('document_type', 'light_bill')->first()?->file_path,
            'gas_bill'             => $this->kycDocuments()->where('document_type', 'gas_bill')->first()?->file_path,
            'rent_agreement'       => $this->kycDocuments()->where('document_type', 'rent_agreement')->first()?->file_path ?? null,
            'other_doc'            => $this->kycDocuments()->where('document_type', 'other')->latest()->first()?->file_path ?? null,
            'account_detail_xerox' => $this->kycDocuments()->where('document_type', 'account_detail_xerox')->latest()->first()?->file_path ?? null,
            'is_signed_document'   => $this->is_signed_document ? 'Yes' : 'No',
            // Photo
            'customer_photo'       => $this->customer_photo_path,


        ];
    }
}
