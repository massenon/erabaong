<!DOCTYPE html>
<html>
<head>
    <title>Nouveau Message de Contact</title>
</head>
<body>
    <h1>Nouveau message reçu depuis le site ERABA</h1>
    <p><strong>De :</strong> {{ $contactMessage->name }} ({{ $contactMessage->email }})</p>
    <p><strong>Téléphone :</strong> {{ $contactMessage->phone ?? 'Non fourni' }}</p>
    <p><strong>Sujet :</strong> {{ $contactMessage->subject }}</p>
    <hr>
    <p><strong>Message :</strong></p>
    <p>{{ nl2br(e($contactMessage->message)) }}</p>
</body>
</html>