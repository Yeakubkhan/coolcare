<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\User;

class BokingController extends Controller
{
    public function index()
    {
        $customers = Customer::where(function ($query) {
            $query->whereNull('assigned_tec')
                ->orWhere('assigned_tec', '')
                ->orWhere('assigned_tec', 0);
            })->get();
        $technicians = User::where('u_role','4')->get();
        return view('boking.boking',compact('customers','technicians'));
    }
}
