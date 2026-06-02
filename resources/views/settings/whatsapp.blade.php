@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold mb-1">

                Message WhatsApp

            </h3>

            <small class="text-muted">

                Self Hosted WhatsApp Notification Engine

            </small>

        </div>

        <div class="d-flex gap-2">

            <button
                class="btn btn-success rounded-3"
                onclick="generateQR()"
            >

                <i class="bi bi-qr-code"></i>

                Generate QR

            </button>

            <button
                class="btn btn-danger rounded-3"
                onclick="disconnectWA()"
            >

                <i class="bi bi-power"></i>

                Disconnect

            </button>

        </div>

    </div>

    <div class="row g-4">

        <!-- LEFT -->

        <div class="col-lg-4">

            <!-- CONNECTION -->

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-white border-0">

                    <h5 class="fw-bold mb-0">

                        Connection Status

                    </h5>

                </div>

                <div class="card-body text-center">

                    <div
                        id="connection-status"
                        class="mb-4"
                    >

                        <span class="badge bg-secondary fs-6 px-3 py-2">

                            DISCONNECTED

                        </span>

                    </div>

                    <div
                        id="qr-container"
                        class="mb-4"
                    >

                        <div
                            class="border rounded-4 p-5 bg-light"
                        >

                            QR Not Generated

                        </div>

                    </div>

                </div>

            </div>

            <!-- DEVICE INFO -->

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0">

                    <h5 class="fw-bold mb-0">

                        Device Information

                    </h5>

                </div>

                <div class="card-body">

                    <div class="mb-3">

                        <small class="text-muted">

                            WhatsApp Name

                        </small>

                        <div
                            class="fw-bold"
                            id="wa-name"
                        >

                            -

                        </div>

                    </div>

                    <div class="mb-3">

                        <small class="text-muted">

                            WhatsApp JID

                        </small>

                        <div
                            class="fw-bold"
                            id="wa-jid"
                        >

                            -

                        </div>

                    </div>

                    <div>

                        <small class="text-muted">

                            Connection

                        </small>

                        <div
                            class="fw-bold"
                            id="wa-connection"
                        >

                            DISCONNECTED

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- RIGHT -->

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                        <div>

                            <h5 class="fw-bold mb-0">

                                Historical Chat

                            </h5>

                        </div>

                       <div class="d-flex gap-2 flex-wrap">

                            <form
                                method="POST"
                                action="/settings/whatsapp/resend"
                                id="resendForm"
                                class="d-inline"
                            >

                                @csrf

                                <button
                                    type="submit"
                                    class="btn btn-primary btn-sm rounded-3"
                                >

                                    <i class="bi bi-arrow-repeat"></i>

                                    Resend

                                </button>

                            </form>

                            <form
                                method="POST"
                                action="/settings/whatsapp/delete"
                                id="deleteForm"
                                class="d-inline"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm rounded-3"
                                >

                                    <i class="bi bi-trash"></i>

                                    Delete

                                </button>

                            </form>
                            <button
                                class="btn btn-success btn-sm rounded-3"
                                data-bs-toggle="modal"
                                data-bs-target="#broadcastModal"
                            >

                                <i class="bi bi-broadcast"></i>

                                Broadcast

                            </button>
                            <a
                                href="/settings/whatsapp/templates"
                                class="btn btn-dark btn-sm rounded-3"
                            >

                                <i class="bi bi-chat-left-text"></i>

                                Template

                            </a>

                        </div>

                    </div>

                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table align-middle mb-0">

                           <thead class="table-light">

    <tr>

        <th width="40">

            <input
                type="checkbox"
                id="main-checkbox"
            >

        </th>

                                    <th>Customer</th>
                                    <th>Number</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Action</th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($logs as $log)

                                    <tr>

                                        <td>

                                           <input
                                                type="checkbox"
                                                class="message-checkbox"
                                                value="{{ $log->id }}"
                                            >
                                            
                                        </td>

                                        <td>

                                            {{ $log->customer_name }}

                                        </td>

                                        <td>

                                            {{ $log->phone_number }}

                                        </td>

                                        <td>

                                            {{ $log->message }}

                                        </td>

                                        <td>

                                            @if($log->status == 'SENT')

                                                <span class="badge bg-success">

                                                    SENT

                                                </span>

                                            @else

                                                <span class="badge bg-danger">

                                                    FAILED

                                                </span>

                                            @endif

                                        </td>

                                        <td>

                                            {{ $log->created_at }}

                                        </td>

                                        <td>

                                            <button
                                                class="btn btn-primary btn-sm rounded-3"
                                                data-bs-toggle="modal"
                                                data-bs-target="#logDetailModal"

                                                onclick="showLogDetail(

                                                    '{{ $log->customer_name }}',
                                                    '{{ $log->phone_number }}',
                                                    '{{ $log->reference }}',
                                                    `{{ str_replace('`','\\`',$log->message) }}`,
                                                    '{{ $log->status }}',
                                                    '{{ $log->created_at }}'

                                                )"
                                            >

                                                Detail

                                            </button>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="6"
                                            class="text-center py-4"
                                        >

                                            No historical message

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.socket.io/4.7.5/socket.io.min.js"></script>

