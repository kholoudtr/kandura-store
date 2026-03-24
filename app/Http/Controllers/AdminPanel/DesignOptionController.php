<?php

namespace App\Http\Controllers\AdminPanel;

use App\Http\Controllers\Controller;
use App\Http\Requests\DesignOptionRequest;
use App\Models\DesignOption;
use App\Services\DesignOptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Policies\DesignOptionPolicy;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class DesignOptionController extends Controller
{
    use AuthorizesRequests;
    protected $service;
    public function __construct(DesignOptionService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $options = $this->service->list();
        return view('admin.ListDesignOption' , compact('options'));
    }

    public function create()
    {
        $this->authorize('create',DesignOption::class);
        return view('admin.CreateDesignoption');
    }

    public function store(DesignOptionRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('images'))
         {
            $data['images'] = $request->file('images');
        }
        $this->service->create($data);
        return redirect()->route('design-options.index');
    }

    // public function edit(Design_option $designOption)
    // {
    //     return view('admin.design-options.edit', compact('designOption'));
    // }

    // public function update(DesignOptionRequest $request ,Design_option $designOption)
    // {
    //     $data = $request->validated();
    //      if ($request->hasFile('image')) {
    //         $data['image'] = $request->file('image')->store('design-options', 'public');
    //     }

    //     $this->service->update($designOption, $data);

    //     return redirect()->route('admin.design-options.index')
    //         ->with('success', 'Design Option updated successfully');
    // }

    // public function destroy(Design_option $designOption)
    // {
    //     $this->service->delete($designOption);
    //     return redirect()->route('admin.design-options.index')
    //         ->with('success', 'Design Option updated successfully');
    // }
}
