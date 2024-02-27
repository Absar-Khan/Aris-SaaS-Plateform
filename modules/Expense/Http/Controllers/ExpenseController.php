<?php

namespace Modules\Expense\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Expense\Models\ExpensePayment;
use Modules\Expense\Models\LsExpenseCategory;
use Modules\Expense\Models\LsExpenseList;

class ExpenseController extends Controller
{
    public function index()
    {
        $expense = LsExpenseCategory::all();
        return view('expense::index', compact('expense'));
    }

    public function create()
    {
        return view('expense::category.create_category');
    }

    public function store(Request $request)
    {
        $ls = new LsExpenseCategory;
        $ls->owner_id = session('current_restaurant_id');
        $ls->name = $request->name;
        $ls->description = $request->description;
        $ls->save();
        return redirect()->route('expense.index')->with('message', 'Data stored successfully!');
    }

    public function show($id)
    {
        return view('expense::show');
    }

    public function edit($id)
    {
        $ls = LsExpenseCategory::find($id);
        return view('expense::category.edit_expense_category', compact('ls'));
    }

    public function update(Request $request, $id)
    {
        $ls = LsExpenseCategory::find($id);
        $ls->name = $request->name;
        $ls->description = $request->description;
        $ls->save();
        return redirect()->route('expense.index')->with('message', 'Data updated successfully!');
    }

    public function destroy($id)
    {
        $ls = LsExpenseCategory::find($id);
        $ls->delete();
        return redirect()->back()->with('message', 'Data deleted successfully!');
    }
    public function list()
    {

        $livestock = LsExpenseList::all();
        return view('expense::expenselist.all_expenselist', compact('livestock'));
    }
    public function createexpenselist()
    {
        $livestocks = LsExpenseCategory::all();
        return view('expense::expenselist.create_expenselist', compact('livestocks'));
    }
    public function addexpenselist(Request $request)
    {
        $livestock = new LsExpenseList;
        $livestock->owner_id = session('current_restaurant_id');
        $livestock->lsexpensecategory_id = $request->lsexpensecategory_id;
        $livestock->expenseid = $request->expenseid;
        $livestock->name = $request->name;
        $livestock->amount = $request->amount;
        $livestock->paid_amount = $request->paid_amount;
        $livestock->paid_by = $request->paid_by;
        $livestock->date = $request->date;
        $livestock->description = $request->description;
        $livestock->save();
        return redirect()->route('expense.allexpenselist')->with('message', 'Data stored successfully!');

    }
    public function editexpenselist($id)
    {
        $category = LsExpenseCategory::all();
        $livestock = LsExpenseList::find($id);
        return view('expense::expenselist.edit_expenselist', compact('livestock', 'category'));
    }
    public function updateexpenselist(Request $request, $id)
    {
        $livestock = LsExpenseList::find($id);
        $livestock->lsexpensecategory_id = $request->lsexpensecategory_id;
        $livestock->expenseid = $request->expenseid;
        $livestock->name = $request->name;
        $livestock->amount = $request->amount;
        $livestock->paid_amount = $request->paid_amount;
        $livestock->paid_by = $request->paid_by;
        $livestock->date = $request->date;
        $livestock->description = $request->description;
        $livestock->save();
        return redirect()->route('expense.allexpenselist')->with('message', 'Data updated successfully!');
    }
    public function deleteexpenselist($id)
    {
        $expenselist = LsExpenseList::find($id);
        $expenselist->delete();
        return redirect()->back()->with('message', 'Data deleted successfully!');
    }
    public function ExpensePayment($id)
    {
        $payment = ExpensePayment::all();
        $livestock = LsExpenselist::with('LsExpenseCategory')->find($id);
        return view('expense::expenselist.expensepayment', compact('livestock', 'payment'));
    }
    public function CreatePayment($id)
    {
        $expense = LsExpenseList::find($id);
        return view('expense::expenselist.create_expensepayment', compact('expense'));
    }
    public function AddPayment(Request $request, $id)
    {
        $payment = new ExpensePayment;
        $payment->owner_id = session('current_restaurant_id');
        $payment->lsexpenselist_id = $id;
        $payment->due_amount = $request->due_amount;
        $payment->paid_amount = $request->paid_amount;
        $payment->paid_by = $request->paid_by;
        $payment->cheque_no = $request->cheque_no;
        $payment->date = $request->date;
        $payment->description = $request->description;
        $payment->save();
        return redirect()->route('expense.expensepayment', $id)->with('message', 'Data stored successfully!');
    }
    public function DeletePayment($id)
    {
        $payment = ExpensePayment::find($id);
        $payment->delete();
        return redirect()->back()->with('message', 'Data deleted successfully!');
    }
}
