<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CityListController extends Controller
{
        public function index(Request $request)
    {
        $cities = City::all()->map(function ($city) {
            return [
                'id'   => $city->id,
                'name_ar' => $city->getTranslation('name', 'ar'),
                'name_en' => $city->getTranslation('name', 'en'),
            ];
        });

        return $this->success($cities, "Cities fetched successfully");
    }

}
