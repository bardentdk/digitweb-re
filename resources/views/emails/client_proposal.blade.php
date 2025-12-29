<h1>Bonjour {{ $quote->configuration_data['contact']['name'] }},</h1>
<p>Merci pour votre intérêt pour Digitweb.</p>
<p>Veuillez trouver ci-joint votre estimation détaillée pour votre projet <strong>{{ ucfirst($quote->configuration_data['project_type']) }}</strong>.</p>

<p>Pour valider ce devis et démarrer le projet, vous pouvez le signer électroniquement en cliquant ci-dessous :</p>

<a href="{{ route('quote.sign.show', $quote->id) }}" style="background-color: #0ea5e9; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 20px 0;">
    ✍️ Signer le devis en ligne
</a>

<p>Cordialement,<br>L'équipe Digitweb.</p>