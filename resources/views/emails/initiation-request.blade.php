<!DOCTYPE html>
<html>
<head>
    <title>Nouvelle demande pour devenir Initié</title>
</head>
<body>
    <h1>Nouvelle demande reçue</h1>
    <p>Une nouvelle personne a soumis une demande pour devenir initié via le site web.</p>
    <ul>
        <li><strong>Prénom:</strong> {{ $initiation->first_name }}</li>
        <li><strong>Nom:</strong> {{ $initiation->last_name }}</li>
        <li><strong>Email:</strong> {{ $initiation->email }}</li>
        <li><strong>Téléphone:</strong> {{ $initiation->phone }}</li>
        <li><strong>Quête principale:</strong> {{ $initiation->quest }}</li>
    </ul>
    <hr>
    <p><strong>Message :</strong></p>
    <p>{{ nl2br(e($initiation->message)) }}</p>
</body>
</html>