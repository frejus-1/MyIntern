<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h2 {
            text-align: center;
        }
        p {
            font-size: 14px;
        }
    </style>
</head>
<body>

    <h2>Rapport</h2>

    <p><strong>Date :</strong> {{ $rapport->date }}</p>

    <p><strong>Contenu :</strong></p>
    <p>{{ $rapport->contenu }}</p>

</body>
</html>