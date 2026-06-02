<?php

namespace App\Http\Controllers;

use App\Models\ServicePackage;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = ServicePackage::latest()
            ->get();

        return view(

            'packages.index',

            compact('packages')

        );
    }

    public function store(
        Request $request
    ) {

        $request->validate([

            'package_code' => 'required',

            'name' => 'required',

            'price' => 'required',

            'group_name' => 'required',

            'mikrotik_profile' => 'required',

            'upload_rate' => 'required',

            'download_rate' => 'required'

        ]);

        ServicePackage::create([

            'package_code' =>
                $request->package_code,

            'name' =>
                $request->name,

            'description' =>
                $request->description,

            'price' =>
                $request->price,

            'tax' =>
                $request->tax ?? 0,

            'group_name' =>
                $request->group_name,

            'mikrotik_profile' =>
                $request->mikrotik_profile,

            'upload_rate' =>
                $request->upload_rate,

            'download_rate' =>
                $request->download_rate,

            'priority' =>
                $request->priority,

            'status' =>
                $request->status

        ]);

        return back()->with(

            'success',

            'Package created successfully'

        );
    }

    public function destroy($id)
    {
        $package = ServicePackage::findOrFail(
            $id
        );

        $package->delete();

        return back()->with(

            'success',

            'Package deleted successfully'

        );
    }

    public function update(
    Request $request,
    $id
) {

    $package =
        ServicePackage::findOrFail($id);

    $package->update([

        'package_code' =>
            $request->package_code,

        'name' =>
            $request->name,

        'upload_rate' =>
            $request->upload_rate,

        'download_rate' =>
            $request->download_rate,

        'price' =>
            $request->price,

        'group_name' =>
            $request->group_name,

        'mikrotik_profile' =>
            $request->mikrotik_profile,

        'priority' =>
            $request->priority,

        'status' =>
            $request->status ?? 'ACTIVE'

    ]);

    return back()->with(

        'success',

        'Package updated successfully'

    );
 }
}