<?php

namespace App\Services\Vpn;

use App\Models\VpnConnection;
use App\Models\VpnServer;
use Illuminate\Support\Facades\Process;
use RuntimeException;

class MikrotikSshProvisioner
{
    /**
     * Provision akun VPN ke MikroTik melalui SSH.
     */
    public function provision(
        VpnServer $vpnServer,
        VpnConnection $vpnConnection
    ): void {
        /*
        |--------------------------------------------------------------------------
        | Konfigurasi SSH sementara
        |--------------------------------------------------------------------------
        |
        | Untuk sementara host, port, dan username SSH dibuat tetap karena tabel
        | vpn_servers belum memiliki kolom khusus ssh_host, ssh_port, dan
        | ssh_username.
        |
        | Password tetap diambil dari api_password yang sudah terenkripsi.
        |
        */
        $host = '103.59.94.70';
        $port = 8222;
        $username = 'imam';
        $password = $vpnServer->api_password;

        if (!$password) {
            throw new RuntimeException(
                'Password SSH VPN Server belum tersedia.'
            );
        }

        if (!$vpnConnection->username) {
            throw new RuntimeException(
                'Username VPN belum tersedia.'
            );
        }

        if (!$vpnConnection->password) {
            throw new RuntimeException(
                'Password VPN belum tersedia.'
            );
        }

        if (!$vpnConnection->local_ip) {
            throw new RuntimeException(
                'Local IP VPN belum tersedia.'
            );
        }

        if (!$vpnConnection->remote_ip) {
            throw new RuntimeException(
                'Remote IP VPN belum tersedia.'
            );
        }

        $service = strtolower(
            (string) $vpnConnection->vpn_type
        );

        if (!in_array($service, [
            'sstp',
            'l2tp',
            'pptp',
            'ovpn',
            'pppoe',
            'any',
        ], true)) {
            throw new RuntimeException(
                'Tipe VPN tidak didukung untuk PPP Secret.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Cek apakah username sudah ada
        |--------------------------------------------------------------------------
        */
        $existingSecret = $this->runSshCommand(
            host: $host,
            port: $port,
            username: $username,
            password: $password,
            command: sprintf(
                '/ppp secret print count-only where name="%s"',
                $this->escapeRouterOsValue(
                    $vpnConnection->username
                )
            )
        );

        if ((int) trim($existingSecret) > 0) {
            throw new RuntimeException(
                'Username VPN sudah tersedia di MikroTik.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Tambah PPP Secret
        |--------------------------------------------------------------------------
        */
        $routerOsCommand = sprintf(
            '/ppp secret add name="%s" password="%s" service=%s profile="%s" local-address="%s" remote-address="%s" comment="%s"',
            $this->escapeRouterOsValue(
                $vpnConnection->username
            ),
            $this->escapeRouterOsValue(
                $vpnConnection->password
            ),
            $service,
            $this->escapeRouterOsValue(
                $vpnConnection->profile_name
                    ?: $vpnServer->profile_name
            ),
            $this->escapeRouterOsValue(
                $vpnConnection->local_ip
            ),
            $this->escapeRouterOsValue(
                $vpnConnection->remote_ip
            ),
            $this->escapeRouterOsValue(
                'PublikNet VPN Connection ID '
                . $vpnConnection->id
            )
        );

        $this->runSshCommand(
            host: $host,
            port: $port,
            username: $username,
            password: $password,
            command: $routerOsCommand
        );

        /*
        |--------------------------------------------------------------------------
        | Verifikasi hasil provisioning
        |--------------------------------------------------------------------------
        */
        $verificationResult = $this->runSshCommand(
            host: $host,
            port: $port,
            username: $username,
            password: $password,
            command: sprintf(
                '/ppp secret print count-only where name="%s"',
                $this->escapeRouterOsValue(
                    $vpnConnection->username
                )
            )
        );

        if ((int) trim($verificationResult) < 1) {
            throw new RuntimeException(
                'PPP Secret tidak ditemukan setelah provisioning.'
            );
        }
    }

    /**
     * Menghapus akun VPN dari MikroTik.
     */
    public function remove(
        VpnServer $vpnServer,
        VpnConnection $vpnConnection
    ): void {
        $host = '103.59.94.70';
        $port = 8222;
        $username = 'imam';
        $password = $vpnServer->api_password;

        if (!$password) {
            throw new RuntimeException(
                'Password SSH VPN Server belum tersedia.'
            );
        }

        $command = sprintf(
            '/ppp secret remove [find where name="%s"]',
            $this->escapeRouterOsValue(
                $vpnConnection->username
            )
        );

        $this->runSshCommand(
            host: $host,
            port: $port,
            username: $username,
            password: $password,
            command: $command
        );
    }

    /**
     * Menjalankan perintah RouterOS melalui SSH.
     */
    private function runSshCommand(
        string $host,
        int $port,
        string $username,
        string $password,
        string $command
    ): string {
        $result = Process::timeout(30)
            ->env([
                'SSHPASS' => $password,
            ])
            ->run([
                'sshpass',
                '-e',
                'ssh',
                '-p',
                (string) $port,
                '-o',
                'StrictHostKeyChecking=yes',
                '-o',
                'UserKnownHostsFile=/root/.ssh/known_hosts',
                '-o',
                'BatchMode=no',
                '-o',
                'ConnectTimeout=10',
                $username . '@' . $host,
                $command,
            ]);

        if ($result->failed()) {
            $message = trim(
                $result->errorOutput()
                ?: $result->output()
                ?: 'Perintah SSH MikroTik gagal.'
            );

            throw new RuntimeException($message);
        }

        return trim($result->output());
    }

    /**
     * Membersihkan value sebelum dimasukkan ke perintah RouterOS.
     */
    private function escapeRouterOsValue(
        ?string $value
    ): string {
        return str_replace(
            [
                '\\',
                '"',
                "\r",
                "\n",
                ';',
            ],
            [
                '\\\\',
                '\\"',
                '',
                '',
                '',
            ],
            (string) $value
        );
    }
}