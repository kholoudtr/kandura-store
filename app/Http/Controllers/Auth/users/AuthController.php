<?php

namespace App\Http\Controllers\Auth\users;

use App\Enums\RoleEnums;
use Illuminate\Http\Request;
use App\services\users\AuthService;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\ProfileResource;
use Illuminate\Container\Attributes\Auth;

class AuthController extends Controller
{
    protected $authservice;
    public function __construct(AuthService $authservice)
    {
        $this->authservice = $authservice;
    }
    public function register(RegisterRequest $request) {
        $attr = $request->validated();

        if($request->hasFile('profile_image')){
            $attr['profile_image'] = $request->file('profile_image');
        }

        $user = $this->authservice->register($attr);
        return $this->success(new ProfileResource($user));

    }

    public function login(LoginRequest $request)
    {
        $attrs = $request->validated();
        $user = $this->authservice->login($attrs);
        return $this->success(new ProfileResource($user));
    }

    public function profile()
    {
        $user = $this->authservice->profile();
        return $this->success(new ProfileResource($user));
    }

    public function update(UpdateUserRequest $request)
    {
        $attr = $request->only(['name', 'email' ,'email','password','phone']);
        $user = $this->authservice->update($request->user(),$attr);
        return $this->success(new ProfileResource($user));
    }

    public function logout(Request $request)
    {
        $this->authservice->logout($request->user(),$request);
        return $this->success([]);

    }

}
