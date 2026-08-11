<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use Illuminate\View\View;

class LandingPageController extends Controller
{
    public function index(): View
    {
        $plans = SubscriptionPlan::query()
            ->publiclyAvailable()
            ->get();

        return view(
            'welcome',
            compact('plans')
        );
    }
}