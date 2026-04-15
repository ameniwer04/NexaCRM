<?php
namespace App\Http\Controllers;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        return response()->json(Expense::orderByDesc('expense_id')->get());
    }

   public function store(Request $request)
{
    try {
        $expense = Expense::create([
            'expense_date'           => $request->input('expense_date', now()->toDateString()),
            'expense_clientid'       => $request->input('expense_clientid'),
            'expense_projectid'      => $request->input('expense_projectid'),
            'expense_creatorid'      => auth('api')->id(),
            'expense_categoryid'     => $request->input('expense_categoryid', 1),
            'expense_amount'         => $request->input('expense_amount', 0),
            'expense_description'    => $request->input('expense_description', ''),
            'expense_type'           => $request->input('expense_type', 'expense'),
            'expense_billable'       => $request->input('expense_billable', 'no'),
            'expense_billing_status' => 'not_billed',
            'expense_recurring'      => 'no',
            'expense_cron_status'    => 'none',
        ]);
        return response()->json($expense, 201);
    } catch (\Exception $e) {
        return response()->json([
            'error'   => $e->getMessage(),
            'details' => $e->getTraceAsString()
        ], 500);
    }
}

    public function destroy($id)
    {
        Expense::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
