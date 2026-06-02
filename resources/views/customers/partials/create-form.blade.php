<div class="container py-2">

    <form id="provisioningForm">

        <!-- NAVIGATION -->

        <div
            class="d-flex gap-3 mb-5 flex-wrap justify-content-center"
        >

            <button
                type="button"
                class="btn step-btn-modern active-step"
                data-step="1"
            >
                Account
            </button>

            <button
                type="button"
                class="btn step-btn-modern"
                data-step="2"
            >
                Member
            </button>

            <button
                type="button"
                class="btn step-btn-modern"
                data-step="3"
            >
                Payment
            </button>

            <button
                type="button"
                class="btn step-btn-modern"
                data-step="4"
            >
                Review
            </button>

        </div>

        <!-- STEP 1 -->

        <div class="step" id="step-1">

            <div class="section-card">

                <div class="section-title">

                    <i class="bi bi-router-fill"></i>

                    PPP Account Configuration

                </div>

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

                                    {{ $router->shortname }}
                                    -
                                    {{ $router->nasname }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>  
            </div>

        </div>

       <!-- STEP 2 -->

        <div class="step d-none" id="step-2">

            <div class="section-card">

                <div class="section-title">

                    <i class="bi bi-person-fill"></i>

                    Customer Information

                </div>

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

    </div>

       <!-- STEP 3 -->

        <div class="step d-none" id="step-3">

            <div class="section-card">

                <div class="section-title">

                    <i class="bi bi-credit-card"></i>

                    Billing Configuration

                </div>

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
    </div>

        <!-- STEP 4 -->

        <div class="step d-none" id="step-4">

            <div id="reviewBox"></div>

        </div>

        <!-- BUTTON -->

        <div class="mt-4 d-flex justify-content-between">

            <button
                type="button"
                class="btn rounded-4 px-4 back-btn"
                id="prevBtn"
            >
                Back
            </button>

            <button
                type="button"
                class="btn rounded-4 px-4 next-btn"
                id="nextBtn"
            >
                Next
            </button>

        </div>

    </form>

</div>

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        let currentStep = 1;

        const totalSteps = 4;

        function showStep(step)
{

    /*
    |----------------------------------
    | Hide All Steps
    |----------------------------------
    */

    document
        .querySelectorAll('.step')
        .forEach((el) => {

            el.classList.add('d-none');

        });

    /*
    |----------------------------------
    | Show Current Step
    |----------------------------------
    */

    document
        .getElementById(`step-${step}`)
        .classList.remove('d-none');

    /*
    |----------------------------------
    | Reset Step Buttons
    |----------------------------------
    */

    document
        .querySelectorAll('.step-btn-modern')
        .forEach((btn) => {

            btn.classList.remove(
                'active-step'
            );

            btn.classList.remove(
                'completed-step'
            );

        });

    /*
    |----------------------------------
    | Completed Step
    |----------------------------------
    */

    document
        .querySelectorAll('.step-btn-modern')
        .forEach((btn) => {

            const btnStep =
                parseInt(
                    btn.dataset.step
                );

            if(btnStep < step)
            {
                btn.classList.add(
                    'completed-step'
                );
            }

        });

    /*
    |----------------------------------
    | Current Step
    |----------------------------------
    */

    document
        .querySelector(
            `[data-step="${step}"]`
        )
        .classList.add(
            'active-step'
        );

    /*
    |----------------------------------
    | Navigation Button
    |----------------------------------
    */

    prevBtn.style.display =
        step === 1
            ? 'none'
            : 'inline-block';

    if(step === totalSteps)
        {

            nextBtn.innerText =
                'Create Customer';

            nextBtn.classList.add(
                'create-btn'
            );

        }
        else
        {

            nextBtn.innerText =
                'Next';

            nextBtn.classList.remove(
                'create-btn'
            );

        }

    /*
    |----------------------------------
    | Review
    |----------------------------------
    */

    if(step === 4)
    {
        renderReview();
    }

}

        function renderReview()
        {

            reviewBox.innerHTML = `

                <div class="card border-0 bg-light">

                    <div class="card-body">

                        <h5 class="mb-3">
                            Review Data
                        </h5>

                        <p>
                            <strong>Username:</strong>
                            ${username.value}
                        </p>

                        <p>
                            <strong>Full Name:</strong>
                            ${full_name.value}
                        </p>

                        <p>
                            <strong>Phone:</strong>
                            ${phone.value}
                        </p>

                        <p>
                            <strong>Billing:</strong>
                            ${payment_type.value}
                        </p>

                    </div>
                <div id="toastContainer"></div>
                </div>

            `;

        }

        nextBtn.addEventListener(
            'click',
            async () => {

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

                        billing_type:
                            payment_type.value,

                        billing_mode:
                            billing_period.value,

                        activation_date:
                            activation_date.value,

                        vat_percent:
                            vat_percent.value,

                        discount_amount:
                            discount_amount.value,

                        generate_invoice: true,

                        invoice_status:
                            'UNPAID'

                    }

                };

                const response = await fetch(
                    '/customers/provision',
                    {

                        method: 'POST',

                        headers: {

                            'Content-Type':
                                'application/json',

                            'Accept':
                                'application/json',

                            'X-CSRF-TOKEN':
                                document
                                    .querySelector(
                                        'meta[name=\"csrf-token\"]'
                                    )
                                    .getAttribute(
                                        'content'
                                    )

                        },

                        body: JSON.stringify(
                            payload
                        )

                    }
                );

                const result =
                    await response.json();

                console.log(result);

                if(response.ok)
                 {

                    showToast(
                        'success',
                        'Customer created successfully'
                    );

                    location.reload();

                 }
                else
                {

                   showToast(
                        'danger',
                        result.message ??
                        'Provisioning failed'
                    );

                }

            }
        );

        prevBtn.addEventListener(
            'click',
            () => {

                if(currentStep > 1)
                {
                    currentStep--;

                    showStep(currentStep);
                }

            }
        );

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
                                'application/json',

                            'X-CSRF-TOKEN':
                                document
                                    .querySelector(
                                        'meta[name=\"csrf-token\"]'
                                    )
                                    .getAttribute(
                                        'content'
                                    )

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
                        '<span class=\"text-success\">Username Available</span>';
                }
                else
                {
                    usernameStatus.innerHTML =
                        '<span class=\"text-danger\">Username Already Used</span>';
                }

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
                            'application/json',

                        'X-CSRF-TOKEN':
                            document
                                .querySelector(
                                    'meta[name=\"csrf-token\"]'
                                )
                                .getAttribute(
                                    'content'
                                )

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

                        <p>
                            Total:
                            Rp ${result.grand_total}
                        </p>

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

        showStep(1);

    }
);
function showToast(
    type,
    message
) {

    const toast =
        document.createElement('div');

    toast.className =
        `modern-toast ${type}`;

    toast.innerHTML = `

        <div class="toast-icon">

            ${
                type === 'success'

                ?

                '<i class="bi bi-check-circle-fill"></i>'

                :

                '<i class="bi bi-exclamation-triangle-fill"></i>'
            }

        </div>

        <div class="toast-content">

            ${message}

        </div>

    `;

    document
        .getElementById(
            'toastContainer'
        )
        .appendChild(toast);

    setTimeout(() => {

        toast.classList.add(
            'show-toast'
        );

    }, 100);

    setTimeout(() => {

        toast.classList.remove(
            'show-toast'
        );

        setTimeout(() => {

            toast.remove();

        }, 400);

    }, 3500);
}
</script>

