<!DOCTYPE html>
<html>
<head>
    <title>Nouveau Devis Signé</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2 style="color: #10b981;">Champagne ! 🍾 Un devis a été signé.</h2>
    
    <p>Le client <strong>{{ $quote->configuration_data['contact']['name'] }}</strong> vient de valider le devis.</p>
    
    <div style="background: #f3f4f6; padding: 15px; border-radius: 5px; margin: 20px 0;">
        <ul style="list-style: none; padding: 0;">
            <li><strong>Référence :</strong> {{ $quote->reference_number }}</li>
            <li><strong>Montant :</strong> {{ number_format($quote->total_amount, 2) }} €</li>
            <li><strong>Date de signature :</strong> {{ $quote->signed_at->format('d/m/Y à H:i') }}</li>
            <li><strong>Projet :</strong> {{ ucfirst($quote->configuration_data['project_type']) }}</li>
        </ul>
    </div>

    <p>Le document PDF signé est joint à cet email.</p>
    <p><em>Connecte-toi à ton Dashboard pour lancer le projet !</em></p>
</body>
</html>