<?php

namespace App\Http\Controllers\Address;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProfileResource;
use App\services\Address\AddreeService;
use App\Http\Requests\Address\AddressRequest;
use App\Http\Resources\Address\AddressResource;
use App\Models\Address;

class Addresscontroller extends Controller
{
    protected $service;
    public function __construct(AddreeService $service)
    {
        $this->service = $service;
    }

    public function create(AddressRequest $request)
    {
        $attr = $request->validated();
        $user = $request->user();
        $address = $this->service->create($attr ,$user);
        return $this->success(new AddressResource($address));
    }

    public function update(AddressRequest $request ,Address $address)
    {
        if($address->user_id !== $request->user()->id){
            return $this->error('Unauthorized' ,401);
        }
        $update = $this->service->update($address,$request->validated());
        return $this->success(new AddressResource($update));
    }

    public function delete(Request $request ,Address $address)
    {
        if($address->user_id !== $request->user()->id){
            return $this->error('Unauthorized' ,401);
        }
        $this->service->delete($address);
        return $this->success(new AddressResource($address));
    }

    public function show(Request $request ,Address $address)
    {
        if($address->user_id !== $request->user()->id){
            return $this->error('Unauthorized',401);
        }
        $this->service->show($address);
        return $this->success(new AddressResource($address));
    }

    public function showall(Request $request)
    {
        $filters = $request->only(['city_id', 'erea', 'street']);
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $page = $request->get('per_page', 10);

        $addresses = $this->service->showall(
            $request->user(),$filters, $sortBy,$sortOrder, $page
        );

        return $this->success(AddressResource::collection($addresses));
    }
}
