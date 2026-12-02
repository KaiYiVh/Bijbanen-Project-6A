<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vacaturen van Bijbanen Haarlem</title>
</head>
<body>
    <h1>Vacaturen van Bijbanen Haarlem</h1>

    @if($vacature->isEmpty())
        <p>Geen Vacature gevonden.</p>
    @else
        @foreach($vacature as $vacatures)
            <div>
                <h2>
                    <a href="/vacatures/{{ $vacatures->id }}">{{ $vacatures->titel }}</a>
                </h2>
                <p>{{ $vacatures->omschrijving }}</p>
                <p>Branche: {{ $vacatures->branche->titel ?? 'Onbekend' }}</p>
        @endforeach
    @endif
</body>
</html>