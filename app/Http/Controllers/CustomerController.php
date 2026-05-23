<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function add_customer()
    {
        return view('add_customer');
    }

    public function postaddCustomer(Request $request)
    {
        $customer = new Customer();
        $customer->customer_name = $request->customer_name;
        $customer->phone_number = $request->phone_number;
        $customer->save();
        return redirect()->back()->with("add_customer", 'customer add successfully');
    }

    public function viewCustomer()
    {
        $customers = Customer::all();
        return view('view_customer', compact('customers'));
    }

    public function deleteCustomer(int $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();
        return redirect()->back()->with('deleteCustomer', 'Customer deleted successfully');
    }

    public function updateCustomer(int $id)
    {
        $customer = Customer::findOrFail($id);
        return view('update_customer', compact('customer'));
    }

    public function postUpdateCustomer(Request $request, int $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->customer_name = $request->customer_name;
        $customer->phone_number = $request->phone_number;
        $customer->save();

        return redirect()->back()->with('update_message', 'Customer Details updated successfully');
    }
}
