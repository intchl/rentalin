<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home(Request $request)
    {
        $today = Carbon::today()->toDateString();
        $query = Car::query();

        // 1. Filter Merek
        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        // 2. Filter Model
        if ($request->filled('model')) {
            $query->where('model', 'like', '%' . $request->model . '%');
        }

        // 3. Hitung unit yang ready khusus hari ini (tidak ada rental aktif hari ini)
        $carsQuery = $query->select('brand', 'model', 'rental_rate_per_day')
            ->selectRaw('COUNT(*) as total_units')
            ->selectRaw("
                SUM(
                    CASE WHEN NOT EXISTS (
                        SELECT 1 FROM rentals 
                        WHERE rentals.car_id = cars.id 
                        AND rentals.status = 'active'
                        AND '{$today}' BETWEEN rentals.start_date AND rentals.end_date
                    ) THEN 1 ELSE 0 END
                ) as ready_today_units
            ")
            ->selectRaw('MIN(id) as sample_id')
            ->groupBy('brand', 'model', 'rental_rate_per_day');

        // 4. Filter Status (Jika user memilih filter ketersediaan)
        if ($request->filled('status')) {
            if ($request->status === 'available') {
                $carsQuery->having('ready_today_units', '>', 0);
            } elseif ($request->status === 'rented') {
                $carsQuery->having('ready_today_units', '=', 0);
            }
        }

        $cars = $carsQuery->get();
        $brands = Car::select('brand')->distinct()->pluck('brand');

        return view('user.index', compact('cars', 'brands'));
    }
}
