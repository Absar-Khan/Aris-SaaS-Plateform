<?php

namespace Modules\Vaccine\Http\Controllers;

use Modules\Shed\Models\Shed;
use Illuminate\Routing\Controller;
use Modules\Shed\Models\ShedAssign;

class VaccineScheduleController extends Controller
{
    public function index()
    {
        $vaccination_schedules = Shed::with('assignSheds')->get();
        return view('vaccine::schedule.index', ['vaccination_schedules' => $vaccination_schedules]);
    }

    public function show($shed_id)
    {
        $shed_assign = ShedAssign::select('shed_id')
            ->selectRaw('COUNT(shed_id) as shed_count')
            ->selectRaw('SUM(CASE WHEN JSON_EXTRACT(status, "$.completed") IS NOT NULL THEN 1 ELSE 0 END) as completed_batch_count')
            ->selectRaw('SUM(CASE WHEN status IS NULL THEN 1 ELSE 0 END) as pending_batch_count')
            ->selectRaw('SUM(assigned_quantity) as total_assigned_quantity')
            ->selectRaw('SUM(sale_quantity) as total_sale_quantity')
            ->selectRaw('SUM(death_quantity) as total_death_quantity')
            ->selectRaw('SUM(instock_quantity) as total_instock_quantity')
            ->where('shed_id', $shed_id)
            ->groupBy('shed_id')
            ->get();

        $shed = Shed::findOrFail($shed_id);

        $shedAssignments = ShedAssign::with('assignVaccine')
            ->where('shed_id', $shed_id)
            ->get();

        $shedData = [];

        foreach ($shedAssignments as $assignment) {
            $vaccineDetails = $assignment->assignVaccine;

            $shedData[] = [
                'assignment' => $assignment,
                'vaccine_details' => $vaccineDetails,
            ];
        }

        return view('vaccine::schedule.show', compact('shed', 'shedData', 'shed_assign'));
    }
}
