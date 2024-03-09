<?php

namespace Modules\Report\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Client\Models\ClientPayment;
use Modules\Expense\Models\ExpensePayment;
use Modules\Expense\Models\LsExpenseList;
use Modules\FoodHistory\Models\FoodPurchase;
use Modules\LivestockPurchase\Models\LivestockPurchase;
use Modules\Production\Models\ProductSalePurchase;
use Modules\Sale\Models\Sale;
use Modules\Shed\Models\Death;
use Modules\Staff\Models\StaffPayment;
use Modules\Supplier\Models\SupplierPayment;
use Modules\Vaccine\Models\Vaccine;

class ReportController extends Controller
{

    public function index()
    {
        $payment = StaffPayment::paginate(10);
        $todayreport = StaffPayment::whereDate('created_at', Carbon::now())->paginate(10);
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
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        $payment = StaffPayment::with('staff')->whereBetween('created_at', [$startdate, $enddate])->get();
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

    // Client Functions
    public function ClientReport()
    {
        $client = ClientPayment::with('livestocksale', 'client')->paginate(10);
        $todayreport = ClientPayment::whereDate('created_at', Carbon::now())->paginate(10);
        return view('report::clientreport.index', compact('client', 'todayreport'));
    }

    public function SearchClient(Request $request)
    {

        $year = $request->input('year');
        $month = $request->input('month');
        $client = ClientPayment::with('client', 'livestocksale')->whereYear('created_at', '=', $year)
            ->whereMonth('created_at', '=', $month)
            ->get();
        return response()->json($client);
    }

    public function ReportDateToDate(Request $request)
    {
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        $payment = ClientPayment::with('client', 'livestocksale')->whereBetween('created_at', [$startdate, $enddate])->get();
        return response()->json($payment);
    }

    public function YearlyReport(Request $request)
    {
        $year = $request->input('year');
        $yearlyData = ClientPayment::with('client', 'livestocksale')
            ->whereYear('created_at', $year)
            ->get();
        $monthlyTotals = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyData = $yearlyData->filter(function ($item) use ($month) {
                return Carbon::parse($item->created_at)->month == $month;
            });
            $receivableAmount = $monthlyData->sum('livestocksale.total');
            $receivedAmount = $monthlyData->sum('amount');
            $monthlyTotals[] = [
                'month' => date('F', mktime(0, 0, 0, $month, 1)),
                'receivable' => $receivableAmount,
                'received' => $receivedAmount,
            ];
        }

        return response()->json($monthlyTotals);
    }

    // Supplier Functions

    public function SupplierReport()
    {
        $supplier = SupplierPayment::with('supplier', 'livestockpurchase')->paginate(10);
        $todayreport = SupplierPayment::whereDate('created_at', Carbon::now())->paginate(10);
        return view('report::supplierreport.index', compact('supplier', 'todayreport'));
    }

    public function SearchSupplier(Request $request)
    {
        $year = $request->input('year');
        $month = $request->input('month');
        $supplier = SupplierPayment::with('supplier', 'livestockpurchase')->whereYear('created_at', '=', $year)
            ->whereMonth('created_at', '=', $month)
            ->get();
        return response()->json($supplier);
    }

    public function SupplierReportDateToDate(Request $request)
    {
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        $payment = SupplierPayment::with('supplier', 'livestockpurchase')->whereBetween('created_at', [$startdate, $enddate])->get();
        return response()->json($payment);
    }

    public function SupplierYearlyReport(Request $request)
    {
        $year = $request->input('year');
        $yearlyData = SupplierPayment::with('supplier', 'livestockpurchase')
            ->whereYear('created_at', $year)
            ->get();
        $monthlyTotals = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyData = $yearlyData->filter(function ($item) use ($month) {
                return Carbon::parse($item->created_at)->month == $month;
            });
            $receivableAmount = $monthlyData->sum('livestockpurchase.total');
            $receivedAmount = $monthlyData->sum('amount');
            $monthlyTotals[] = [
                'month' => date('F', mktime(0, 0, 0, $month, 1)),
                'receivable' => $receivableAmount,
                'received' => $receivedAmount,
            ];
        }