<style>

    #toastContainer {

    position: fixed;

    top: 25px;

    right: 25px;

    z-index: 99999;

    display: flex;

    flex-direction: column;

    gap: 15px;

}

.modern-toast {

    min-width: 340px;

    max-width: 420px;

    padding: 18px 20px;

    border-radius: 22px;

    backdrop-filter: blur(18px);

    display: flex;

    align-items: center;

    gap: 15px;

    transform: translateX(120%);

    opacity: 0;

    transition: all .45s ease;

    box-shadow:
        0 10px 40px rgba(0,0,0,.12);

}

.show-toast {

    transform: translateX(0);

    opacity: 1;

}

.modern-toast.success {

    background:
        linear-gradient(
            135deg,
            rgba(22,163,74,.95),
            rgba(21,128,61,.92)
        );

    color: white;

}

.modern-toast.danger {

    background:
        linear-gradient(
            135deg,
            rgba(220,38,38,.95),
            rgba(185,28,28,.92)
        );

    color: white;

}

.toast-icon {

    font-size: 28px;

    display: flex;

    align-items: center;

    justify-content: center;

}

.toast-content {

    font-size: 14px;

    font-weight: 600;

    line-height: 1.6;

}

.section-card {

    background: white;

    border-radius: 24px;

    padding: 30px;

    box-shadow:
        0 5px 25px rgba(0,0,0,.05);

}

.section-title {

    font-size: 18px;

    font-weight: 700;

    margin-bottom: 25px;

    display: flex;

    align-items: center;

    gap: 10px;

}

.step-btn-modern {

    border: none;

    border-radius: 16px;

    padding: 12px 22px;

    background: #e2e8f0;

    color: #334155;

    font-weight: 600;

}

.completed-step {

    background: #16a34a !important;

    color: white !important;

}

.active-step {

    background:
        linear-gradient(
            135deg,
            #2563eb,
            #1d4ed8
        ) !important;

    color: white !important;

}

#provisioningForm .form-control,
#provisioningForm .form-select {

    min-height: 52px;

    border-radius: 14px;

    border: 1px solid #dbe3ee;

}

#provisioningForm textarea {

    border-radius: 14px;

}

#provisioningForm label {

    font-weight: 600;

    margin-bottom: 8px;

}
.back-btn {

    background: #fee2e2;

    color: #dc2626;

    border: none;

    font-weight: 600;

}

.back-btn:hover {

    background: #fecaca;

    color: #b91c1c;

}

.next-btn {

    background:
        linear-gradient(
            135deg,
            #2563eb,
            #1d4ed8
        );

    color: white;

    border: none;

    font-weight: 600;

}

.next-btn:hover {

    opacity: .95;

}

.create-btn {

    background: #dcfce7 !important;

    color: #166534 !important;

}
</style>