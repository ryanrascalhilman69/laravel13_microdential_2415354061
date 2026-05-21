<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Data\ErpData;

class CustomerController extends Controller
{
    // GET /api/customers/search?city=jakarta
    public function search(Request $request)
    {
        $city = strtolower($request->city);

        $customers = ErpData::getCustomers();

        $result = [];

        foreach ($customers as $customer) {

            if (strtolower($customer['city']) == $city) {

                $result[] = $customer;

            }
        }

        return response()->json($result);
    }

    // GET /api/customers/city/{city}
    public function city($city)
    {
        $customers = ErpData::getCustomers();

        $result = [];

        foreach ($customers as $customer) {

            if (strtolower($customer['city']) == strtolower($city)) {

                $result[] = $customer;

            }
        }

        return response()->json($result);
    }
}