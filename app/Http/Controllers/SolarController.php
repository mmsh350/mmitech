<?php

namespace App\Http\Controllers;

use App\Services\SolarCalculatorService;
use Illuminate\Http\Request;

class SolarController extends Controller
{
    protected $calculator;

    public function __construct(SolarCalculatorService $calculator)
    {
        $this->calculator = $calculator;
    }

    /**
     * Display the solar platform landing page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('welcome');
    }

    /**
     * Calculate solar recommendation and return JSON.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function calculate(Request $request)
    {
        $request->validate([
            'devices' => 'required|array',
            'devices.*.watt' => 'required|integer',
            'devices.*.qty' => 'required|integer',
            'hours' => 'required|integer|min:1|max:24',
        ]);

        $results = $this->calculator->calculate(
            $request->input('devices'),
            $request->input('hours')
        );

        return response()->json($results);
    }
}
