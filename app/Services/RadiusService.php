<?php

namespace App\Services;

use App\Models\Radius\Radcheck;
use App\Models\Radius\Radreply;
use App\Models\Radius\Radusergroup;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RadiusService
{
    public static function createUser(
        int $accountId,
        string $nasIp,
        string $username,
        string $password,
        string $profile
    ): void {
        $radiusNas = DB::connection('radius')
            ->table('nas')
            ->where('account_id', $accountId)
            ->where('nasname', $nasIp)
            ->first();

        if (!$radiusNas) {
            throw new RuntimeException(
                "NAS Radius tidak ditemukan untuk account_id {$accountId} "
                . "dan IP {$nasIp}."
            );
        }

        $radiusNasId = (int) $radiusNas->id;

        Radcheck::create([
            'account_id' => $accountId,
            'nas_id' => $radiusNasId,
            'username' => $username,
            'attribute' => 'Cleartext-Password',
            'op' => ':=',
            'value' => $password,
        ]);

        Radreply::create([
            'account_id' => $accountId,
            'nas_id' => $radiusNasId,
            'username' => $username,
            'attribute' => 'Mikrotik-Group',
            'op' => ':=',
            'value' => $profile,
        ]);

        Radusergroup::create([
            'account_id' => $accountId,
            'nas_id' => $radiusNasId,
            'username' => $username,
            'groupname' => $profile,
            'priority' => 1,
        ]);
    }
}