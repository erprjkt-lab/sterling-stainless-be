<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        @page { margin: 20px 28px; }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #000;
        }

        table { width: 100%; border-collapse: collapse; }

        .box { border: 1px solid #000; }

        .title-row td {
            border: 1px solid #000;
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            padding: 4px;
        }

        .company-row td {
            border: 1px solid #000;
            border-top: none;
            text-align: center;
            padding: 6px 8px;
        }
        .company-name { font-size: 20px; font-weight: bold; }
        .company-address { font-size: 9.5px; margin-top: 2px; }
        .company-gstin { font-size: 9.5px; font-weight: bold; margin-top: 2px; }

        .party-table td {
            border: 1px solid #000;
            border-top: none;
            vertical-align: top;
            padding: 6px 8px;
            font-size: 9.5px;
        }
        .party-table .left { width: 60%; }
        .party-table .right { width: 40%; }
        .party-table .right table td { border: none; padding: 1px 0; }
        .party-table .right table .lbl { width: 55%; }

        table.items {
            border: 1px solid #000;
            border-top: none;
        }
        table.items th, table.items td {
            border: 1px solid #000;
            font-size: 9px;
            padding: 4px 5px;
            text-align: center;
            vertical-align: top;
        }
        table.items th { font-weight: bold; }
        table.items tbody tr td { height: 140px; vertical-align: top; }
        .text-left { text-align: left !important; }
        .text-right { text-align: right !important; }

        table.totals-table td {
            border: 1px solid #000;
            border-top: none;
            font-size: 9.5px;
            padding: 3px 8px;
        }
        table.totals-table .words-cell { width: 60%; font-weight: bold; vertical-align: bottom; }
        table.totals-table .sum-cell { width: 40%; padding: 0; }
        table.totals-table .sum-cell table td { border: none; border-bottom: 1px solid #000; padding: 3px 8px; }
        table.totals-table .sum-cell table tr:last-child td { border-bottom: none; }
        table.totals-table .sum-label { text-align: left; }
        table.totals-table .sum-value { text-align: right; font-weight: bold; }
        .grand-total-row td { font-weight: bold; font-size: 10.5px; }

        table.bottom-table td {
            border: 1px solid #000;
            border-top: none;
            vertical-align: top;
            font-size: 9px;
            padding: 6px 8px;
        }
        .bottom-table .bank-cell { width: 55%; }
        .bottom-table .sign-cell { width: 45%; text-align: center; }
        .bottom-table .terms-title { font-weight: bold; margin-bottom: 3px; }
        .bottom-table .sign-space { height: 55px; }
    </style>
</head>
<body>
@php
    $company = \App\Models\CompanyInfo::current();
    $party = $invoice->party;
    $companyStateCode = substr((string) $company->gstin, 0, 2);
    $isInterState = $invoice->party_state_code && $invoice->party_state_code !== $companyStateCode;
@endphp

<table class="box">
    <tr class="title-row">
        <td>TAX INVOICE</td>
    </tr>
    <tr class="company-row">
        <td>
            <div class="company-name">{{ strtoupper($company->name) }}</div>
            <div class="company-address">
                {{ collect([$company->address_line1, $company->address_line2])->filter()->implode(' ') }}
                @if($company->city || $company->pincode)
                    <br>{{ collect([$company->city, $company->pincode])->filter()->implode('-') }}
                @endif
            </div>
            @if($company->gstin)
                <div class="company-gstin">GSTIN NO: {{ $company->gstin }}</div>
            @endif
        </td>
    </tr>
</table>

<table class="party-table">
    <tr>
        <td class="left">
            <strong>Name :</strong> {{ $party->party_name ?? '-' }}<br>
            <strong>Address:-</strong>{{ $party->address }}
            <br><br>
            <strong>Place Of Supply:-</strong> {{ $party->city ?: '-' }}<br>
            <strong>GSTIN NO:-</strong> {{ $invoice->gstin ?: '-' }}
        </td>
        <td class="right">
            <table>
                <tr><td class="lbl">{{ $invoice->status === 'DRAFT' ? 'Debit' : $invoice->status }}</td><td></td></tr>
                <tr><td class="lbl">Invoice No:</td><td>{{ $invoice->invoice_number }}</td></tr>
                <tr><td class="lbl">Date:</td><td>{{ optional($invoice->invoice_date)->format('d.m.Y') }}</td></tr>
            </table>
        </td>
    </tr>
</table>

<table class="items">
    <thead>
        <tr>
            <th style="width: 4%;">Sr.<br>No.</th>
            <th style="width: 20%;">Product Name</th>
            <th style="width: 7%;">HSN /<br>SAC</th>
            @if($isInterState)
                <th style="width: 7%;">IGST<br>%</th>
            @else
                <th style="width: 7%;">SGST<br>%</th>
                <th style="width: 7%;">CGST<br>%</th>
            @endif
            <th style="width: 9%;">Weight</th>
            <th style="width: 9%;">Qut. In Pcs</th>
            <th style="width: 9%;">Rate</th>
            <th style="width: 12%;">Amount<br>Rs.</th>
        </tr>
    </thead>
    <tbody>
        @foreach($invoice->items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td class="text-left">{{ $item->item?->item_name }}</td>
                <td>{{ $item->item?->hsn_code }}</td>
                @if($isInterState)
                    <td>{{ number_format($item->tax_percent, 0) }}%</td>
                @else
                    <td>{{ number_format($item->tax_percent / 2, 0) }}%</td>
                    <td>{{ number_format($item->tax_percent / 2, 0) }}%</td>
                @endif
                <td>{{ number_format($item->qty, 0) }} {{ $item->uom?->code }}</td>
                <td></td>
                <td class="text-right">{{ number_format($item->rate, 2) }}</td>
                <td class="text-right">{{ number_format($item->qty * $item->rate - $item->discount_amount, 2) }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<table class="totals-table">
    <tr>
        <td class="words-cell" rowspan="{{ $isInterState ? 2 : 3 }}">
            {{ \App\Support\IndianNumberToWords::convert((float) $invoice->net_amount) }}
        </td>
        <td class="sum-cell">
            <table>
                <tr>
                    <td class="sum-label">Sub Total</td>
                    <td class="sum-value">{{ number_format($invoice->taxable_amount, 2) }}</td>
                </tr>
                @if($isInterState)
                    <tr>
                        <td class="sum-label">IGST</td>
                        <td class="sum-value">{{ number_format($invoice->tax_amount, 2) }}</td>
                    </tr>
                @else
                    <tr>
                        <td class="sum-label">CGST</td>
                        <td class="sum-value">{{ number_format($invoice->tax_amount / 2, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="sum-label">SGST</td>
                        <td class="sum-value">{{ number_format($invoice->tax_amount / 2, 2) }}</td>
                    </tr>
                @endif
            </table>
        </td>
    </tr>
    <tr class="grand-total-row">
        <td class="sum-cell" style="padding:0;">
            <table>
                <tr>
                    <td class="sum-label">Grand Total</td>
                    <td class="sum-value">{{ number_format($invoice->net_amount, 2) }}</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table class="bottom-table">
    <tr>
        <td class="bank-cell">
            <strong>Bank Name :</strong> {{ $company->bank_name ?: '-' }}<br>
            <strong>Bank A/C No. :</strong> {{ $company->bank_account_number ?: '-' }}<br>
            <strong>RTGS/NEFT.IFS Code:</strong>{{ $company->bank_ifsc ?: '-' }}
            <br><br>
            <div class="terms-title">TEMS &amp; CONDITIONS:</div>
            1) Our Risk and responsibility ceases after goods leaves our premises.<br>
            2) Payment to be made by A/c. payees cheque / D.D. Only.<br>
            3) 12% Interest will be charged after due date<br>
            4) Subject To Rajkot Jurisdiction.<br>
            5) E. &amp; O.E.
        </td>
        <td class="sign-cell">
            For, {{ strtoupper($company->name) }}
            <div class="sign-space"></div>
            Authorized Signatory
        </td>
    </tr>
</table>
</body>
</html>
