<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;



use App\Models\Customer as Customer;

class CustomerController extends Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function index(){
        $customer = Customer::all();

        return view('index', [
            'customers' => $customer
        ]);
    }


    public function create(){
        return view('create');
    }

    // menyimpan data baru ke tabel customer
    public function store(Request $request){

        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'string|max:255',
        ]);

        // CREATE
        $customer = Customer::create($validatedData); //INSERT INTO customer values($first_name, $last_name)

        return redirect()->route('customer.index');


    }

    public function edit($id){

        // READ
        $customer = Customer::findOrFail($id); //mencari data customer yang sesuai dengan ID

        return view('edit', [
            'customer' => $customer
        ]);

    }


    public function update(Request $request, $id){

        // cari customer yang mau diedit
        $customer = Customer::findOrFail($id);

        // validasi form edit
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255'
        ]);

        // UPDATE
        $customer->update($validatedData);

        return redirect()->route("customer.index");
        
    }

    public function delete($id){

        $customer = Customer::findOrFail($id); 

        // DELETE
        $customer->delete();

        return redirect()->route("customer.index");
    }

}
