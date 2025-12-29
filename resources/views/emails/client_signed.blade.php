<!DOCTYPE html>
<html>
<head>
    <title>Confirmation de signature</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h1>Merci {{ $quote->configuration_data['contact']['name'] }},</h1>
    
    <p>Nous confirmons la bonne réception de votre signature pour le devis <strong>#{{ $quote->reference_number }}</strong>.</p>
    
    <p>C'est officiel : votre projet avec Digitweb va pouvoir commencer ! 🚀</p>
    
    <p>Vous trouverez ci-joint la copie de votre devis signé pour vos archives.</p>
    
    <p>Nous reviendrons vers vous très rapidement pour organiser le lancement du projet.</p>
    
    <br>
    <p>Cordialement,<br>
    <strong>L'équipe Digitweb Réunion</strong><br>
    <a href="https://digitweb.re" style="color: #0ea5e9;">www.digitweb.re</a>
    </p>
</body>
</html>