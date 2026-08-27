<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarReturn;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturnController extends Controller
{
    // Form Input Plat Nomor Pengembalian (jika diakses via halaman khusus)
    public function index()
    {
        return view('user.return');
    }

    // Proses Verifikasi Plat, Pengembalian & Kalkulasi Biaya Akhir
    public function process(Request $request)
    {
        $request->validate([
            'rental_id'     => 'required|exists:rentals,id',
            'license_plate' => 'required|string',
            'return_date'   => 'required|date',
            'return_time'   => 'required',
        ]);

        // 1. Ambil data sewa milik user yang sedang aktif
        $rental = Rental::with('car')
            ->where('id', $request->rental_id)
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->first();

        if (!$rental) {
            return back()->withErrors([
                'return_error' => 'Data sewa tidak valid atau unit mobil ini sudah pernah dikembalikan.'
            ]);
        }

        // 2. Verifikasi kesesuaian Nomor Plat (Hapus spasi & case-insensitive)
        $inputPlate  = strtoupper(str_replace(' ', '', $request->license_plate));
        $actualPlate = strtoupper(str_replace(' ', '', $rental->car->license_plate));

        // KODE BARU (Tanpa Menampilkan Plat Nomor Asli)
        if ($inputPlate !== $actualPlate) {
            return back()->withErrors([
                'return_error' => 'Nomor plat yang Anda masukkan tidak sesuai. Silakan periksa kembali nomor plat fisik pada unit mobil Anda.'
            ]);
        }

        // 3. Kalkulasi Durasi Jam (24 Jam Dasar + Tambahan 10% per Jam Lebih)
        $start = Carbon::parse($rental->start_date);
        $returnDateTime = Carbon::parse($request->return_date . ' ' . $request->return_time . ':00');

        if ($returnDateTime < $start) {
            return back()->withErrors([
                'return_error' => 'Waktu pengembalian tidak boleh sebelum waktu mulai sewa.'
            ]);
        }

        // Menghitung selisih jam bulat ke atas
        $totalHours = ceil($start->floatDiffInHours($returnDateTime));
        if ($totalHours <= 0) {
            $totalHours = 1;
        }

        $dailyRate = $rental->car->rental_rate_per_day;
        $hourlyExtraRate = $dailyRate * 0.05; // 10% per jam lebihnya

        if ($totalHours <= 24) {
            $days = 1;
            $extraHours = 0;
            $totalFee = $dailyRate;
        } else {
            $days = intdiv($totalHours, 24);
            $extraHours = $totalHours % 24;

            // Jika kelebihan jam >= 10 jam, dibulatkan menjadi 1 hari penuh
            if ($extraHours >= 10) {
                $days += 1;
                $extraHours = 0;
                $totalFee = $days * $dailyRate;
            } else {
                $totalFee = ($days * $dailyRate) + ($extraHours * $hourlyExtraRate);
            }
        }

        // 4. Simpan ke tabel car_returns
        $carReturn = CarReturn::create([
            'rental_id'   => $rental->id,
            'return_date' => $returnDateTime->format('Y-m-d H:i:s'),
            'total_days'  => $days,
            'total_fee'   => $totalFee,
        ]);

        // 5. Update status sewa dan ketersediaan armada
        $rental->update(['status' => 'returned']);
        $rental->car->update(['status' => 'available']);

        return redirect()->route('user.return.invoice', $carReturn->id)->with('success', 'Mobil berhasil diverifikasi dan dikembalikan.');
    }

    // Tampilkan Struk / Invoice Hasil Pengembalian
    public function invoice($id)
    {
        $carReturn = CarReturn::with(['rental.car', 'rental.user'])->findOrFail($id);

        // Izinkan akses jika ID cocok ATAU jika role pengguna adalah admin
        if ($carReturn->rental->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Akses tidak diizinkan.');
        }

        $start = Carbon::parse($carReturn->rental->start_date);
        $returnDate = Carbon::parse($carReturn->return_date);

        $totalHours = ceil($start->floatDiffInHours($returnDate));
        if ($totalHours <= 0) $totalHours = 1;

        $dailyRate = $carReturn->rental->car->rental_rate_per_day;
        $hourlyExtraRate = $dailyRate * 0.05;

        if ($totalHours <= 24) {
            $baseDays = 1;
            $extraHours = 0;
            $baseFee = $dailyRate;
            $extraFee = 0;
        } else {
            $baseDays = intdiv($totalHours, 24);
            $extraHours = $totalHours % 24;

            if ($extraHours >= 10) {
                $baseDays += 1;
                $extraHours = 0;
                $baseFee = $baseDays * $dailyRate;
                $extraFee = 0;
            } else {
                $baseFee = $baseDays * $dailyRate;
                $extraFee = $extraHours * $hourlyExtraRate;
            }
        }

        return view('user.invoice', compact('carReturn', 'totalHours', 'baseDays', 'extraHours', 'baseFee', 'extraFee', 'hourlyExtraRate'));
    }

    // ==========================================
    // SISI ADMIN: REKAPITULASI PENGEMBALIAN & PENDAPATAN
    // ==========================================

    public function adminIndex(Request $request)
    {
        $query = CarReturn::with(['rental.user', 'rental.car']);

        // 1. Filter Pencarian (Nama Penyewa, No. Invoice, Plat Nomor, atau Model Mobil)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('id', 'LIKE', "%{$search}%")
                    ->orWhereHas('rental.user', function ($u) use ($search) {
                        $u->where('name', 'LIKE', "%{$search}%")
                            ->orWhere('phone_number', 'LIKE', "%{$search}%");
                    })->orWhereHas('rental.car', function ($c) use ($search) {
                        $c->where('brand', 'LIKE', "%{$search}%")
                            ->orWhere('model', 'LIKE', "%{$search}%")
                            ->orWhere('license_plate', 'LIKE', "%{$search}%");
                    });
            });
        }

        // 2. Filter Berdasarkan Rentang Tanggal Pengembalian
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('return_date', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        // Metrik Ringkasan
        $totalRevenue = CarReturn::sum('total_fee');
        $totalReturned = CarReturn::count();

        /** @var \Illuminate\Pagination\LengthAwarePaginator $returns */
        $returns = $query->latest('return_date')->paginate(10)->appends($request->query());

        return view('admin.returns', compact('returns', 'totalRevenue', 'totalReturned'));
    }
}
