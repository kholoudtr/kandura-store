<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Measurement;
use App\Models\DesignOption;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\services\AdminDesignService;

class AdminDesignController extends Controller
{
    protected $service;
    public function __construct(AdminDesignService $service)
    {
        $this->service = $service;
    }
    public function index(Request $request)
    { $filters = $request->all();

        $designs = $this->service->viewAll($filters);
        $sizes   = Measurement::all();
        // $options = DesignOption::select('name')->distinct()->get();
        $options = DesignOption::whereHas('designs')->get();


        return view('admin.listDesign', compact('designs', 'sizes', 'options'));
   }
}
