<!DOCTYPE html>
<html>
<head>
    <title>Nouvelle demande de guidance spirituelle</title>
</head>
<body>
    <h1>Nouvelle demande de guidance</h1>
    <p>Une nouvelle demande a été envoyée depuis le site web.</p>
    <ul>
        <li><strong>Nom :</strong> {{ $guidanceRequest->name }}</li>
        <li><strong>Email :</strong> {{ $guidanceRequest->email }}</li>
        <li><strong>Téléphone :</strong> {{ $guidanceRequest->phone }}</li>
        <li><strong>Service :</strong> {{ $guidanceRequest->service_type }}</li>
    </ul>
    <hr>
    <p><strong>Message :</strong></p>
    <p>{!! nl2br(e($guidanceRequest->message)) !!}</p>
</body>
</html>
