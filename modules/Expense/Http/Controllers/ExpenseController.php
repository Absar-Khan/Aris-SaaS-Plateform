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
        try {
            $request->validate([
                'name' => 'required|string',
                'description' => 'nullable|string',
            ]);

            $ls = new LsExpenseCategory;
            $ls->owner_id = session('current_restaurant_id');
            $ls->name = $request->name;
            $ls->description = $request->description;
            $ls->save();

            $notify = [
                'message' => 'Data stored successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('expense.index')->with($notify);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Validation failed
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            // Other exceptions
            $notify = [
                'message' => 'Error storing data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->back()->withInput()->with($notify);
        }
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
        try {
            $request->validate([
                'name' => 'required|string',
                'description' => 'nullable|string',
            ]);

            $ls = LsExpenseCategory::find($id);

            if (!$ls) {
                throw new \Exception('Expense category not found.');
            }

            $ls->name = $request->name;
            $ls->description = $request->description;
            $ls->save();

            $notify = [
                'message' => 'Data updated successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('expense.index')->with($notify);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Validation failed
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            // Other exceptions
            $notify = [
                'message' => 'Error updating data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->back()->withInput()->with($notify);
        }
    }

    public function destroy($id)
    {
        try {
            $ls = LsExpenseCategory::find($id);

            if (!$ls) {
                throw new \Exception('Expense category not found.');
            }

            $ls->delete();

            $notify = [
                'message' => 'Data deleted successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->back()->with($notify);
        }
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
        try {
            $request->validate([
                'lsexpensecategory_id' => 'required|exists:ls_expense_categories,id',
                'expenseid' => 'required|string',
                'name' => 'required|string',
                'amount' => 'required|numeric',
                'paid_amount' => 'required|numeric',
                'paid_by' => 'required|string',
                'date' => 'required|date',
                'description' => 'nullable|string',
            ]);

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

            $notify = [
                'message' => 'Data stored successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('expense.allexpenselist')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error storing data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->back()->withInput()->with($notify);
        }
    }

    public function editexpenselist($id)
    {
        $category = LsExpenseCategory::all();
        $livestock = LsExpenseList::find($id);
        return view('expense::expenselist.edit_expenselist', compact('livestock', 'category'));
    }
    public function updateexpenselist(Request $request, $id)
    {
        try {
            $request->validate([
                'lsexpensecategory_id' => 'required|exists:ls_expense_categories,id',
                'expenseid' => 'required|string',
                'name' => 'required|string',
                'amount' => 'required|numeric',
                'paid_amount' => 'required|numeric',
                'paid_by' => 'required|string',
                'date' => 'required|date',
                'description' => 'nullable|string',
            ]);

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

            $notify = [
                'message' => 'Data updated successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('expense.allexpenselist')->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error updating data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->back()->withInput()->with($notify);
        }
    }

    public function deleteexpenselist($id)
    {
        try {
            $expenselist = LsExpenseList::find($id);

            if (!$expenselist) {
                throw new \Exception('Expense List not found.');
            }

            $expenselist->delete();

            $notify = [
                'message' => 'Data deleted successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->back()->with($notify);
        }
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
        try {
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

            $notify = [
                'message' => 'Data stored successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->route('expense.expensepayment', $id)->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error storing data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->route('expense.expensepayment', $id)->with($notify);
        }
    }

    public function DeletePayment($id)
    {
        try {
            $payment = ExpensePayment::find($id);
            $payment->delete();

            $notify = [
                'message' => 'Data deleted successfully!',
                'alert-type' => 'success'
            ];

            return redirect()->back()->with($notify);
        } catch (\Exception $e) {
            $notify = [
                'message' => 'Error deleting data: ' . $e->getMessage(),
                'alert-type' => 'error'
            ];

            return redirect()->back()->with($notify);
        }
    }

}
