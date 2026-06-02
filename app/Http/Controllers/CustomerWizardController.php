<?php

namespace App\Http\Controllers;

use App\Models\Nas;
use App\Models\ServicePackage;

class CustomerWizardController extends Controller
{
    public function create()
    {
        return view(
            'customers.create',
            [

                'packages' => ServicePackage::all(),

                'nas' => Nas::all()

            ]
        );
    }
}