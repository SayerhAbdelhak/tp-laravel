<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{

    public function index(Request $request)
    {
        $query = Loan::query();

        // --- Filtering ---
        if ($request->filled('returned')) {
            $query->where('returned', $request->returned); // 0 or 1
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status); // active, returned, overdue
        }

        if ($request->filled('borrower_name')) {
            $query->where('borrower_name', 'like', '%' . $request->borrower_name . '%');
        }

        if ($request->filled('book_title')) {
            $query->where('book_title', 'like', '%' . $request->book_title . '%');
        }

        // --- Sorting ---
        $column = $request->query('column', 'borrowed_at'); // default sort column
        $sort = $request->query('sort', 'desc');           // default sort direction
        $query->orderBy($column, $sort);

        // --- Pagination ---
        $perPage = $request->query('per_page', 5); // default 5 per page
        $loans = $query->paginate($perPage);

        return response()->json([
            'message' => 'Loans list',
            'data' => $loans
        ], 200);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'borrower_name' => 'required|string',
            'borrower_email' => 'required|email',
            'book_title' => 'required|string',
            'borrowed_at' => 'required|date',
            'due_date' => 'required|date',
            'status' => 'in:active,returned,overdue'
        ]);

        $loan = Loan::create($validated);

        return response()->json([
            'message' => 'Loan created',
            'data' => $loan
        ], 201);
    }


    public function show($id)
    {
        $loan = Loan::find($id);

        if (!$loan) {
            return response()->json([
                'message' => 'Loan not found',
                'data' => null
            ], 404);
        }

        return response()->json([
            'message' => 'Loan found',
            'data' => $loan
        ], 200);
    }


    public function update(Request $request, $id)
    {
        $loan = Loan::find($id);

        if (!$loan) {
            return response()->json([
                'message' => 'Loan not found',
                'data' => null
            ], 404);
        }

        $validated = $request->validate([
            'borrower_name' => 'string',
            'borrower_email' => 'email',
            'book_title' => 'string',
            'borrowed_at' => 'date',
            'due_date' => 'date',
            'returned' => 'boolean',
            'status' => 'in:active,returned,overdue'
        ]);

        $loan->update($validated);

        return response()->json([
            'message' => 'Loan updated',
            'data' => $loan
        ], 200);
    }


    public function destroy($id)
    {
        $loan = Loan::find($id);

        if (!$loan) {
            return response()->json([
                'message' => 'Loan not found',
                'data' => null
            ], 404);
        }

        $loan->delete();

        return response()->json([
            'message' => 'Loan deleted',
            'data' => null
        ], 204);
    }


    public function returnLoan($id)
    {
        $loan = Loan::find($id);

        if (!$loan) {
            return response()->json([
                'message' => 'Loan not found',
                'data' => null
            ], 404);
        }

        $loan->returned = true;
        $loan->status = 'returned';
        $loan->save();

        return response()->json([
            'message' => 'Loan returned',
            'data' => $loan
        ], 200);
    }

}