<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;
use App\Models\WasteCategory;

class WargaController extends Controller
{
    private function authorizeWarga()
    {
        if (!auth()->check() || auth()->user()->role !== 'warga') {
            abort(403, 'Akses ditolak. Halaman khusus Warga.');
        }
    }

    public function dashboard()
    {
        $this->authorizeWarga();

        $warga = Auth::user();
        
        $stats = [
            'balance' => $warga->balance,
            'total_weight' => Transaction::where('user_id', $warga->id)->where('type', 'deposit')->sum('weight'),
            'total_earned' => Transaction::where('user_id', $warga->id)->where('type', 'deposit')->sum('amount'),
            'total_withdrawn' => Transaction::where('user_id', $warga->id)->where('type', 'withdrawal')->sum('amount'),
        ];

        $transactions = Transaction::with(['wasteCategory'])
            ->where('user_id', $warga->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $categories = WasteCategory::orderBy('name', 'asc')->get();

        return view('warga.dashboard', compact('warga', 'stats', 'transactions', 'categories'));
    }

    public function printPdf()
    {
        $this->authorizeWarga();
        $warga = Auth::user();
        
        $stats = [
            'balance' => $warga->balance,
            'total_weight' => Transaction::where('user_id', $warga->id)->where('type', 'deposit')->sum('weight'),
            'total_earned' => Transaction::where('user_id', $warga->id)->where('type', 'deposit')->sum('amount'),
            'total_withdrawn' => Transaction::where('user_id', $warga->id)->where('type', 'withdrawal')->sum('amount'),
        ];

        $transactions = Transaction::with(['wasteCategory'])
            ->where('user_id', $warga->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('warga.pdf', compact('warga', 'stats', 'transactions'));
        return $pdf->download('Buku_Tabungan_' . $warga->nik . '.pdf');
    }
}
