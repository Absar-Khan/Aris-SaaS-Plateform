<?php

namespace Modules\Expense\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Modules\Expense\Models\ExpensePayment;
use Modules\Expense\Models\LsExpenseCategory;
use Modules\Expense\Models\LsExpenseList;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $expense=LsExpenseCategory::all();
        return view('expense::index',compact('expense'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        return view('expense::category.create_category');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Response
     */
    public function store(Request $request)
    {
        $ls=new LsExpenseCategory;
        $ls->name=$request->name;
        $ls->description=$request->description;
        $ls->save();
        return redirect()->route('expense.index');
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Response
     */
    public function show($id)
    {
        return view('expense::show');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Response
     */
    public function edit($id)
    {
        $ls=LsExpenseCategory::find($id);
        return view('expense::category.edit_expense_category',compact('ls'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $ls=LsExpenseCategory::find($id);
        $ls->name=$request->name;
        $ls->description=$request->description;
        $ls->save();
       return redirect()->route('expense.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Response
     */
    public function destroy($id)
    {
        $ls=LsExpenseCategory::find($id);
        $ls->delete();
        return redirect()->back();
    }
/////Expense List Functions
    public function list()
    {
      
        $livestock=LsExpenseList::all();
        return view('expense::expenselist.all_expenselist',compact('livestock'));
    }
    public function createexpenselist()
    {
        $livestocks=LsExpenseCategory::all();
        return view('expense::expenselist.create_expenselist',compact('livestocks'));
    }
    public function addexpenselist(Request $request)
    {
        $livestock=new LsExpenseList;
        $livestock->lsexpensecategory_id=$request->lsexpensecategory_id;
        $livestock->expenseid=$request->expenseid;
        $livestock->name=$request->name;
        $livestock->amount=$request->amount;
        $livestock->paid_amount=$request->paid_amount;
        $livestock->paid_by=$request->paid_by;
        $livestock->date=$request->date;
        $livestock->description=$request->description;
        $livestock->save();
        return redirect()->route('expense.allexpenselist');

    }
    public function editexpenselist($id)
    {
        $category=LsExpenseCategory::all();
        $livestock=LsExpenseList::find($id);
        return view('expense::expenselist.edit_expenselist',compact('livestock','category'));
    }
    public function updateexpenselist(Request $request,$id)
    {
        $livestock=LsExpenseList::find($id);
        $livestock->lsexpensecategory_id=$request->lsexpensecategory_id;
        $livestock->expenseid=$request->expenseid;
        $livestock->name=$request->name;
        $livestock->amount=$request->amount;
        $livestock->paid_amount=$request->paid_amount;
        $livestock->paid_by=$request->paid_by;
        $livestock->date=$request->date;
        $livestock->description=$request->description;
        $livestock->save();
        return redirect()->route('expense.allexpenselist');
    }
    public function deleteexpenselist($id)
    {
        $expenselist=LsExpenseList::find($id);
        $expenselist->delete();
        return redirect()->back();
    }
    public function ExpensePayment($id)
    {
        $payment=ExpensePayment::all();
        $livestock=LsExpenselist::with('LsExpenseCategory')->find($id);
        return view('expense::expenselist.expensepayment',compact('livestock','payment'));
    }
    public function CreatePayment($id)
    {
        $expense=LsExpenseList::find($id);
        return view('expense::expenselist.create_expensepayment',compact('expense'));
    }
    public function AddPayment(Request $request,$id)
    {
        $payment=new ExpensePayment;
        $payment->lsexpenselist_id=$id;
        $payment->due_amount=$request->due_amount;
        $payment->paid_amount=$request->paid_amount;
        $payment->paid_by=$request->paid_by;
        $payment->cheque_no=$request->cheque_no;
        $payment->date=$request->date;
        $payment->description=$request->description;
       $payment->save();
       return redirect()->route('expense.expensepayment', $id);
    }
    public function DeletePayment($id)
    {
        $payment=ExpensePayment::find($id);
        $payment->delete();
        return redirect()->back();
    }
}
