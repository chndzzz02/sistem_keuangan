<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Account;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;


class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('category', 'account')
            ->where('user_id', Auth::id())
            ->orderBy('date', 'desc')
            ->paginate(10);

        $allTransactions = Transaction::where('user_id', Auth::id())->get();

        $grouped = $allTransactions->groupBy(function ($tx) {
            return \Carbon\Carbon::parse($tx->date)->format('M Y');
        });

        $chartLabels = $grouped->keys()->toArray();

        $incomeData = [];
        $expenseData = [];

        foreach ($chartLabels as $label) {
            $incomeData[] = $grouped[$label]->where('type', 'income')->sum('amount');
            $expenseData[] = $grouped[$label]->where('type', 'expense')->sum('amount');
        }

        // Opsional: juga kirim total pemasukan & pengeluaran untuk layout
        $totalPemasukan = $allTransactions->where('type', 'income')->sum('amount');
        $totalPengeluaran = $allTransactions->where('type', 'expense')->sum('amount');

        return view('transactions.index', compact(
            'transactions',
            'chartLabels',
            'incomeData',
            'expenseData',
            'totalPemasukan',
            'totalPengeluaran'
        ));
    }


    public function create()
    {
        $accounts = Account::where('user_id', Auth::id())->get();
        $categories = Category::all();

        return view('transactions.create', compact('accounts', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'type' => 'required|in:income,expense',
            'status' => 'required|in:pending,completed,failed',
            'payment_method' => 'nullable|string',
        ]);

        $data['user_id'] = Auth::id();

        // Perbaikan saldo akun
        $account = Account::findOrFail($data['account_id']);
        if ($data['type'] === 'income') {
            $account->balance += $data['amount'];
        } elseif ($data['type'] === 'expense') {
            $account->balance -= $data['amount'];
        }
        $account->save();

        Transaction::create($data);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $transaction = Transaction::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $accounts = Account::where('user_id', auth()->id())->get();
        $categories = Category::all();

        return view('transactions.edit', compact('transaction', 'accounts', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $data = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'type' => 'required|in:income,expense',
            'status' => 'required|in:pending,completed,failed',
            'payment_method' => 'nullable|string',
        ]);

        $account = Account::findOrFail($data['account_id']);

        // Koreksi saldo akun
        if ($transaction->type === 'income') {
            $account->balance -= $transaction->amount; // Kurangi saldo lama
        } else {
            $account->balance += $transaction->amount;
        }

        if ($data['type'] === 'income') {
            $account->balance += $data['amount']; // Tambah saldo baru
        } else {
            $account->balance -= $data['amount'];
        }

        $account->save();
        $transaction->update($data);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $transaction = Transaction::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        // Kembalikan saldo akun sebelum menghapus transaksi
        $account = Account::findOrFail($transaction->account_id);
        if ($transaction->type === 'income') {
            $account->balance -= $transaction->amount;
        } else {
            $account->balance += $transaction->amount;
        }
        $account->save();

        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }
    //controller untuk transaksi chart
    public function transactionChartData()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->selectRaw("DATE_FORMAT(date, '%Y-%m') as month, type, SUM(amount) as total")
            ->groupBy('month', 'type')
            ->orderBy('month')
            ->get();

        return response()->json($transactions);
    }

    public function transactionChart()
    {
        return view('transactions.chart');
    }

    //controller untuk menampilkan gafik
    public function chart()
    {
        $transactions = Transaction::where('user_id', Auth::id())->get();

        $grouped = $transactions->groupBy(function ($tx) {
            return \Carbon\Carbon::parse($tx->date)->format('M Y');
        });

        $chartLabels = $grouped->keys()->toArray();
        $incomeData = [];
        $expenseData = [];

        foreach ($chartLabels as $label) {
            $incomeData[] = $grouped[$label]->where('type', 'income')->sum('amount');
            $expenseData[] = $grouped[$label]->where('type', 'expense')->sum('amount');
        }

        return view('transactions.chart', compact('chartLabels', 'incomeData', 'expenseData'));
    }
}
