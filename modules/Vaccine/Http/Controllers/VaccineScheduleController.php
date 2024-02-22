<?php

namespace Modules\Vaccine\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Shed\Models\Shed;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\Shed\Models\ShedAssign;
use Modules\Vaccine\Models\AssignVaccine;

class VaccineScheduleController extends Controller
{
    public function index()
    {
        // $vaccination_schedules = DB::table('assign_vaccines')
        //     ->join('livestock_variants', 'assign_vaccines.variant_id', '=', 'livestock_variants.id')
        //     ->join('assign_sheds', 'livestock_variants.id', '=', 'assign_sheds.livestock_variant_id')
        //     ->join('sheds', 'assign_sheds.shed_id', '=', 'sheds.id')
        //     ->leftJoin('vaccination_schedules', function ($join) {
        //         $join->on('vaccination_schedules.variant_id', '=', 'livestock_variants.id')
        //             ->on('vaccination_schedules.shed_id', '=', 'sheds.id');
        //     })
        //     ->select(
        //         'sheds.id as shed_id',
        //         'sheds.title as shed_title',
        //         'assign_sheds.assigned_quantity',
        //         'assign_sheds.sale_quantity',
        //         'assign_sheds.death_quantity',
        //         'assign_sheds.instock_quantity',
        //         'vaccination_schedules.last_vaccine_issue_date',
        //         'vaccination_schedules.last_vaccinated',
        //         'vaccination_schedules.next_vaccination'
        //     )
        //     ->get();

        // $vaccination_schedules = ShedAssign::select('shed_id')
        //     ->selectRaw('COUNT(shed_id) as shed_count')
        //     ->selectRaw('SUM(assigned_quantity) as total_assigned_quantity')
        //     ->selectRaw('SUM(sale_quantity) as total_sale_quantity')
        //     ->selectRaw('SUM(death_quantity) as total_death_quantity')
        //     ->selectRaw('SUM(instock_quantity) as total_instock_quantity')
        //     ->groupBy('shed_id')
        //     ->get();

        $vaccination_schedules = Shed::with('assignSheds')->get();

        return view('vaccine::schedule.index', ['vaccination_schedules' => $vaccination_schedules]);
    }

    public function create()
    {
        return view('vaccine::create');
    }

    public function store(Request $request)
    {
        //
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


    public function edit($id)
    {
        return view('vaccine::edit');
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }
}
