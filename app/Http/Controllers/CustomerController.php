<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Mcp\Response;
use App\Models\Customer;

class CustomerController extends Controller
{
    //Show page and Customer
    public function index()
    {
        $customer = Customer::orderByDesc('c_id')->get();
        return view('customer.index',compact('customer'));
    }


    // Customer Add
    public function create(Request $request)
    {
        //Defult Value add
        $request->merge([
            'status' => '1',
        ]);
        // Validation
        $validated = $request->validate([
            'c_name' => 'required|string|min:3|max:100',

            'c_phone' => [
                'required',
                'regex:/^01[3-9]\d{8}$/',
                'unique:customers,c_phone',
            ],

            'c_address' => 'required|string|max:500',
            'c_problem' => 'required|string',
            'assigned_tec' => 'nullable',
            'status' => 'required',
        ], [
            'c_name.required' => 'কাস্টমারের নাম দিতে হবে।',
            'c_name.min' => 'নাম কমপক্ষে ৩ অক্ষরের হতে হবে।',
            'c_name.max' => 'নাম ১০০ অক্ষরের বেশি হতে পারবে না।',

            'c_phone.required' => 'মোবাইল নম্বর দিতে হবে।',
            'c_phone.regex' => 'সঠিক বাংলাদেশি মোবাইল নম্বর দিন।',
            'c_phone.unique' => 'এই মোবাইল নম্বর দিয়ে আগে থেকেই কাস্টমার রয়েছে।',

            'c_address.required' => 'ঠিকানা দিতে হবে।',
            'c_address.max' => 'ঠিকানা ৫০০ অক্ষরের বেশি হতে পারবে না।',

            'c_problem.required' => 'সমস্যা দিতে হবে।',
        ]);

        // Save Customer
        Customer::create($validated);

        return redirect()->back()
            ->with('success', 'কাস্টমার সফলভাবে যুক্ত হয়েছে!');
    }

    //Update Customer
    public function update(Request $request, $id)
    {
        $request->merge([
            'status'=>'2',
        ]);
        // ১. ডাটা ভ্যালিডেশন (ঐচ্ছিক তবে ভালো অভ্যাস)
        $request->validate([
            'tech' => 'required',
            'price' => 'required',
            'status' => 'required',
        ]);

        // ২. ID দিয়ে কাস্টমার খুঁজে বের করে আপডেট করা
        $customer = Customer::findOrFail($id);
        // $customer->update($validated); 
        $customer->update([
            'assigned_tec' => $request->tech,
            'price' => $request->price,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Customer updated successfully!');
    }
}

