<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\GoldRate;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Auth;
use DB;

class GoldRateController extends Controller
{
    public function index()
    {
        return view('gold_rate.index');
    }

    public function fetch(Request $request)
    {
        $query = GoldRate::with('createdBy')->orderBy('id','desc')->get();

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('rate_date', fn($row) => $row->rate_date->format('d-m-Y'))
            ->editColumn('rate_per_gram', fn($row) => '₹' . number_format($row->rate_per_gram, 2))
            ->editColumn('is_active', function ($row) {
                $badge = $row->is_active
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-secondary">Inactive</span>';
                return $badge;
            })
            ->addColumn('action', function ($row) {
                $activeBtn = $row->is_active
                    ? ''
                    : '<button class="btn btn-sm btn-info activate-btn" data-id="'.$row->id.'" title="Set as Active">
                           <i class="fa fa-check-circle"></i>
                       </button>';

                return '
                    <button class="btn btn-sm btn-warning edit-btn" data-id="'.$row->id.'">
                        <i class="fa fa-edit"></i>
                    </button>
                    ' . $activeBtn . '
                    <button class="btn btn-sm btn-danger delete-btn" data-id="'.$row->id.'">
                        <i class="fa fa-trash"></i>
                    </button>
                ';
            })
            ->rawColumns(['action', 'is_active'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $request->validate([
            'caret' => 'required|in:18,20,21,22,24',
            'rate_per_gram' => 'required|numeric|min:0',
            'rate_date' => 'required|date|unique:gold_rates,rate_date,NULL,id,caret,' . $request->caret,
            //'is_active' => 'sometimes|boolean',
        ]);

        // If marked active, deactivate others for same caret
        if ($request->has('is_active') && $request->is_active) {
            GoldRate::where('caret', $request->caret)->update(['is_active' => false]);
        }

        GoldRate::create([
            'caret' => $request->caret,
            'rate_per_gram' => $request->rate_per_gram,
            'rate_date' => $request->rate_date,
            'source' => 'Admin',
            'created_by' => Auth::id(),
            'is_active' => $request->has('is_active') && $request->is_active,
        ]);

        $this->ensureAtLeastOneActivePerCaret();

        return response()->json(['success' => true, 'message' => 'Gold rate added successfully!']);
    }
    public function edit($id)
    {
        $rate = GoldRate::findOrFail($id);

        // Ensure is_active is boolean true/false for JavaScript
        $rate->is_active = (bool) $rate->is_active;

        return response()->json($rate);
    }

    public function update(Request $request, $id)
    {
        $rate = GoldRate::findOrFail($id);

        $request->validate([
            'caret' => 'required|in:18,20,21,22,24',
            'rate_per_gram' => 'required|numeric|min:0',
            'rate_date' => 'required|date|unique:gold_rates,rate_date,'.$id.',id,caret,' . $request->caret,
           // 'is_active' => 'sometimes|boolean',
        ]);

        $oldCaret = $rate->caret;

        // If changing caret or setting active
        if ($request->has('is_active') && $request->is_active) {
            GoldRate::where('caret', $request->caret)->update(['is_active' => false]);
        }

        $rate->update([
            'caret' => $request->caret,
            'rate_per_gram' => $request->rate_per_gram,
            'rate_date' => $request->rate_date,
            'is_active' => $request->has('is_active') && $request->is_active,
        ]);

        // If caret changed, ensure old caret still has an active rate
        if ($oldCaret != $request->caret) {
            $this->ensureAtLeastOneActivePerCaret($oldCaret);
        }

        $this->ensureAtLeastOneActivePerCaret();

        return response()->json(['success' => true, 'message' => 'Gold rate updated successfully!']);
    }

    public function activate($id)
    {
        $rate = GoldRate::findOrFail($id);

        // Deactivate all others with same caret
        GoldRate::where('caret', $rate->caret)->update(['is_active' => false]);

        // Activate this one
        $rate->update(['is_active' => true]);

        $this->ensureAtLeastOneActivePerCaret($rate->caret);

        return response()->json(['success' => true, 'message' => 'Rate set as active!']);
    }

    public function destroy($id)
    {
        $rate = GoldRate::findOrFail($id);

        $caret = $rate->caret;
        $wasActive = $rate->is_active;

        $rate->delete();

        if ($wasActive) {
            $this->ensureAtLeastOneActivePerCaret($caret);
        }

        return response()->json(['success' => true, 'message' => 'Gold rate deleted successfully!']);
    }

    // Helper: Ensure every caret has at least one active rate
    private function ensureAtLeastOneActivePerCaret($specificCaret = null)
    {
        $carets = $specificCaret ? [$specificCaret] : [18, 20, 21, 22, 24];

        foreach ($carets as $caret) {
            $hasActive = GoldRate::where('caret', $caret)->where('is_active', true)->exists();

            if (!$hasActive) {
                $latest = GoldRate::where('caret', $caret)
                    ->orderBy('rate_date', 'desc')
                    ->first();

                if ($latest) {
                    $latest->update(['is_active' => true]);
                }
            }
        }
    }
}