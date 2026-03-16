<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;


class AccountController extends Controller
{

    //method untuk menampilkan daftar akun
    public function index()
    {
        $accounts = Account::where('user_id', Auth::id())->get();
        return view('accounts.index', compact('accounts'));
    }

    //method untuk menampilkan form tambah akun
    public function create()
    {
        return view('accounts.create');
    }

    //method untuk menyimpan akun baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'balance' => 'required|numeric',
        ]);

        $data['user_id'] = Auth::id();

        Account::create($data);

        return redirect()->route('accounts.index')->with('success', 'Akun berhasil ditambahkan.');
    }

    //method untuk menampilkan detail akun dan transaksi terkait
    public function show(Account $account)
    {
        $transactions = $account->transactions()->with('category')->latest()->get();

        return view('accounts.show', compact('account', 'transactions'));
    }

    public function edit($id)
    {
        $account = Account::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('accounts.edit', compact('account'));
    }

    public function update(Request $request, $id)
    {
        $account = Account::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'balance' => 'required|numeric',
        ]);

        $account->update($data);

        return redirect()->route('accounts.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $account = Account::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $account->delete();

        return redirect()->route('accounts.index')->with('success', 'Akun berhasil dihapus.');
    }

    public function exportPdf(Account $account)
{
    $transactions = $account->transactions()->with('category')->get();

    $pdf = Pdf::loadView('accounts.pdf', [
        'account' => $account,
        'transactions' => $transactions,
    ]);

    return $pdf->download('Detail-Akun-' . $account->name . '.pdf');
}
}


