<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branche overzicht</title>
</head>
<body>
    <h1>Branche overzicht</h1>
    
    @if($branches->isEmpty())
        <p>Geen Branche gevonden.</p>
    @else
        <div class="branche-list">
            @foreach($branches as $branche)
                <div class="branches-item">
                    <h2>
                        <a href="/branches/{{ $branche->id }}">{{ $branche->titel }}</a>
                    </h2>
                    <p>{{ $branche->omschrijving }}</p>
                </div>
            @endforeach
        </div>
    @endif
</body>
</html>