<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\Models\CustomerModel;

class CustomerController extends Controller
{
    public function index(): View{
        $customers = CustomerModel::get();
        return view('pages.customers.index')->with(key: ['customers' => $customers]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'inp_ln' => 'required|string|max:255',
            'inp_fn' => 'required|string|max:255',
            'inp_email' => 'required|email|unique:t_customers,cus_email',
            'inp_phone' => 'nullable|string|max:20',
            'inp_region' => 'nullable|string|max:255',
            'inp_province' => 'nullable|string|max:255',
            'inp_citymun' => 'nullable|string|max:255',
            'inp_barangay' => 'nullable|string|max:255',
            'inp_pc' => 'nullable|string|max:20',
        ]);

        $region = \App\Models\RegionModel::where('regCode', $request->inp_region)->first();
        $province = \App\Models\ProvinceModel::where('provCode', $request->inp_province)->first();
        $city = \App\Models\CitymunModel::where('citymunCode', $request->inp_citymun)->first();
        $brgy = \App\Models\BarangayModel::where('brgyCode', $request->inp_barangay)->first();

        //saved customer data to database
        CustomerModel::create([
                'cus_first_name' => $request->inp_fn,
                'cus_last_name' => $request->inp_ln,
                'cus_email' => $request->inp_email,
                'cus_phone_number' => $request->inp_phone,
                'cus_address' => $brgy ? $brgy->brgyDesc : null,
                'cus_city' => $city ? $city->citymunDesc : null,
                'cus_state' => $province ? $province->provDesc : null,
                'cus_postal_code' => $request->inp_pc,
                'cus_country' => $region ? $region->regDesc : null,
            ]);
    
        //redirect to customers page with success message
        return redirect()->route('customers.index')->with('success', 'Customer added successfully!');
    }
}
