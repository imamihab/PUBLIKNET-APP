<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class OnlineUserController extends Controller
{
    public function index()
 {
    $validUsers = \App\Models\CustomerService::where(
        'status',
        'ACTIVE'
    )->pluck('username');

    $sessions = DB::connection('radius')
        ->table('radacct')
        ->whereNull('acctstoptime')
        ->where(
            'acctupdatetime',
            '>=',
            time() - 120
        )
        ->whereIn('username', $validUsers)
        ->select(
            'username',
            'framedipaddress',
            'nasipaddress',
            'acctsessiontime',
            'acctinputoctets',
            'acctoutputoctets',
            'acctstarttime'
        )
        ->orderByDesc('acctupdatetime')
        ->get();

    return view(
        'online-users.index',
        compact('sessions')
    );
 }
}