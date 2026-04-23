<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use App\Models\DebtPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DebtController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $debts = $user->debts()->with('payments')->orderBy('date', 'desc')->get();
        
        // Ringkasan untuk header index
        $totalDebtMasuk = $user->debts()->where('type', 'masuk')->sum('remaining_amount');
        $originalTotalDebtMasuk = $user->debts()->where('type', 'masuk')->sum('amount');
        $totalDebtKeluar = $user->debts()->where('type', 'keluar')->sum('remaining_amount');
        $originalTotalDebtKeluar = $user->debts()->where('type', 'keluar')->sum('amount');

        return view('debts.index', compact(
            'debts', 
            'totalDebtMasuk', 
            'originalTotalDebtMasuk', 
            'totalDebtKeluar', 
            'originalTotalDebtKeluar'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:masuk,keluar',
            'date' => 'required|date',
            'description' => 'nullable|string',
            'tenor' => 'nullable|integer|min:1',
            'due_day' => 'nullable|integer|min:1|max:31',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['remaining_amount'] = $validated['amount'];
        $validated['status'] = 'belum lunas';

        // Hitung cicilan otomatis jika ada tenor
        if ($request->filled('tenor')) {
            $validated['monthly_installment'] = $validated['amount'] / $validated['tenor'];
            $validated['remaining_tenor'] = $validated['tenor'];
        }

        Debt::create($validated);

        return redirect()->route('debts.index')->with('success', 'Hutang berhasil dicatat.');
    }

    public function pay(Request $request, Debt $debt)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1|max:' . $debt->remaining_amount,
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $debt->payments()->create($validated);

        $debt->remaining_amount -= $validated['amount'];
        
        // Kurangi sisa tenor jika ada
        if ($debt->remaining_tenor > 0) {
            $debt->remaining_tenor -= 1;
        }

        if ($debt->remaining_amount <= 0) {
            $debt->status = 'lunas';
            $debt->remaining_tenor = 0;
        }
        $debt->save();

        return redirect()->route('debts.index')->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function destroy(Debt $debt)
    {
        if ($debt->user_id !== Auth::id()) {
            abort(403);
        }

        $debt->delete();

        return redirect()->route('debts.index')->with('success', 'Hutang berhasil dihapus.');
    }
}