        return response()->json($monthlyTotals);
    }

    //Purchase Functions

    public function PurchaseReport()
    {
        $livestock = LivestockPurchase::paginate(10);
        $todayreport = LivestockPurchase::whereDate('created_at', Carbon::now())->paginate(10);
        return view('report::purchase.index', compact('livestock', 'todayreport'));
    }

    public function SearchPurchase(Request $request)
    {
        $year = $request->input('year');
        $month = $request->input('month');
        $purchase = LiveStockPurchase::with('livestock')->whereYear('created_at', '=', $year)
            ->whereMonth('created_at', '=', $month)
            ->get();
        return response()->json($purchase);
    }

    public function PurchaseReportDateToDate(Request $request)
    {
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        $purchase = LivestockPurchase::with('livestock')->whereBetween('created_at', [$startdate, $enddate])->get();
        return response()->json($purchase);
    }

    public function PurchaseYearlyReport(Request $request)
    {
        $year = $request->input('year');
        $yearlyData = LivestockPurchase::with('livestock')
            ->whereYear('created_at', $year)
            ->get();
        $monthlyTotals = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyData = $yearlyData->filter(function ($item) use ($month) {
                return Carbon::parse($item->created_at)->month == $month;
            });
            $receivableAmount = $monthlyData->sum('total');
            $receivedAmount = $monthlyData->sum('quantity');
            $monthlyTotals[] = [
                'month' => date('F', mktime(0, 0, 0, $month, 1)),
                'receivable' => $receivableAmount,
                'received' => $receivedAmount,
            ];
        }

        return response()->json($monthlyTotals);
    }

    //Sale Function

    public function SaleReport()
    {
        $sale = Sale::paginate(10);
        $todayreport = Sale::whereDate('created_at', Carbon::now())->paginate(10);
        return view('report::sale.index', compact('sale', 'todayreport'));
    }

    public function SearchSale(Request $request)
    {
        $year = $request->input('year');
        $month = $request->input('month');
        $livestocksale = Sale::with('shed_assign.livestock')->whereYear('created_at', '=', $year)
            ->whereMonth('created_at', '=', $month)
            ->get();
        return response()->json($livestocksale);
    }

    public function SaleReportDateToDate(Request $request)
    {
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        $livestocksale = Sale::with('shed_assign.livestock')->whereBetween('created_at', [$startdate, $enddate])->get();
        return response()->json($livestocksale);
    }

    public function SaleYearlyReport(Request $request)
    {
        $year = $request->input('year');
        $yearlyData = Sale::with('shed_assign')
            ->whereYear('created_at', $year)
            ->get();
        $monthlyTotals = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyData = $yearlyData->filter(function ($item) use ($month) {
                return Carbon::parse($item->created_at)->month == $month;
            });
            $receivableAmount = $monthlyData->sum('total');
            $receivedAmount = $monthlyData->sum('quantity');
            $monthlyTotals[] = [
                'month' => date('F', mktime(0, 0, 0, $month, 1)),
                'receivable' => $receivableAmount,
                'received' => $receivedAmount,
            ];
        }

        return response()->json($monthlyTotals);
    }

    //Death Functions

    public function DeathReport()
    {
        $death = Death::paginate(10);
        $todayreport = Death::whereDate('created_at', Carbon::now())->paginate(10);
        return view('report::death.index', compact('death', 'todayreport'));
    }

    public function SearchDeath(Request $request)
    {
        $year = $request->input('year');
        $month = $request->input('month');
        $livestockdeath = Death::with('shed_assign.livestock')->whereYear('created_at', '=', $year)
            ->whereMonth('created_at', '=', $month)
            ->get();
        return response()->json($livestockdeath);
    }

    public function DeathReportDateToDate(Request $request)
    {
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        $livestockdeath = Death::with('shed_assign.livestock')->whereBetween('created_at', [$startdate, $enddate])->get();
        return response()->json($livestockdeath);
    }

    public function DeathYearlyReport(Request $request)
    {
        $year = $request->input('year');
        $yearlyData = Death::with('shed_assign')
            ->whereYear('created_at', $year)
            ->get();
        $monthlyTotals = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyData = $yearlyData->filter(function ($item) use ($month) {
                return Carbon::parse($item->created_at)->month == $month;
            });
            $receivableAmount = $monthlyData->sum('quantity');
            $monthlyTotals[] = [
                'month' => date('F', mktime(0, 0, 0, $month, 1)),
                'receivable' => $receivableAmount,
            ];
        }

        return response()->json($monthlyTotals);
    }

    // Vaccine Report
    public function vaccineReport()
    {
        $vaccines = Vaccine::latest()->paginate(10);
        $todayreport = Vaccine::whereDate('created_at', Carbon::now())->paginate(10);
        return view('report::vaccine.index', compact('vaccines', 'todayreport'));
    }

    public function monthWiseVaccines(Request $request)
    {
        $year = $request->input('year');
        $month = $request->input('month');
        $vaccines = Vaccine::with('purchases')->whereYear('created_at', '=', $year)
            ->whereMonth('created_at', '=', $month)
            ->latest()
            ->get();
        return response()->json($vaccines);
    }

    public function dateToDateVaccines(Request $request)
    {
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        $vaccines = Vaccine::with('purchases')
            ->whereBetween('created_at', [$startdate, $enddate])
            ->latest()
            ->get();
        return response()->json($vaccines);
    }

    public function yearlyVaccines(Request $request)
    {
        $year = $request->input('year');
        $yearlyData = Vaccine::with('purchases')
            ->whereYear('created_at', $year)
            ->get();
        $monthlyTotals = [];

        for ($month = 1; $month <= 12; $month++) {
            $quantity = 0;
            $total = 0;

            foreach ($yearlyData as $vaccine) {
                $monthlyData = $vaccine->purchases->filter(function ($purchase) use ($month) {
                    return Carbon::parse($purchase->created_at)->month == $month;
                });

                // Sum quantity and total for each purchase in the current month
                $quantity += $monthlyData->sum('quantity');
                $total += $monthlyData->sum('total');
            }

            $monthlyTotals[] = [
                'month' => date('F', mktime(0, 0, 0, $month, 1)),
                'quantity' => $quantity,
                'total' => $total,
            ];
        }
        return response()->json($monthlyTotals);
    }

    //Food Report
    public function FoodReport()
    {
        $foods = FoodPurchase::latest()->paginate(10);
        $todayreport = FoodPurchase::whereDate('created_at', Carbon::now())->paginate(10);
        return view('report::foodreport.index', compact('foods', 'todayreport'));
    }

    public function monthWiseFoods(Request $request)
    {
        $year = $request->input('year');
        $month = $request->input('month');
        $foods = FoodPurchase::with('foodlist', 'distributes', 'foodwastes')->whereYear('created_at', '=', $year)
            ->whereMonth('created_at', '=', $month)
            ->latest()
            ->get();
        return response()->json($foods);
    }

    public function dateToDateFoods(Request $request)
    {
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        $foods = FoodPurchase::with('foodlist', 'distributes', 'foodwastes')
            ->whereBetween('created_at', [$startdate, $enddate])
            ->latest()
            ->get();
        return response()->json($foods);
    }

    public function yearlyFoods(Request $request)
    {
        $year = $request->input('year');
        $yearlyData = FoodPurchase::whereYear('created_at', $year)
            ->get();
        $monthlyTotals = [];

        for ($month = 1; $month <= 12; $month++) {
            $quantity = 0;
            $total = 0;

            foreach ($yearlyData as $food) {
                $monthlyData = $food->whereMonth('created_at', $month)->first();

                if ($monthlyData) {
                    $quantity += $monthlyData->quantity;
                    $total += $monthlyData->total;
                }
            }

            $monthlyTotals[] = [
                'month' => date('F', mktime(0, 0, 0, $month, 1)),
                'quantity' => $quantity,
                'total' => $total,
            ];
        }

        return response()->json($monthlyTotals);
    }

    //Production Report
    public function ProductionReport()
    {
        $product = ProductSalePurchase::with(['product.productionstock','product.productionwaste','product.productioncategory'])->latest()->paginate(10);
        $todayreport = ProductSalePurchase::with(['product.productionstock','product.productionwaste'])->whereDate('created_at', Carbon::now())->latest()->paginate(10);
        return view('report::production.index', compact('product', 'todayreport'));
    }

    public function SearchProduction(Request $request)
    {
        $year = $request->input('year');
        $month = $request->input('month');
        $productions = ProductSalePurchase::with(['product.productionstock','product.productionwaste','product.productioncategory'])->whereYear('created_at', '=', $year)
            ->whereMonth('created_at', '=', $month)
            ->latest()
            ->get();
            // dd($productions);
        return response()->json($productions);
    }

    public function ProductionReportDateToDate(Request $request)
    {
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');
        $productions = ProductSalePurchase::with(['product.productionstock','product.productionwaste','product.productioncategory'])
            ->whereBetween('created_at', [$startdate, $enddate])
            ->latest()
            ->get();
        return response()->json($productions);
    }

    public function ProductionYearlyReport(Request $request)
    {
        $year = $request->input('year');
        $yearlyData = ProductSalePurchase::whereYear('created_at', $year)
            ->get();
        $monthlyTotals = [];

        for ($month = 1; $month <= 12; $month++) {
            $quantity = 0;
            $total = 0;

            foreach ($yearlyData as $production) {
                $monthlyData = $production->whereMonth('created_at', $month)->first();

                if ($monthlyData) {
                    $quantity = $monthlyData->sum('quantity');
                    $total = $monthlyData->sum('total');
                }
            }

            $monthlyTotals[] = [
                'month' => date('F', mktime(0, 0, 0, $month, 1)),
                'quantity' => $quantity,
                'total' => $total,
            ];
        }

        return response()->json($monthlyTotals);
    }

    //Expense Report
    public function ExpenseReport()
    {
        $countExpenses = LsExpenseList::count();
        $totalPaidAmount = LsExpenseList::sum('paid_amount');
        $totalDueAmount = ExpensePayment::sum('due_amount');

        $countTodayExpenses = LsExpenseList::whereDate('created_at', Carbon::now())->count();
        $TodayTotalPaidAmount = LsExpenseList::whereDate('created_at', Carbon::now())->sum('paid_amount');
        $TodayTotalDueAmount = ExpensePayment::whereDate('created_at', Carbon::now())->sum('due_amount');

        return view('report::other_expense.index', compact('countExpenses', 'totalPaidAmount', 'totalDueAmount', 'countTodayExpenses', 'TodayTotalPaidAmount', 'TodayTotalDueAmount'));
    }


    public function monthWiseExpenses(Request $request)
    {
        $year = $request->input('year');
        $month = $request->input('month');

        $countMonthlyExpenses = LsExpenseList::whereYear('created_at', '=', $year)
            ->whereMonth('created_at', '=', $month)->count();
        $MonthlyTotalPaidAmount = LsExpenseList::whereYear('created_at', '=', $year)
            ->whereMonth('created_at', '=', $month)->sum('paid_amount');
        $MonthlyTotalDueAmount = ExpensePayment::whereYear('created_at', '=', $year)
            ->whereMonth('created_at', '=', $month)->sum('due_amount');
        return response()->json([$countMonthlyExpenses, $MonthlyTotalPaidAmount, $MonthlyTotalDueAmount]);
    }

    public function dateToDateExpenses(Request $request)
    {
        $startdate = $request->input('startdate');
        $enddate = $request->input('enddate');

        $countDateToDateExpenses = LsExpenseList::whereBetween('created_at', [$startdate, $enddate])->count();
        $dateToDateTotalPaidAmount = LsExpenseList::whereBetween('created_at', [$startdate, $enddate])->sum('paid_amount');
        $dateToDateTotalDueAmount = ExpensePayment::whereBetween('created_at', [$startdate, $enddate])->sum('due_amount');
        return response()->json([$countDateToDateExpenses, $dateToDateTotalPaidAmount, $dateToDateTotalDueAmount]);
    }

    public function yearlyExpenses(Request $request)
    {
        $year = $request->input('year');
        $yearlyData = ExpensePayment::whereYear('created_at', $year)
            ->get();
        $monthlyTotals = [];

        for ($month = 1; $month <= 12; $month++) {
            $paidAmount = 0;
            $dueAmount = 0;

            foreach ($yearlyData as $expense) {
                $monthlyData = $expense->whereMonth('created_at', $month)->first();

                if ($monthlyData) {
                    $paidAmount += $monthlyData->paid_amount;
                    $dueAmount += $monthlyData->due_amount;
                }
            }

            $monthlyTotals[] = [
                'month' => date('F', mktime(0, 0, 0, $month, 1)),
                'paidAmount' => $paidAmount,
                'dueAmount' => $dueAmount,
            ];
        }
        return response()->json($monthlyTotals);
    }

}
