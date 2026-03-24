<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\City;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::latest()->paginate(10);
        return view('admin.city', compact('cities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_ar' => 'required|string',
            'name_en' => 'required|string',
        ]);

        City::create([
            'name' => [
                'ar' => $request->name_ar,
                'en' => $request->name_en,
            ]
        ]);

        return redirect()->back()->with('success', 'City added successfully');
    }

    public function destroy(City $city)
    {
        $city->delete();
        return redirect()->back()->with('success', 'City deleted successfully');
    }
}
