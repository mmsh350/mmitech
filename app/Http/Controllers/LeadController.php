<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    /**
     * Store lead after solar calculation.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'location' => 'required|string|max:255',
            'devices' => 'required|array',
            'total_load' => 'required|numeric',
            'daily_consumption' => 'required|numeric',
            'recommended_inverter' => 'required|string',
            'solar_panels' => 'required|integer',
            'battery' => 'required|integer',
            'estimated_cost' => 'required',
        ]);

        if ($validator->fails()) {
            \Illuminate\Support\Facades\Log::error("Lead validation failed: ", $validator->errors()->toArray());
            return response()->json([
                'message' => 'Validation failed: ' . implode(', ', $validator->errors()->all()),
                'errors' => $validator->errors()
            ], 422);
        }

        $lead = Lead::create($request->all());
        \Illuminate\Support\Facades\Log::info("New lead created with ID: " . $lead->id);

        return response()->json([
            'message' => 'Your request has been submitted successfully!',
            'lead' => $lead,
        ]);
    }
}
