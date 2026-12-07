<!DOCTYPE html>
<html>
<head>
    <title>Nouvelle Demande de Visite du Sanctuaire</title>
</head>
<body>
    <h1>Nouvelle demande de visite reçue</h1>
    <ul>
        <li><strong>Nom :</strong> {{ $visitRequest->name }}</li>
        <li><strong>Email :</strong> {{ $visitRequest->email }}</li>
        <li><strong>Téléphone :</strong> {{ $visitRequest->phone }}</li>
        <li><strong>Nombre de personnes :</strong> {{ $visitRequest->person_count }}</li>
        <li><strong>Type de visite :</strong> {{ $visitRequest->visit_type }}</li>
        <li><strong>Date(s) souhaitée(s) :</strong> {{ $visitRequest->visit_date }}</li>
    </ul>
    <hr>
    <p><strong>Message :</strong></p>
    <p>{{ nl2br(e($visitRequest->message)) }}</p>
</body>
</html>