<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">

    <title>
        Invoice PDF
    </title>

    <style>

        body {

            font-family: DejaVu Sans, sans-serif;
            color: #1e293b;
            margin: 28px;
            font-size: 11px;
        }

        * {

            box-sizing: border-box;
        }

        .top-header {

            width: 100%;
            margin-bottom: 22px;
            padding-bottom: 15px;
            border-bottom: 3px solid #2563eb;
        }

        .logo {

            width: 190px;
            max-height: 90px;
            object-fit: contain;
            margin-bottom: 8px;
        }

        .company-name {

            font-size: 18px;
            font-weight: bold;
            color: #2563eb;
            margin-top: 2px;
        }

        .company-info {

            color: #64748b;
            font-size: 10px;
            line-height: 1.7;
            margin-top: 5px;
        }

        .invoice-box {

            text-align: right;
        }

        .invoice-title {

            font-size: 42px;
            font-weight: bold;
            color: #0f172a;
            letter-spacing: 2px;
        }

        .invoice-meta {

            margin-top: 10px;
            font-size: 11px;
            color: #475569;
            line-height: 1.9;
        }

        .section {

            margin-bottom: 18px;
        }

        .section-title {

            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #0f172a;
            border-left: 4px solid #2563eb;
            padding-left: 10px;
        }

        .info-table {

            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
        }

        .info-table td {

            padding: 9px 12px;
            border: 1px solid #dbeafe;
        }

        .info-table td:first-child {

            width: 28%;
            background: #f8fafc;
            font-weight: bold;
            color: #334155;
        }

        .billing-table {

            width: 100%;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
        }

        .billing-table th {

            background: #2563eb;
            color: white;
            padding: 11px;
            text-align: left;
            font-size: 11px;
        }

        .billing-table td {

            padding: 11px;
            border: 1px solid #dbeafe;
        }

        .billing-table tbody tr:nth-child(even) {

            background: #f8fafc;
        }

        .text-end {

            text-align: right;
        }

        .badge {

            display: inline-block;
            padding: 5px 13px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: bold;
        }

        .paid {

            background: #dcfce7;
            color: #166534;
        }

        .unpaid {

            background: #fee2e2;
            color: #991b1b;
        }

        .bottom-section {

            width: 100%;
            margin-top: 18px;
        }

        .summary-box {

            width: 48%;
            float: left;
            border: 1px solid #dbeafe;
            border-radius: 12px;
            overflow: hidden;
        }

        .payment-box {

            width: 48%;
            float: right;
            border: 1px solid #dbeafe;
            border-radius: 12px;
            overflow: hidden;
        }

        .box-header {

            background: #2563eb;
            color: white;
            padding: 12px 14px;
            font-weight: bold;
            font-size: 12px;
        }

        .summary-table {

            width: 100%;
            border-collapse: collapse;
        }

        .summary-table td {

            padding: 11px 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        .summary-total {

            font-size: 22px;
            font-weight: bold;
            color: #2563eb;
        }

        .payment-content {

            padding: 14px;
            font-size: 10px;
            line-height: 1.8;
            color: #475569;
        }

        .footer {

            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px dashed #cbd5e1;
            text-align: center;
            font-size: 10px;
            color: #64748b;
            line-height: 1.8;
        }

        .watermark {

            position: fixed;
            top: 40%;
            left: 12%;
            font-size: 90px;
            color: rgba(37,99,235,.04);
            transform: rotate(-25deg);
            z-index: -1;
            font-weight: bold;
        }

    </style>

</head>
<body>

<div class="watermark">

    {{ $company->company_name }}

</div>

<!-- HEADER -->

<table
    class="top-header"
    border="0"
>

    <tr>

        <td width="60%">

            @if($company?->company_logo)

                <img
                    src="{{ public_path('storage/' . $company->company_logo) }}"
                    class="logo"
                >

            @endif

            <div class="company-name">

                {{ $company->company_name }}

            </div>

            <div class="company-info">

                {{ $company->company_address }}

                <br>

                {{ $company->company_phone }}

                |

                {{ $company->company_email }}

                <br>

                {{ $company->company_website }}

            </div>

        </td>

        <td
            width="40%"
            class="invoice-box"
        >

            <div class="invoice-title">

                INVOICE

            </div>

            <div class="invoice-meta">

                <strong>Invoice No</strong>
                :
                {{ $invoice->invoice_number }}

                <br>

                <strong>Billing Period</strong>
                :
                {{ $invoice->period }}

                <br>

                <strong>Due Date</strong>
                :
                {{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}

            </div>

        </td>

    </tr>

</table>

<!-- CUSTOMER -->

<div class="section">

    <div class="section-title">

        Customer Information

    </div>

    <table class="info-table">

        <tr>

            <td>Customer Name</td>

            <td>

                {{ $invoice->customer->full_name }}

            </td>

        </tr>

        <tr>

            <td>Customer ID</td>

            <td>

                {{ $invoice->customer->customer_code }}

            </td>

        </tr>

        <tr>

            <td>Address</td>

            <td>

                {{ $invoice->customer->address }}

            </td>

        </tr>

        <tr>

            <td>Phone Number</td>

            <td>

                {{ $invoice->customer->phone }}

            </td>

        </tr>

    </table>

</div>

<!-- SERVICE -->

<div class="section">

    <div class="section-title">

        Service Information

    </div>

    <table class="info-table">

        <tr>

            <td>PPPoE Username</td>

            <td>

                {{ $service->username }}

            </td>

        </tr>

        <tr>

            <td>Package</td>

            <td>

                {{ $service->package_name }}

            </td>

        </tr>

        <tr>

            <td>Status</td>

            <td>

                @if($invoice->status == 'PAID')

                    <span class="badge paid">

                        PAID

                    </span>

                @else

                    <span class="badge unpaid">

                        UNPAID

                    </span>

                @endif

            </td>

        </tr>

    </table>

</div>

<!-- BILLING -->

<div class="section">

    <div class="section-title">

        Billing Detail

    </div>

    <table class="billing-table">

        <thead>

            <tr>

                <th>Description</th>

                <th width="25%">
                    Amount
                </th>

            </tr>

        </thead>

        <tbody>

            <tr>

                <td>

                    {{ $service->package_name }}
                    Internet Service
                    ({{ $invoice->period }})

                </td>

                <td>

                    Rp {{ number_format($invoice->amount,0,',','.') }}

                </td>

            </tr>

        </tbody>

    </table>

</div>

<!-- BOTTOM -->

<div class="bottom-section">

    <!-- SUMMARY -->

    <div class="summary-box">

        <div class="box-header">

            BILLING SUMMARY

        </div>

        <table class="summary-table">

            <tr>

                <td>Subtotal</td>

                <td class="text-end">

                    Rp {{ number_format($invoice->amount,0,',','.') }}

                </td>

            </tr>

            <tr>

                <td>PPN</td>

                <td class="text-end">

                    Rp 0

                </td>

            </tr>

            <tr>

                <td class="summary-total">

                    TOTAL

                </td>

                <td class="summary-total text-end">

                    Rp {{ number_format($invoice->amount,0,',','.') }}

                </td>

            </tr>

        </table>

    </div>

    <!-- PAYMENT -->

    <div class="payment-box">

        <div class="box-header">

            PAYMENT INFORMATION

        </div>

        <div class="payment-content">

            {!! nl2br(e($company->payment_info)) !!}

        </div>

    </div>

</div>

<div style="clear: both;"></div>

<!-- FOOTER -->

<div class="footer">

    {!! nl2br(e($company->invoice_footer)) !!}

</div>

</body>
</html>