@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-0">
                Online Users
            </h3>

            <small class="text-muted">
                Realtime PPPoE Active Sessions
            </small>
        </div>

        <div class="badge bg-success fs-6">
            {{ $sessions->count() }} Online
        </div>

    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>Username</th>
                            <th>IP Address</th>
                            <th>NAS</th>
                            <th>Uptime</th>
                            <th>Upload</th>
                            <th>Download</th>
                            <th>Status</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($sessions as $session)

                            <tr>

                                <td class="fw-semibold">
                                    {{ $session->username }}
                                </td>

                                <td>
                                    {{ $session->framedipaddress }}
                                </td>

                                <td>
                                    {{ $session->nasipaddress }}
                                </td>

                                <td>

                                    @php
                                        $uptime = gmdate(
                                            "H:i:s",
                                            $session->acctsessiontime ?? 0
                                        );
                                    @endphp

                                    {{ $uptime }}

                                </td>

                                <td>

                                    {{
                                        number_format(
                                            ($session->acctinputoctets ?? 0)
                                            / 1024 / 1024,
                                            2
                                        )
                                    }} MB

                                </td>

                                <td>

                                    {{
                                        number_format(
                                            ($session->acctoutputoctets ?? 0)
                                            / 1024 / 1024,
                                            2
                                        )
                                    }} MB

                                </td>

                                <td>
                                    <span class="badge bg-success">
                                        Online
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="text-center py-4">

                                    No active sessions

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection