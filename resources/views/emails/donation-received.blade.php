<!DOCTYPE html>
<html>
<head>
    <title>Nouveau Don Reçu</title>
</head>
<body>
    <h1>Un nouveau don a été enregistré !</h1>
    <p>Un don a été initié sur le site web. Voici les détails :</p>
    <ul>
        <li><strong>Donateur :</strong> {{ $donation->first_name }} {{ $donation->last_name }}</li>
        <li><strong>Email :</strong> {{ $donation->email }}</li>
        <li><strong>Montant :</strong> {{ number_format($donation->amount, 2, ',', ' ') }} €</li>
        <li><strong>Méthode de paiement choisie :</strong> {{ $donation->payment_method }}</li>
        <li><strong>Statut actuel :</strong> {{ $donation->status }}</li>
    </ul>
    <p>Pensez à vérifier votre plateforme de paiement pour confirmer la transaction.</p>
</body>
</html>