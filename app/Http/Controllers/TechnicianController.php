<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Laravel\Mcp\Response;

class TechnicianController extends Controller
{
    public function index()
    {
        $technicians = User::where('u_role', '4')->get();
        return view('technician.technician',compact('technicians'));
    }
}
