<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Keterangan perubahan:
     * - Index mendukung filter q (name/phone), pagination.
     */
    public function index(Request $request)
    {
        $q = Customer::query();

        if ($search = $request->string('q')->toString()) {
            $q->where(function($qq) use ($search) {
                $qq->where('name','like',"%{$search}%")
                   ->orWhere('phone','like',"%{$search}%");
            });
        }

        $data = $q->orderBy('name')->paginate(10);
        return response()->json($data);
    }

    public function store(StoreCustomerRequest $request)
    {
        $customer = Customer::create($request->validated());
        return response()->json($customer, 201);
    }

    public function show($id)
    {
        $customer = Customer::findOrFail($id);
        return response()->json($customer);
    }

    public function update(UpdateCustomerRequest $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $customer->update($request->validated());
        return response()->json($customer);
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
