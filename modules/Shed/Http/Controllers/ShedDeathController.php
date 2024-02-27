<?php

namespace Modules\Shed\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Shed\Models\Death;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use Modules\Shed\Models\ShedAssign;

class ShedDeathController extends Controller
{

    public function index()

    {
        $shed_assigns = ShedAssign::select('shed_id')
            ->selectRaw('COUNT(shed_id) as shed_count')
            ->selectRaw('SUM(assigned_quantity) as total_assigned_quantity')
            ->selectRaw('SUM(sale_quantity) as total_sale_quantity')
            ->selectRaw('SUM(death_quantity) as total_death_quantity')
            ->selectRaw('SUM(instock_quantity) as total_instock_quantity')
            ->groupBy('shed_id')
            ->get();

        return view('shed::death.index', compact('shed_assigns'));
    }

    public function store(Request $request, $id)

    {
        $deathQuantity = $request->death_quantity;
        $deathDate = $request->death_date;
        $deathReason = $request->death_reason;

        Death::create([
            'owner_id' => session('current_restaurant_id'),
            'assign_shed_id' => $id,
            'quantity' => $deathQuantity,
            'date' => $deathDate,
            'reason' => $deathReason,
        ]);

        $shedAssign = ShedAssign::findOrFail($id);
        $shedAssign->death_quantity += $deathQuantity;
        $shedAssign->instock_quantity -= $deathQuantity;
        $shedAssign->save();

        return back()->with('message', 'Death Saved Successfully!');
    }


    public function show($id)

    {
        $shed_assign = ShedAssign::select('shed_id')
            ->selectRaw('COUNT(shed_id) as shed_count')
            ->selectRaw('SUM(CASE WHEN JSON_EXTRACT(status, "$.completed") IS NOT NULL THEN 1 ELSE 0 END) as completed_batch_count')
            ->selectRaw('SUM(CASE WHEN status IS NULL THEN 1 ELSE 0 END) as pending_batch_count')
            ->selectRaw('SUM(assigned_quantity) as total_assigned_quantity')
            ->selectRaw('SUM(sale_quantity) as total_sale_quantity')
            ->selectRaw('SUM(death_quantity) as total_death_quantity')
            ->selectRaw('SUM(instock_quantity) as total_instock_quantity')
            ->where('shed_id', $id)
            ->groupBy('shed_id')
            ->get();
        $deaths = ShedAssign::where('shed_id', $id)->latest()->get();
        return view('shed::death.show', compact('deaths', 'shed_assign'));
    }


    public function update(Request $request, $id)

    {
        try {
            $updateDeath = Death::findOrFail($id);
            $ShedAssignId = $updateDeath->assign_shed_id;
            $deathQuantity = $request->death_quantity;
            $prev_deathQuantity = $updateDeath->quantity;
            $Deathdate = $request->death_date;
            $Deathreason = $request->death_reason;
            $differenceQuantity = abs($prev_deathQuantity - $deathQuantity);

            $ShedAssign = ShedAssign::findOrFail($ShedAssignId);

            $updateDeath->quantity = $deathQuantity;
            $updateDeath->date = $Deathdate;
            $updateDeath->reason = $Deathreason;
            $updateDeath->save();

            // Update ShedAssign quantities
            if ($prev_deathQuantity < $deathQuantity) {
                $ShedAssign->increment('death_quantity', $differenceQuantity);
                $ShedAssign->decrement('instock_quantity', $differenceQuantity);
            } elseif ($prev_deathQuantity > $deathQuantity) {
                $ShedAssign->decrement('death_quantity', $differenceQuantity);
                $ShedAssign->increment('instock_quantity', $differenceQuantity);
            } else {
                Log::info('Death quantity remains unchanged for Death ID: ' . $id);
            }

            return back()->with('message', 'Death Updated Successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }


    public function destroy($id)

    {
        try {
            $destroyDeath = Death::findOrFail($id);
            $ShedAssignId = $destroyDeath->assign_shed_id;
            $deathQuantity = $destroyDeath->quantity;
            $ShedAssign = ShedAssign::findOrFail($ShedAssignId);
            $destroyDeath->delete();
            $SubstractDeathQuantity = $ShedAssign->death_quantity - $deathQuantity;
            $AddAvailableQuantity = $ShedAssign->instock_quantity + $deathQuantity;
            $ShedAssign->update(['death_quantity' => $SubstractDeathQuantity, 'instock_quantity' => $AddAvailableQuantity]);
            return back()->with('message', 'Death Deleted Successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
