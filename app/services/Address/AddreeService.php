<?php

namespace App\services\Address;

use App\Models\User;
use App\Models\Address;

class AddreeService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function create(array $data ,User $user)
    {
        $data['user_id'] = $user->id;
        return Address::create($data);
    }

    public function update(Address $address ,array $data)
    {
        $address->update($data);
        return $address;
    }

    public function delete(Address $address)
    {
        return $address->delete();
    }

    public function show(Address $address)
    {
        return $address;
    }

    public function showAll(User $user ,array $filters =[],$sortBy = 'created_at',$sortOrder='desc',$page =10)
    {
        $query = Address::where('user_id',$user->id);
        if(!empty($filters['city_id'])){
            $query->where('city_id','like','%'. $filters['city_id'] . '%');
        }

        if(!empty($filters['street'])){
            $query->where('street','like','%'. $filters['street'] . '%');
        }
        if(in_array($sortBy,['city_id','erea','street','house_number','created_at','updated_at'])){
            $query->orderBy($sortBy,$sortOrder);
        }
        return $query->paginate($page);
    }


}
