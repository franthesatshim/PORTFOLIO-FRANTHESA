<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Confirmation d'envoi</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        .confirmation-box {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            border: 2px solid black;
            border-radius: 10px;
            background-color: #f9f9f9;
        }

        h2 {
            color: #333;
        }

        p {
            margin: 10px 0;
            line-height: 1.6;
        }

        .label {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="confirmation-box">
        <h2>Message reçu !</h2>
        <hr>
        <p><span class="label">Nom :</span> {{ $donnees['nom'] }}</p>
        <p><span class="label">Email :</span> {{ $donnees['email'] }}</p>
        <p><span class="label">Message envoyé :</span></p>
        <p>{!! nl2br(e($donnees['message'])) !!}</p>
        <br>
        <a href="{{ route('home') }}" style="text-decoration: none; color: blue;">← Retour au portfolio</a>
    </div>
</body>

</html>
