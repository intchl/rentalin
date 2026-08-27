<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RentalController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'brand'      => 'required|string',
            'model'      => 'required|string',
            'start_date' => 'required',
            'end_date'   => 'required',
        ]);

        // Format input waktu menjadi format datetime standar database
        $startDate = Carbon::parse($request->start_date)->format('Y-m-d H:i:s');
        $endDate   = Carbon::parse($request->end_date)->format('Y-m-d H:i:s');

        // Validasi urutan waktu
        if ($endDate <= $startDate) {
            return back()->withErrors([
                'booking_error' => 'Waktu selesai sewa harus lebih lama dari waktu mulai sewa.'
            ]);
        }

        // Cari unit mobil yang TIDAK BENTROK jadwal operasionalnya
        $availableCar = Car::where('brand', $request->brand)
            ->where('model', $request->model)
            ->whereDoesntHave('rentals', function ($query) use ($startDate, $endDate) {
                $query->where('status', 'active')
                    ->where(function ($q) use ($startDate, $endDate) {
                        $q->where('start_date', '<', $endDate)
                            ->where('end_date', '>', $startDate);
                    });
            })
            ->first();

        // Jika semua unit mobil pada brand & model tersebut penuh pada jam tersebut
        if (!$availableCar) {
            return back()->withErrors([
                'booking_error' => 'Maaf, semua unit ' . $request->brand . ' ' . $request->model . ' sudah penuh pada jadwal ' . date('d M Y, H:i', strtotime($startDate)) . ' s/d ' . date('d M Y, H:i', strtotime($endDate)) . '. Silakan pilih jam atau tanggal lain.'
            ]);
        }

        // Simpan Data Peminjaman
        Rental::create([
            'user_id'    => Auth::id(),
            'car_id'     => $availableCar->id,
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'status'     => 'active',
        ]);

        return redirect()->route('user.rentals')->with('success', 'Pemesanan berhasil! Unit ' . $availableCar->brand . ' ' . $availableCar->model . ' (' . $availableCar->license_plate . ') telah diamankan.');
    }

    public function myRentals()
    {
        $rentals = Rental::with('car')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.rentals', compact('rentals'));
    }

    // ==========================================
    // SISI ADMIN: PEMANTAUAN SEWA AKTIF
    // ==========================================

    public function adminIndex(Request $request)
    {
        $query = Rental::with(['user', 'car'])
            ->where('status', 'active');

        // Filter Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($u) use ($search) {
                    $u->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('phone_number', 'LIKE', "%{$search}%");
                })->orWhereHas('car', function ($c) use ($search) {
                    $c->where('brand', 'LIKE', "%{$search}%")
                        ->orWhere('model', 'LIKE', "%{$search}%")
                        ->orWhere('license_plate', 'LIKE', "%{$search}%");
                });
            });
        }

        // Filter Batas Waktu (Overdue vs On Schedule)
        if ($request->filled('time_status')) {
            $now = Carbon::now();
            if ($request->time_status === 'overdue') {
                $query->where('end_date', '<', $now);
            } elseif ($request->time_status === 'ongoing') {
                $query->where('end_date', '>=', $now);
            }
        }

        /** @var \Illuminate\Pagination\LengthAwarePaginator $rentals */
        $rentals = $query->latest('start_date')->paginate(10)->appends($request->query());

        $totalActive = Rental::where('status', 'active')->count();
        $totalOverdue = Rental::where('status', 'active')->where('end_date', '<', Carbon::now())->count();

        return view('admin.rentals', compact('rentals', 'totalActive', 'totalOverdue'));
    }
}
