<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount(['rentals as total_rentals', 'rentals as active_rentals' => function ($q) {
            $q->where('status', 'active');
        }])->where('role', '!=', 'admin');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('phone_number', 'LIKE', "%{$search}%")
                    ->orWhere('sim_number', 'LIKE', "%{$search}%")
                    ->orWhere('driver_license_number', 'LIKE', "%{$search}%")
                    ->orWhere('address', 'LIKE', "%{$search}%");
            });
        }

        $totalCustomers = User::where('role', '!=', 'admin')->count();
        $activeRenters = User::where('role', '!=', 'admin')
            ->whereHas('rentals', fn($q) => $q->where('status', 'active'))
            ->count();

        /** @var \Illuminate\Pagination\LengthAwarePaginator $users */
        $users = $query->latest()->paginate(10)->appends($request->query());

        return view('admin.users', compact('users', 'totalCustomers', 'activeRenters'));
    }
}
