<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Branch;

class BranchController extends Controller
{
    public function settings()
    {
        // Get current user's branch
        $branchId = Auth::user()->branch_id;
        $branch = Branch::findOrFail($branchId);

        return view('branch.settings', compact('branch'));
    }

    public function update(Request $request)
    {
        $branchId = Auth::user()->branch_id;
        $branch = Branch::findOrFail($branchId);

        $request->validate([
            'bank_account_name' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'bank_branch_name' => 'nullable|string|max:255',
            'bank_account_no' => 'nullable|string|max:255',
            'bank_ifsc_code' => 'nullable|string|max:255',
            'bank_account_type' => 'nullable|string|max:255',
        ]);

        $branch->update($request->only([
            'bank_account_name',
            'bank_name',
            'bank_branch_name',
            'bank_account_no',
            'bank_ifsc_code',
            'bank_account_type'
        ]));

        return back()->with('success', 'Branch bank details updated successfully.');
    }
}
