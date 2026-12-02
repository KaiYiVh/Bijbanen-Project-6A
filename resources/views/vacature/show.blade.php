<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $vacature->titel }}</title>
</head>
<body>
    <h1>{{ $vacature->titel }}</h1>
            <p>{{ $vacature->omschrijving }}</p>
            <p>Branche: {{ $vacature->branche->titel ?? 'Onbekend' }}</p>
            <p>Aantal uur per week: {{ $vacature->aantal_uur_per_week }}</p>
            <p>Minimumleeftijd: {{ $vacature->minimumleeftijd}} </p>
            <p>Uurloon: {{  $vacature->uurloon }} </p>
    <a href="/vacatures">← Terug naar alle Vacatures</a>
</body>
</html>