<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Laravel\Mcp\Response;

class JobsController extends Controller
{
    public function index(Request $request)
    {   
        $techId = $request->tech_id;
        // return Response()->json($techId);

        if(!empty($techId)){
           $customers = Customer::with('technician','statusname')
             ->where('assigned_tec', $techId)
             ->get();
            return view('jobs.jobs',compact('customers'));
        }else{
        $customers = Customer::with('technician','statusname')
             ->whereNotNull('assigned_tec')
             ->where('assigned_tec', '!=', '')
             ->get();
        // return Response()->json($customers);
        return view('jobs.jobs',compact('customers'));
        }
    }

}
