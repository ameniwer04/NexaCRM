<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Facture #{{ $invoice->bill_invoiceid }}</title>
    <style>
        /* إضافة خط يدعم العربية والفرنسية بشكل أفضل */
        body { font-family: sans-serif; font-size: 13px; color: #333; line-height: 1.6; }
        .header-table { width: 100%; margin-bottom: 30px; border: none; }
        .company-name { font-size: 26px; font-weight: bold; color: #534AB7; }
        .invoice-title { font-size: 22px; font-weight: bold; text-align: right; color: #111; }
        .invoice-details { text-align: right; color: #6b7280; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #534AB7; color: white; padding: 12px; text-align: left; text-transform: uppercase; font-size: 11px; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        
        .total-section { margin-top: 20px; width: 40%; margin-left: 60%; }
        .total-row { font-weight: bold; background: #f9f9f9; font-size: 15px; }
        
        .qr-section { 
            margin-top: 50px; 
            text-align: center; 
            border-top: 1px solid #eee; 
            padding-top: 20px; 
        }
        /* تعديل لعرض الـ QR بشكل صحيح */
        .qr-section img { width: 130px; height: 130px; }
        .qr-text { font-size: 10px; color: #888; margin-top: 5px; text-transform: uppercase; }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .paid { background: #dcfce7; color: #16a34a; }
        .unpaid { background: #fee2e2; color: #dc2626; }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td>
                <div class="company-name">NexaCRM</div>
                <div style="color: #6b7280;">SOTETEL - Tunis, Tunisie</div>
            </td>
            <td class="invoice-details">
                <div class="invoice-title">FACTURE</div>
                <div>N°: <strong>#{{ $invoice->bill_invoiceid }}</strong></div>
                <div>Date: {{ $invoice->bill_date }}</div>
                <div style="margin-top: 5px;">
                    <span class="status-badge {{ $invoice->bill_status }}">
                        {{ $invoice->bill_status == 'paid' ? 'Payée' : 'Impayée' }}
                    </span>
                </div>
            </td>
        </tr>
    </table>

    <div style="margin-bottom: 30px;">
        <p style="margin-bottom: 5px; color: #888; font-size: 11px; text-transform: uppercase;">Facturé à :</p>
        <div style="font-size: 16px; font-weight: bold;">
            {{-- تأكد من أن علاقة الـ client موجودة في الموديل --}}
            {{ $invoice->client->client_company_name ?? 'Client #'.$invoice->bill_clientid }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th style="text-align: center;">Qté</th>
                <th style="text-align: right;">Prix Unitaire</th>
                <th style="text-align: right;">Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Prestation de service / Facture ID: #{{ $invoice->bill_invoiceid }}</td>
                <td style="text-align: center;">1</td>
                <td style="text-align: right;">{{ number_format($invoice->bill_final_amount, 2) }} TND</td>
                <td style="text-align: right;">{{ number_format($invoice->bill_final_amount, 2) }} TND</td>
            </tr>
        </tbody>
    </table>

    <table class="total-section">
        <tr class="total-row">
            <td style="padding: 15px;">TOTAL</td>
            <td style="text-align: right; padding: 15px;">{{ number_format($invoice->bill_final_amount, 2) }} TND</td>
        </tr>
    </table>

    {{-- QR Code section --}}
    <div class="qr-section">
        {{-- استدعاء المتغير كما سيرسل من الـ Controller --}}
        <img src="data:image/png;base64, {!! $qrCode !!}">
        <div class="qr-text">
            Scannez pour vérifier la validité de la facture
        </div>
    </div>

</body>
</html>