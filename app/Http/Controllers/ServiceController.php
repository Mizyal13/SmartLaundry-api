<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Keterangan perubahan:
     * - Index mendukung filter q, unit, is_active, pagination.
     */
    public function index(Request $request)
    {
        $q = Service::query();

        if ($search = $request->string('q')->toString()) {
            $q->where('name', 'like', "%{$search}%");
        }
        if ($unit = $request->string('unit')->toString()) {
            $q->where('unit', $unit);
        }
        if ($request->has('is_active')) {
            $isActive = filter_var($request->get('is_active'), FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE);
            if (!is_null($isActive)) $q->where('is_active', $isActive);
        }

        $data = $q->orderBy('name')->paginate(10);
        return response()->json($data);
    }

    public function store(StoreServiceRequest $request)
    {
        $service = Service::create($request->validated());
        return response()->json($service, 201);
    }

    public function show($id)
    {
        $service = Service::findOrFail($id);
        return response()->json($service);
    }

    public function update(UpdateServiceRequest $request, $id)
    {
        $service = Service::findOrFail($id);
        $service->update($request->validated());
        return response()->json($service);
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
