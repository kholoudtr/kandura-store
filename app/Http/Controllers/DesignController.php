<?php

namespace App\Http\Controllers;

use App\Models\Design;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\services\users\DesignService;
use App\Http\Resources\DesignResource;
use App\Http\Requests\CreateDesignRequest;
use App\Http\Requests\UpdateDesignRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class DesignController extends Controller
{
    use AuthorizesRequests;
    protected $service;

    public function __construct(DesignService $service)
    {
        $this->service = $service;
    }

    public function create(CreateDesignRequest $request)
    {
        $data = $request->validated();
        $design = $this->service->create(Auth::user(),$data);

        return $this->success(new DesignResource($design));
    }

     public function update(UpdateDesignRequest $request, Design $design)
    {
        $this->authorize('update', $design);

        $data = $request->validated();

        $design = $this->service->update($design, $data);

        return $this->success(new DesignResource($design));
    }

    public function delete(Design $design)
    {
        $this->authorize('delete', $design);

        $this->service->deleteDesign($design);

        return $this->success(new DesignResource($design));
    }

    public function getAll()
    {
        $user = Auth::user();
        $design = $this->service->getUserDesign($user);
        return $this->success(DesignResource::collection($design));

    }

     public function browseOthers(Request $request)
    {
        $user = $request->user();
        $filters = $request->only([
            'search', 'min_price', 'max_price', 'size', 'option', 'creator'
        ]);

        $designs = $this->service->browseOthersDesigns($user, $filters);

        return response()->json([
            'success' => true,
            'message' => 'Other users designs retrieved successfully',
            'data' => DesignResource::collection($designs)
        ]);
    }

    public function guestBrowse(Request $request)
{
    $filters = $request->only(['search', 'min_price', 'max_price', 'size', 'option']);

    $designs = $this->service->getPublicDesigns($filters);

    return response()->json([
        'success' => true,
        'message' => 'Designs retrieved successfully',
        'data' => DesignResource::collection($designs)
    ]);
}
}
