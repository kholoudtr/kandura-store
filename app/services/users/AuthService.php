<?php

namespace App\services\users;

use App\Models\User;
use App\Enums\RoleEnums;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;
use Laravel\Passport\Token;


class AuthService
{
    /**
     * Create a new class instance.
     */

    public function register($attrs)
    {
        $attrs['password'] = Hash::make($attrs['password']);

        $user = User::create($attrs);
        //give spatie role
        // $user->assignRole('user','api');

        $user->assignRole(Role::findByName('user', 'api'));

        //Images
        if(isset($attrs['profile_image'])){
            $imageFile = $attrs['profile_image'];
        }
        $path = $imageFile->store('users' , 'public');
        $user->images()->create([
            'path' => $path,
            'type' => 'profile'
        ]);

        $user->access_token = $user->createToken("API Token")->accessToken;

        return $user;
    }

    public function login($attrs)
    {
        $user = User::where('phone',$attrs['phone'])->first();
        if(!$user || !Hash::check($attrs['password'],$user->password)){
            return response()->json([
                'success' => false,
                'message' => 'phone number or passsword wrong'
            ],400);
        }
        $user->access_token = $user->createToken('API Token')->accessToken;
        return $user;

    }

    public function profile()
    {
        return Auth::user();
    }

    public function update(User $user , array $attr)
    {
        if(isset($attr['password'])){

            $attr['password'] = Hash::make($attr['password']);
        }
        $user->update($attr);
        return $user;
    }

    public function logout($user ,$request)
    {
        $request->user()->token()->revoke();
    }
}
