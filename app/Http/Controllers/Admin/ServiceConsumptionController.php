<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceConsumption;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceConsumptionController extends Controller
{
    public function create(): RedirectResponse
    {
        return redirect()->route('admin.consumptions.create');
    }

    public function show(ServiceConsumption $serviceConsumption): View
    {
        $serviceConsumption->load(['reservation.guest', 'service']);

        return view('admin.service-consumptions.details.index', compact('serviceConsumption'));
    }
}
