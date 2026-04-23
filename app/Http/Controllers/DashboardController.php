<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Debt;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Ringkasan Hutang (Saya berhutang ke orang lain)
        $totalDebtMasuk = $user->debts()->where('type', 'masuk')->sum('remaining_amount');
        $originalTotalDebtMasuk = $user->debts()->where('type', 'masuk')->sum('amount');
        
        // Ringkasan Piutang (Orang lain berhutang ke saya)
        $totalDebtKeluar = $user->debts()->where('type', 'keluar')->sum('remaining_amount');
        $originalTotalDebtKeluar = $user->debts()->where('type', 'keluar')->sum('amount');

        // Hutang yang baru ditambahkan
        $recentDebts = $user->debts()->latest()->take(5)->get();

        // Statistik Status
        $lunasCount = $user->debts()->where('status', 'lunas')->count();
        $belumLunasCount = $user->debts()->where('status', 'belum lunas')->count();

        // Data Chart: Pertumbuhan Hutang & Piutang (Bulan Berjalan)
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();
        $currentMonthName = Carbon::now()->translatedFormat('F Y');

        $debtsThisMonth = $user->debts()
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->get();

        $chartLabels = [];
        $chartMasuk = [];
        $chartKeluar = [];

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $formattedDate = $date->format('Y-m-d');
            $chartLabels[] = $date->format('d'); // Hanya tanggal untuk menghemat ruang
            
            $chartMasuk[] = $debtsThisMonth
                ->where('type', 'masuk')
                ->filter(function ($d) use ($formattedDate) {
                    return $d->date->format('Y-m-d') === $formattedDate;
                })
                ->sum('amount');
                
            $chartKeluar[] = $debtsThisMonth
                ->where('type', 'keluar')
                ->filter(function ($d) use ($formattedDate) {
                    return $d->date->format('Y-m-d') === $formattedDate;
                })
                ->sum('amount');
        }

        return view('dashboard', compact(
            'totalDebtMasuk', 
            'originalTotalDebtMasuk',
            'totalDebtKeluar', 
            'originalTotalDebtKeluar',
            'recentDebts',
            'lunasCount', 
            'belumLunasCount',
            'chartLabels', 
            'chartMasuk', 
            'chartKeluar',
            'currentMonthName'
        ));
    }
}
