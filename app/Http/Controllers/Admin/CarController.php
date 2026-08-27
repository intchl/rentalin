<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $query = Car::with(['rentals' => function ($q) {
            $q->where('status', 'active');
        }]);

        // Filter Pencarian (Merek, Model, atau Plat Nomor)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('brand', 'LIKE', "%{$search}%")
                    ->orWhere('model', 'LIKE', "%{$search}%")
                    ->orWhere('license_plate', 'LIKE', "%{$search}%");
            });
        }

        // Filter Merek
        if ($request->filled('brand')) {
            $query->where('brand', $request->brand);
        }

        // Filter Status Ketersediaan
        if ($request->filled('status')) {
            if ($request->status === 'available') {
                $query->whereDoesntHave('rentals', function ($q) {
                    $q->where('status', 'active');
                });
            } elseif ($request->status === 'rented') {
                $query->whereHas('rentals', function ($q) {
                    $q->where('status', 'active');
                });
            }
        }

        /** @var \Illuminate\Pagination\LengthAwarePaginator $cars */
        $cars = $query->latest()->paginate(10)->appends($request->query());
        $brands = Car::select('brand')->distinct()->pluck('brand');

        return view('admin.cars', compact('cars', 'brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'brand'               => 'required|string|max:100',
            'model'               => 'required|string|max:100',
            'license_plate'       => 'required|string|max:20|unique:cars,license_plate',
            'rental_rate_per_day' => 'required|numeric|min:0',
            'image'               => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
        ], [
            'license_plate.unique' => 'Nomor plat mobil ini sudah terdaftar di sistem.',
            'image.image'          => 'File yang diunggah harus berupa gambar.',
            'image.max'            => 'Ukuran foto mobil maksimal 2 MB.',
        ]);

        $imageName = null;

        // 1. Jika ada upload foto baru
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '_' . strtolower(str_replace(' ', '_', $request->model)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('img/cars'), $imageName);
        } else {
            // 2. Jika tidak upload foto, cari foto dari unit lain yang modelnya sama
            $existingSameModel = Car::where('model', trim($request->model))
                ->whereNotNull('image')
                ->where('image', '!=', '')
                ->first();

            if ($existingSameModel) {
                $imageName = $existingSameModel->image;
            }
        }

        Car::create([
            'brand'               => trim($request->brand),
            'model'               => trim($request->model),
            'license_plate'       => strtoupper(trim($request->license_plate)),
            'rental_rate_per_day' => $request->rental_rate_per_day,
            'image'               => $imageName,
            'status'              => 'available',
        ]);

        return redirect()->route('admin.cars.index')->with('success', 'Armada mobil baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $car = Car::findOrFail($id);

        $request->validate([
            'brand'               => 'required|string|max:100',
            'model'               => 'required|string|max:100',
            'license_plate'       => 'required|string|max:20|unique:cars,license_plate,' . $car->id,
            'rental_rate_per_day' => 'required|numeric|min:0',
            'image'               => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
        ], [
            'license_plate.unique' => 'Nomor plat mobil ini sudah digunakan oleh unit lain.',
        ]);

        $imageName = $car->image;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '_' . strtolower(str_replace(' ', '_', $request->model)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('img/cars'), $imageName);
        }

        $car->update([
            'brand'               => trim($request->brand),
            'model'               => trim($request->model),
            'license_plate'       => strtoupper(trim($request->license_plate)),
            'rental_rate_per_day' => $request->rental_rate_per_day,
            'image'               => $imageName,
        ]);

        return redirect()->route('admin.cars.index')->with('success', 'Data armada berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $car = Car::with('rentals')->findOrFail($id);

        // 1. Cegah unit dihapus jika sedang disewa aktif
        if ($car->rentals()->where('status', 'active')->exists()) {
            return back()->withErrors([
                'delete_error' => 'Unit mobil tidak dapat dihapus karena saat ini sedang aktif disewa.'
            ]);
        }

        $imageName = $car->getRawOriginal('image'); // Ambil nilai asli kolom image di DB tanpa trigger accessor

        // 2. Cek apakah ada unit mobil LAIN yang masih memakai file foto yang sama
        if ($imageName) {
            $isImageUsedByOthers = Car::where('image', $imageName)
                ->where('id', '!=', $car->id)
                ->exists();

            // 3. Hapus file fisik dari disk HANYA jika tidak ada mobil lain yang menggunakannya
            if (!$isImageUsedByOthers) {
                $imagePath = public_path('img/cars/' . $imageName);
                if (File::exists($imagePath)) {
                    File::delete($imagePath);
                }
            }
        }

        // 4. Hapus data mobil dari database
        $car->delete();

        return redirect()->route('admin.cars.index')->with('success', 'Unit armada berhasil dihapus dari sistem.');
    }
}
