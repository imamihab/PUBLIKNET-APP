<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NasController extends Controller
{
    public function index()
    {
        $nas = DB::connection('radius')
            ->table('nas')
            ->latest('id')
            ->get();

        return view(
            'settings.nas.index',
            compact('nas')
        );
    }

    public function store(Request $request)
    {
        $request->validate([
            'shortname' => 'required',
            'nasname'   => 'required',
            'secret'    => 'required',
        ]);

        DB::connection('radius')
            ->table('nas')
            ->insert([

                'nasname'    => $request->nasname,
                'shortname'  => $request->shortname,
                'type'       => 'mikrotik',
                'ports'      => 0,
                'secret'     => $request->secret,
                'community'  => 'public',
                'description'=> 'PublikNet NAS',

            ]);

        return redirect()
            ->back()
            ->with(
                'success',
                'NAS added successfully'
            );
    }

    public function destroy($id)
    {
        DB::connection('radius')
            ->table('nas')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->back()
            ->with(
                'success',
                'NAS deleted successfully'
            );
    }
}