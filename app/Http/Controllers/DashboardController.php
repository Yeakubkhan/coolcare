<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Laravel\Mcp\Response;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $ttbookings = Customer::whereBetween('created_at', [
            today()->startOfDay(), // 2026-12-21 00:00:00
            today()->endOfDay(),   // 2026-12-21 23:59:59
            ])->count();
        $uabookings = Customer::whereBetween('created_at', [
            today()->startOfDay(), // 2026-12-21 00:00:00
            today()->endOfDay(),   // 2026-12-21 23:59:59
            ])->where('status','1')->count();
        $runingbookings = Customer::whereBetween('created_at', [
            today()->startOfDay(), // 2026-12-21 00:00:00
            today()->endOfDay(),   // 2026-12-21 23:59:59
            ])->where('status','2')->count();
        $completbookings = Customer::whereBetween('created_at', [
            today()->startOfDay(), // 2026-12-21 00:00:00
            today()->endOfDay(),   // 2026-12-21 23:59:59
            ])->where('status','4')->count();
        $range = [today()->startOfDay(), today()->endOfDay()];
        $twlist = Customer::whereNotNull('status')
        ->where('status', '!=', '')
        ->whereBetween('created_at', $range)
        ->with(['technician', 'statusname'])
        ->get();
        
        // return Response()->json($customers);
        return view('dashboard',compact('ttbookings','uabookings','runingbookings','completbookings','twlist'));
    }
}
