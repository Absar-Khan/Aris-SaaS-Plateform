<?php

namespace Modules\Report\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Client\Models\ClientPayment;
use Modules\Staff\Models\StaffPayment;

class ReportController extends Controller
{

    public function index()
    {
        $payment = StaffPayment::all();
        $todayreport = StaffPayment::whereDate('created_at', Carbon::now())->get();

            return view('report::index', compact('payment', 'todayreport'));


    }

    public function search(Request $request)
    {
        $year = $request->input('year');
        $month = $request->input('month');
        $staff = StaffPayment::with('staff')->whereYear('created_at', '=', $year)
                ->whereMonth('created_at', '=', $month)
                ->get();
        return response()->json($staff);
    }

    public function DateToDate(Request $request)
    {
        $startdate=$request->input('startdate');
        $enddate=$request->input('enddate');
        $payment=StaffPayment::with('staff')->whereBetween('created_at',[$startdate,$enddate])->get();
        return response()->json($payment);
    }


    public function getYearlyReport(Request $request)
    {
        $year = $request->input('year');
        $yearlyData = StaffPayment::with('staff')
            ->whereYear('created_at', $year)
            ->get();
        $monthlyTotals = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyData = $yearlyData->filter(function ($item) use ($month) {
                return Carbon::parse($item->created_at)->month == $month;
            });
            $receivableAmount = $monthlyData->sum('staff.receivable_amount');
            $receivedAmount = $monthlyData->sum('recieve_amount');
            $monthlyTotals[] = [
                'month' => date('F', mktime(0, 0, 0, $month, 1)),
                'receivable' => $receivableAmount,
                'received' => $receivedAmount,
            ];
        }

        return response()->json($monthlyTotals);
    }

    public function ClientReport()
    {
         $client=ClientPayment::with('livestocksale','client')->get();
         $todayreport = ClientPayment::whereDate('created_at', Carbon::now())->get();
         return view('report::clientreport.index',compact('client','todayreport'));
    }

    public function SearchClient(Request $request)
    {

        $year = $request->input('year');
        $month = $request->input('month');
        $client = ClientPayment::with('client','livestocksale')->whereYear('created_at', '=', $year)
        ->whereMonth('created_at', '=', $month)
        ->get();
        return response()->json($client);
    }


}
