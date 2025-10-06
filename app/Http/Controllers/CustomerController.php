<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request){
        $request->validate([
            "name" => ['required','string','max:255']
        ]);
        $customer = new Customer();
        $customer -> name = $request -> name;
        $customer->save();
        return response()->json([
            "result" => true,
            "message" => "Data created already"
        ]);     
    }
    public function show(){
        $customer = new Customer();
        return response()->json([
            "result" => true,
            "message" => "Here's your data",
            "data" => $customer->get()
        ]);
    }
}
