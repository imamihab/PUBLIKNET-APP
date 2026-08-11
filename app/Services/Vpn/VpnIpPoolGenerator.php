<?php

namespace App\Services\Vpn;

use InvalidArgumentException;

class VpnIpPoolGenerator
{
    public function generate(
        string $networkCidr,
        string $localIp,
        ?string $allocationStart = null,
        ?string $allocationEnd = null
    ): array {
        [$networkIp, $prefix] = $this->parseCidr($networkCidr);

        $networkLong = ip2long($networkIp);

        if ($networkLong === false) {
            throw new InvalidArgumentException(
                'Network CIDR tidak valid.'
            );
        }

        $mask = -1 << (32 - $prefix);

        $normalizedNetworkLong =
            $networkLong & $mask;

        $broadcastLong =
            $normalizedNetworkLong
            | (~$mask & 0xFFFFFFFF);

        $firstUsableLong =
            $normalizedNetworkLong + 1;

        $lastUsableLong =
            $broadcastLong - 1;

        if (
            $firstUsableLong > $lastUsableLong
        ) {
            throw new InvalidArgumentException(
                'CIDR tidak mempunyai alamat host yang dapat digunakan.'
            );
        }

        $localIpLong = ip2long($localIp);

        if (
            $localIpLong === false
            || $localIpLong < $firstUsableLong
            || $localIpLong > $lastUsableLong
        ) {
            throw new InvalidArgumentException(
                'Local IP harus berada di dalam subnet.'
            );
        }

        $startLong = $allocationStart
            ? ip2long($allocationStart)
            : $firstUsableLong;

        $endLong = $allocationEnd
            ? ip2long($allocationEnd)
            : $lastUsableLong;

        if (
            $startLong === false
            || $endLong === false
        ) {
            throw new InvalidArgumentException(
                'Allocation start atau end tidak valid.'
            );
        }

        if (
            $startLong < $firstUsableLong
            || $startLong > $lastUsableLong
            || $endLong < $firstUsableLong
            || $endLong > $lastUsableLong
        ) {
            throw new InvalidArgumentException(
                'Range alokasi harus berada di dalam subnet.'
            );
        }

        if ($startLong > $endLong) {
            throw new InvalidArgumentException(
                'Allocation start tidak boleh lebih besar dari allocation end.'
            );
        }

        $addresses = [];

        for ($current = $startLong; $current <= $endLong; $current++) {
            if ($current === $localIpLong) {
                continue;
            }

            $addresses[] = long2ip($current);
        }

        if (empty($addresses)) {
            throw new InvalidArgumentException(
                'Tidak ada alamat IP yang dapat dialokasikan.'
            );
        }

        return [
            'network_cidr' => long2ip(
                $normalizedNetworkLong
            ) . '/' . $prefix,

            'network_address' => long2ip(
                $normalizedNetworkLong
            ),

            'broadcast_address' => long2ip(
                $broadcastLong
            ),

            'local_ip' => long2ip(
                $localIpLong
            ),

            'allocation_start' => $addresses[0],

            'allocation_end' => $addresses[
                array_key_last($addresses)
            ],

            'addresses' => $addresses,

            'total_addresses' => count($addresses),
        ];
    }

    private function parseCidr(
        string $networkCidr
    ): array {
        $parts = explode(
            '/',
            trim($networkCidr)
        );

        if (count($parts) !== 2) {
            throw new InvalidArgumentException(
                'CIDR harus menggunakan format IP/prefix.'
            );
        }

        $ip = trim($parts[0]);
        $prefix = filter_var(
            $parts[1],
            FILTER_VALIDATE_INT
        );

        if (
            filter_var(
                $ip,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_IPV4
            ) === false
            || $prefix === false
            || $prefix < 1
            || $prefix > 30
        ) {
            throw new InvalidArgumentException(
                'CIDR IPv4 tidak valid.'
            );
        }

        return [
            $ip,
            $prefix,
        ];
    }
}