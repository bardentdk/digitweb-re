<h1>Nouveau Lead ! 🚀</h1>
<p>Un client vient de générer un devis.</p>
<ul>
    <li><strong>Client :</strong> {{ $quote->configuration_data['contact']['name'] }}</li>
    <li><strong>Email :</strong> {{ $quote->configuration_data['contact']['email'] }}</li>
    <li><strong>Montant :</strong> {{ $quote->total_amount }} €</li>
</ul>
<p>Le devis est en pièce jointe.</p>