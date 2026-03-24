<?php

namespace App\Http\Controllers;

use App\services\StripePaymentService;
use Illuminate\Http\Request;

class TestController extends Controller
{
    protected $service;

    public function __construct(StripePaymentService $service)
    {
        $this->service = $service;
    }
    public function test()
    {
        $res = $this->service->pay(50, "usd");
        return $res;

    }
}
