<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Rental;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Total seluruh unit armada mobil
        $totalCars = Car::count();

        // 2. Mobil yang sedang berstatus aktif disewa (tidak duplikat unit)
        $rentedCars = Rental::where('status', 'active')
            ->distinct('car_id')
            ->count('car_id');

        // 3. Mobil yang siap/tersedia untuk disewa
        $availableCars = max(0, $totalCars - $rentedCars);

        // 4. Total seluruh transaksi sewa yang pernah terjadi
        $totalTransactions = Rental::count();

        // 5. Riwayat transaksi sewa terbaru untuk tabel aktivitas
        $recentRentals = Rental::with(['car', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCars',
            'rentedCars',
            'availableCars',
            'totalTransactions',
            'recentRentals'
        ));
    }
}
