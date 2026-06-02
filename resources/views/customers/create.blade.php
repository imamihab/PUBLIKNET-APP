<!DOCTYPE html>
<html>
<head>

    <title>PublikNet - Add Customer</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card border-0 shadow-lg">

        <div class="card-body p-4">

            <h3 class="mb-4">
                Add Customer
            </h3>

            <!-- NAVIGATION -->

            <div class="d-flex gap-2 mb-4">

                <button class="btn btn-primary step-btn" data-step="1">
                    Account
                </button>

                <button class="btn btn-secondary step-btn" data-step="2">
                    Member
                </button>

                <button class="btn btn-secondary step-btn" data-step="3">
                    Payment
                </button>

                <button class="btn btn-secondary step-btn" data-step="4">
                    Review
                </button>

            </div>

            <!-- FORM -->

            <form id="provisioningForm">

                <!-- STEP 1 -->

                <div class="step" id="step-1">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">
                                Username
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="username"
                            >

                            <div
                                id="usernameStatus"
                                class="small mt-1"
                            ></div>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Password
                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="password"
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Package
                            </label>

                            <select
                                class="form-select"
                                id="service_package_id"
                            >

                                @foreach($packages as $package)

                                    <option value="{{ $package->id }}">

                                        {{ $package->name }}

                                    </option>

                                @endforeach

                            </select>

                            <div
                                id="packagePreview"
                                class="mt-3"
                            ></div>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Router NAS
                            </label>

                            <select
                                class="form-select"
                                id="nas_id"
                            >

                                @foreach($nas as $router)

                                    <option value="{{ $router->id }}">

                                        {{ $router->name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                </div>

                <!-- STEP 2 -->

                <div class="step d-none" id="step-2">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">
                                Full Name
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="full_name"
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                WhatsApp
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="phone"
                            >

                        </div>

                        <div class="col-md-12">

                            <label class="form-label">
                                Address
                            </label>

                            <textarea
                                class="form-control"
                                id="address"
                            ></textarea>

                        </div>

                    </div>

                </div>

                <!-- STEP 3 -->

                <div class="step d-none" id="step-3">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label class="form-label">
                                Payment Type
                            </label>

                            <select
                                class="form-select"
                                id="payment_type"
                            >

                                <option value="POSTPAID">
                                    POSTPAID
                                </option>

                                <option value="PREPAID">
                                    PREPAID
                                </option>

                            </select>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Billing Period
                            </label>

                            <select
                                class="form-select"
                                id="billing_period"
                            >

                                <option value="FIXED">
                                    FIXED
                                </option>

                                <option value="RECYCLE">
                                    RECYCLE
                                </option>

                            </select>

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Activation Date
                            </label>

                            <input
                                type="date"
                                class="form-control"
                                id="activation_date"
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                VAT %
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                id="vat_percent"
                                value="11"
                            >

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">
                                Discount
                            </label>

                            <input
                                type="number"
                                class="form-control"
                                id="discount_amount"
                                value="0"
                            >

                        </div>

                        <div class="col-md-12">

                            <div
                                id="billingPreview"
                                class="mt-3"
                            ></div>

                        </div>

                    </div>

                </div>

                <!-- STEP 4 -->

                <div class="step d-none" id="step-4">

                    <div id="reviewBox"></div>

                </div>

                <!-- BUTTONS -->

                <div class="mt-4 d-flex justify-content-between">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        id="prevBtn"
                    >
                        Back
                    </button>

                    <button
                        type="button"
                        class="btn btn-primary"
                        id="nextBtn"
                    >
                        Next
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script>

username.addEventListener(
    'keyup',
    async () => {

        if(username.value.length < 3)
        {
            return;
        }

        const response = await fetch(
            '/api/provisioning/validate-username',
            {

                method: 'POST',

                headers: {

                    'Content-Type':
                        'application/json',

                    'Accept':
                        'application/json'

                },

                body: JSON.stringify({

                    username:
                        username.value

                })

            }
        );

        const result =
            await response.json();

        if(result.available)
        {
            usernameStatus.innerHTML =
                '<span class="text-success">Username Available</span>';
        }
        else
        {
            usernameStatus.innerHTML =
                '<span class="text-danger">Username Already Used</span>';
        }

    }
);

service_package_id.addEventListener(
    'change',
    async () => {

        const response = await fetch(
            `/api/provisioning/package-preview/${service_package_id.value}`
        );

        const result =
            await response.json();

        packagePreview.innerHTML = `

            <div class="card border-0 bg-light">

                <div class="card-body">

                    <h6>
                        ${result.name}
                    </h6>

                    <p class="mb-1">
                        Price:
                        Rp ${result.price}
                    </p>

                    <p class="mb-1">
                        Upload:
                        ${result.upload_rate} Kbps
                    </p>

                    <p class="mb-1">
                        Download:
                        ${result.download_rate} Kbps
                    </p>

                    <p class="mb-0">
                        Profile:
                        ${result.mikrotik_profile}
                    </p>

                </div>

            </div>

        `;

        simulateBilling();

    }
);

async function simulateBilling()
{

    if(!service_package_id.value)
    {
        return;
    }

    if(!activation_date.value)
    {
        return;
    }

    const response = await fetch(
        '/api/provisioning/billing-simulation',
        {

            method: 'POST',

            headers: {

                'Content-Type':
                    'application/json',

                'Accept':
                    'application/json'

            },

            body: JSON.stringify({

                service_package_id:
                    service_package_id.value,

                billing_period:
                    billing_period.value,

                activation_date:
                    activation_date.value,

                vat_percent:
                    vat_percent.value,

                discount_amount:
                    discount_amount.value

            })

        }
    );

    const result =
        await response.json();

    billingPreview.innerHTML = `

        <div class="card border-0 bg-light">

            <div class="card-body">

                <h6>
                    Billing Simulation
                </h6>

                <p class="mb-1">
                    Package:
                    Rp ${result.package_price}
                </p>

                <p class="mb-1">
                    Prorata:
                    Rp ${result.prorata_amount}
                </p>

                <p class="mb-1">
                    VAT:
                    Rp ${result.vat_amount}
                </p>

                <p class="mb-1">
                    Discount:
                    Rp ${result.discount_amount}
                </p>

                <hr>

                <h5>
                    Total:
                    Rp ${result.grand_total}
                </h5>

            </div>

        </div>

    `;
}

billing_period.addEventListener(
    'change',
    simulateBilling
);

activation_date.addEventListener(
    'change',
    simulateBilling
);

vat_percent.addEventListener(
    'keyup',
    simulateBilling
);

discount_amount.addEventListener(
    'keyup',
    simulateBilling
);

let currentStep = 1;

const totalSteps = 4;

function showStep(step)
{
    document.querySelectorAll('.step')
        .forEach(el => el.classList.add('d-none'));

    document
        .getElementById(`step-${step}`)
        .classList.remove('d-none');

    document.querySelectorAll('.step-btn')
        .forEach(btn => {

            btn.classList.remove(
                'btn-primary'
            );

            btn.classList.add(
                'btn-secondary'
            );

        });

    document
        .querySelector(`[data-step="${step}"]`)
        .classList.remove('btn-secondary');

    document
        .querySelector(`[data-step="${step}"]`)
        .classList.add('btn-primary');

    if(step === 4)
    {
        renderReview();
    }

    document
        .getElementById('prevBtn')
        .style.display =
            step === 1
                ? 'none'
                : 'inline-block';

    document
        .getElementById('nextBtn')
        .innerText =
            step === 4
                ? 'Create Customer'
                : 'Next';
}

function renderReview()
{
    document.getElementById('reviewBox').innerHTML = `

        <div class="card">

            <div class="card-body">

                <h5>Account</h5>

                <p>
                    Username:
                    ${username.value}
                </p>

                <p>
                    Package ID:
                    ${service_package_id.value}
                </p>

                <p>
                    NAS ID:
                    ${nas_id.value}
                </p>

                <hr>

                <h5>Customer</h5>

                <p>
                    Name:
                    ${full_name.value}
                </p>

                <p>
                    Phone:
                    ${phone.value}
                </p>

                <p>
                    Address:
                    ${address.value}
                </p>

                <hr>

                <h5>Billing</h5>

                <p>
                    Type:
                    ${payment_type.value}
                </p>

                <p>
                    Period:
                    ${billing_period.value}
                </p>

                <p>
                    Activation:
                    ${activation_date.value}
                </p>

            </div>

        </div>

    `;
}

document
    .getElementById('nextBtn')
    .addEventListener('click', async () => {

        if(currentStep < totalSteps)
        {
            currentStep++;

            showStep(currentStep);

            return;
        }

        const payload = {

            account: {

                service_type: 'PPPOE',

                username:
                    username.value,

                password:
                    password.value,

                nas_id:
                    nas_id.value,

                nas_mode:
                    'SPECIFIC',

                service_package_id:
                    service_package_id.value

            },

            customer: {

                full_name:
                    full_name.value,

                phone:
                    phone.value,

                address:
                    address.value

            },

            billing: {

                payment_type:
                    payment_type.value,

                billing_period:
                    billing_period.value,

                activation_date:
                    activation_date.value,

                vat_percent:
                    vat_percent.value,

                discount_amount:
                    discount_amount.value,

                generate_invoice: true,

                invoice_status: 'UNPAID'

            }

        };

        const response = await fetch(
            '/api/provisioning/customers',
            {

                method: 'POST',

                headers: {

                    'Content-Type':
                        'application/json',

                    'Accept':
                        'application/json'

                },

                body: JSON.stringify(
                    payload
                )

            }
        );

        const result =
            await response.json();

        alert(result.message);

        console.log(result);

    });

document
    .getElementById('prevBtn')
    .addEventListener('click', () => {

        if(currentStep > 1)
        {
            currentStep--;

            showStep(currentStep);
        }

    });

showStep(1);

</script>

</body>
</html>