<script>

const socket = io(
    'http://172.4.1.3:3001'
)

socket.on(
    'qr',
    (qr) => {

        document.getElementById(
            'qr-container'
        ).innerHTML = `

            <img
                src="${qr}"
                class="img-fluid rounded-4"
            >

        `
    }
)

async function loadStatus()
{
    const response =
        await fetch(
            'http://172.4.1.3:3001/status'
        )

    const data =
        await response.json()

    if (data.connected) {

        document.getElementById(
            'connection-status'
        ).innerHTML = `

            <span class="badge bg-success fs-6 px-3 py-2">

                CONNECTED

            </span>

        `

        document.getElementById(
            'wa-connection'
        ).innerHTML = 'CONNECTED'

        document.getElementById(
            'wa-jid'
        ).innerHTML =
            data.device.jid ?? '-'

        document.getElementById(
            'wa-name'
        ).innerHTML =
            data.device.name ?? '-'

        document.getElementById(
            'qr-container'
        ).innerHTML = `

            <div class="alert alert-success rounded-4">

                WhatsApp Connected

            </div>

        `
    }
}

loadStatus()

socket.on(
    'connected',
    (data) => {

        if (data.connected) {

            document.getElementById(
                'connection-status'
            ).innerHTML = `

                <span class="badge bg-success fs-6 px-3 py-2">

                    CONNECTED

                </span>

            `

            document.getElementById(
                'wa-connection'
            ).innerHTML = 'CONNECTED'

            document.getElementById(
                'wa-jid'
            ).innerHTML =
                data.device.jid

            document.getElementById(
                'wa-name'
            ).innerHTML =
                data.device.name

            document.getElementById(
                'qr-container'
            ).innerHTML = `

                <div class="alert alert-success rounded-4">

                    WhatsApp Connected

                </div>

            `
        }
    }
)

function generateQR()
{
    alert(
        'QR akan otomatis muncul jika WhatsApp belum terhubung'
    )
}

function disconnectWA()
{
    async function disconnectWA()
 {
    await fetch(
        'http://172.4.1.3:3001/disconnect',
        {
            method: 'POST'
        }
    )

    location.reload()
 }
}

document.getElementById(
    'main-checkbox'
).addEventListener(
    'change',
    function () {

        let checked = this.checked

        document.querySelectorAll(
            '.message-checkbox'
        ).forEach(function(item) {

            item.checked = checked
        })
    }
)
async function loadQR()
{
    const response =
        await fetch(
            'http://172.4.1.3:3001/qr'
        )

    const data =
        await response.json()

    if (data.qr) {

        document.getElementById(
            'qr-container'
        ).innerHTML = `

            <img
                src="${data.qr}"
                class="img-fluid rounded-4"
            >

        `
    }
}

loadQR()
</script>

<div
    class="modal fade"
    id="broadcastModal"
    tabindex="-1"
