<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Devis {{ $quote->reference_number }}</title>
    <style>
        @page { margin: 0; }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #334155;
            font-size: 13px; /* Légère réduction pour gagner de la place */
            margin: 0;
            background-color: #ffffff;
        }
        /* Wrapper principal pour éviter que le contenu touche les bords */
        .wrapper { padding: 40px; }

        /* Helpers */
        .w-full { width: 100%; }
        .w-half { width: 50%; vertical-align: top; }
        table { width: 100%; border-collapse: collapse; }
        
        /* Header compact */
        .header { margin-bottom: 30px; }
        .logo { font-size: 24px; font-weight: 800; color: #0c4a6e; }
        .logo span { color: #0ea5e9; }
        .invoice-meta { text-align: right; }
        .badge { 
            background: #f0f9ff; color: #0ea5e9; padding: 4px 8px; 
            border-radius: 4px; font-size: 10px; font-weight: bold; text-transform: uppercase;
        }

        /* Info boxes */
        .box-container { margin-bottom: 30px; }
        .box-title { font-size: 10px; text-transform: uppercase; color: #64748b; font-weight: bold; margin-bottom: 5px; }
        .box-content { font-size: 14px; font-weight: 500; color: #0f172a; line-height: 1.4; }

        /* Table */
        .items-table { width: 100%; margin-bottom: 20px; }
        .items-table th { text-align: left; padding: 10px 0; border-bottom: 2px solid #e2e8f0; color: #64748b; font-size: 11px; text-transform: uppercase; }
        .items-table td { padding: 15px 0; border-bottom: 1px solid #f1f5f9; }
        .amount { text-align: right; font-weight: bold; }

        /* Totals */
        .totals { width: 40%; margin-left: auto; background: #f8fafc; padding: 15px; border-radius: 8px; }
        .total-row td { padding: 5px 0; }
        .total-final { font-size: 16px; font-weight: 800; color: #0ea5e9; padding-top: 10px; border-top: 1px solid #e2e8f0; }

        /* Signature Section (Le nouveau bloc) */
        .signature-area { margin-top: 40px; page-break-inside: avoid; }
        .sign-box {
            width: 45%;
            height: 120px;
            border: 1px dashed #cbd5e1;
            background: #f8fafc;
            border-radius: 8px;
            padding: 15px;
            float: right; /* Signature client à droite */
        }
        .sign-title { font-size: 11px; font-weight: bold; color: #64748b; margin-bottom: 10px; }
        .sign-img { max-height: 80px; max-width: 100%; display: block; margin-top: 5px; }
        
        /* Legal Footer */
        .footer { 
            position: fixed; bottom: 30px; left: 40px; right: 40px; 
            text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 15px; 
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <table class="header">
            <tr>
                <td class="w-half">
                    <div class="logo">Digitweb<span>.re</span></div>
                </td>
                <td class="w-half invoice-meta">
                    <div style="font-size: 18px; font-weight: bold; color: #0f172a;">DEVIS #{{ $quote->reference_number }}</div>
                    <div style="margin-top: 5px;"><span class="badge">Validité : 30 Jours</span></div>
                </td>
            </tr>
        </table>

        <table class="box-container">
            <tr>
                <td class="w-half">
                    <div class="box-title">Émetteur</div>
                    <div class="box-content">
                        Digitweb Réunion<br>
                        14 Rue de la Technopole<br>
                        97490 Saint-Denis
                    </div>
                </td>
                <td class="w-half">
                    <div class="box-title">Client</div>
                    <div class="box-content">
                        {{ $quote->configuration_data['contact']['name'] }}<br>
                        {{ $quote->configuration_data['contact']['email'] }}
                    </div>
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr><th>Description</th><th class="amount">Montant</th></tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong style="color: #0f172a;">Pack Web : {{ ucfirst($quote->configuration_data['project_type']) }}</strong><br>
                        <span style="color: #64748b; font-size: 12px;">Design {{ ucfirst($quote->configuration_data['design_level'] ?? 'Standard') }}</span>
                    </td>
                    <td class="amount">{{ number_format($quote->total_amount, 2, ',', ' ') }} €</td>
                </tr>
            </tbody>
        </table>

        <div class="totals">
            <table>
                <tr class="total-row">
                    <td>Total Brut</td>
                    <td class="amount">{{ number_format($quote->total_amount, 2, ',', ' ') }} €</td>
                </tr>
                <tr class="total-row">
                    <td class="total-final">Net à payer</td>
                    <td class="total-final amount">{{ number_format($quote->total_amount, 2, ',', ' ') }} €</td>
                </tr>
            </table>
            <div style="font-size: 10px; color: #64748b; margin-top: 10px; font-style: italic;">
                TVA non applicable, art. 293 B du CGI
            </div>
        </div>

        <div class="signature-area">
            <div class="sign-box">
                <div class="sign-title">
                    Bon pour accord et Signature
                    @if($quote->signed_at)
                        <span style="font-weight: normal;">(Signé le {{ $quote->signed_at->format('d/m/Y') }})</span>
                    @endif
                </div>
                
                @if($quote->signature_path)
                    <img src="{{ storage_path('app/public/' . $quote->signature_path) }}" class="sign-img" alt="Signature">
                @else
                    <div style="height: 60px;"></div>
                @endif
            </div>
        </div>
    </div>

    <div class="footer">
        Digitweb Réunion - SIRET: 123 456 789 00012 - Document généré par Digitweb Simulator.
    </div>
</body>
</html>