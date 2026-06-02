<?php

namespace App\Http\Controllers;

use App\Models\Nas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NasController extends Controller
{
    public function index()
    {
        $nas = Nas::latest()->get();

        return view(
            'settings.nas.index',
            compact('nas')
        );
    }

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required',

            'short_name' => 'required',

            'ip_address' => 'required',

            'radius_secret' => 'required'

        ]);

        // save to publiknet db
        $nas = Nas::create([

            'name' =>
                $request->name,

            'short_name' =>
                $request->short_name,

            'location' =>
                $request->location,

            'ip_address' =>
                $request->ip_address,

            'vpn_ip' =>
                $request->vpn_ip,

            'radius_secret' =>
                $request->radius_secret,

            'snmp_community' =>
                $request->snmp_community,

            'snmp_port' =>
                $request->snmp_port ?? 161,

            'router_model' =>
                $request->router_model,

            'router_os_version' =>
                $request->router_os_version,

            'status' =>
                'OFFLINE'

        ]);

        // sync to radius db
        DB::connection('radius')

            ->table('nas')

            ->insert([

                'nasname' =>
                    $request->ip_address,

                'shortname' =>
                    $request->short_name,

                'type' =>
                    'mikrotik',

                'ports' =>
                    0,

                'secret' =>
                    $request->radius_secret,

                'server' =>
                    '',

                'community' =>
                    '',

                'description' =>
                    $request->name

            ]);

        return back()->with(

            'success',

            'NAS created successfully'

        );
    }

    public function destroy($id)
    {
        $nas = Nas::findOrFail($id);

        // delete from radius db
        DB::connection('radius')

            ->table('nas')

            ->where(
                'nasname',
                $nas->ip_address
            )

            ->delete();

        // delete from publiknet db
        $nas->delete();

        return back()->with(

            'success',

            'NAS deleted successfully'

        );
    }
}