>

    <div class="modal-dialog modal-lg">

        <div class="modal-content rounded-4 border-0">

            <form
                method="POST"
                action="/settings/whatsapp/broadcast"
            >

                @csrf

                <div class="modal-header">

                    <h5 class="modal-title">

                        Broadcast Message

                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                    ></button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">

                            Target Member

                        </label>

                        <select
                            class="form-select"
                            name="target"
                            required
                        >

                            <option value="ALL">

                                ALL MEMBER

                            </option>

                            <option value="ACTIVE">

                                ACTIVE MEMBER

                            </option>

                            <option value="SUSPEND">

                                SUSPEND MEMBER

                            </option>

                            <option value="OVERDUE">

                                OVERDUE MEMBER

                            </option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            Message

                        </label>

                        <textarea
                            class="form-control"
                            rows="6"
                            name="message"
                            required
                        ></textarea>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        class="btn btn-success rounded-3"
                    >

                        Send Broadcast

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<div
    class="modal fade"
    id="logDetailModal"
    tabindex="-1"
>

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content bg-dark text-white border-0 rounded-4 shadow-lg">

            <div class="modal-header border-secondary">

                <h4
                    class="modal-title fw-bold"
                    id="detail-title"
                >

                    WhatsApp Detail

                </h4>

                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                ></button>

            </div>

            <div class="modal-body p-4">

                <div class="mb-3">

                    <div class="row mb-2">

                        <div class="col-3 text-secondary">

                            To

                        </div>

                        <div class="col-9">

                            :
                            <span id="detail-phone"></span>

                        </div>

                    </div>

                    <div class="row mb-2">

                        <div class="col-3 text-secondary">

                            Subject

                        </div>

                        <div class="col-9">

                            :
                            <span id="detail-reference"></span>

                        </div>

                    </div>

                    <div class="row mb-2">

                        <div class="col-3 text-secondary">

                            Status

                        </div>

                        <div class="col-9">

                            :
                            <span id="detail-status"></span>

                        </div>

                    </div>

                </div>

                <div class="border border-secondary rounded-4 p-4">

                    <div
                        id="detail-message"
                        style="
                            white-space: pre-wrap;
                            line-height: 1.8;
                        "
                    ></div>

                </div>

            </div>

            <div class="modal-footer border-secondary">

                <button
                    type="button"
                    class="btn btn-primary rounded-3"
                    data-bs-dismiss="modal"
                >

                    Close

                </button>

            </div>

        </div>

    </div>

</div>

<script>

function showLogDetail(
    customer,
    phone,
    reference,
    message,
    status,
    createdAt
) {

    document.getElementById(
        'detail-title'
    ).innerHTML =
        reference

    document.getElementById(
        'detail-phone'
    ).innerHTML =
        phone

    document.getElementById(
        'detail-reference'
    ).innerHTML =
        reference

    document.getElementById(
        'detail-message'
    ).innerHTML =
        message

    document.getElementById(
        'detail-status'
    ).innerHTML =

        status === 'SENT'

        ?

        '<span class=\"badge bg-success\">SENT</span>'

        :

        '<span class=\"badge bg-danger\">FAILED</span>'
}


</script>
<script>

function getSelectedIds()
{
    let ids = [];

    document.querySelectorAll(
        '.message-checkbox:checked'
    ).forEach(function(item) {

        ids.push(item.value);

    });

    return ids;
}

function appendIdsToForm(formId)
{
    let form =
        document.getElementById(formId);

    let ids =
        getSelectedIds();

    form.querySelectorAll(
        'input[name="ids[]"]'
    ).forEach(el => el.remove());

    ids.forEach(id => {

        let input =
            document.createElement('input');

        input.type = 'hidden';

        input.name = 'ids[]';

        input.value = id;

        form.appendChild(input);
    });
}

document.getElementById(
    'resendForm'
).addEventListener(
    'submit',
    function() {

        appendIdsToForm(
            'resendForm'
        );
    }
);

document.getElementById(
    'deleteForm'
).addEventListener(
    'submit',
    function() {

        appendIdsToForm(
            'deleteForm'
        );
    }
);


</script>

@endsection