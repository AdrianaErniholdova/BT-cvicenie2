<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zobrazenie dát</title>
</head>
<body>

    <h4>Násobky čísla n</h4>
    <p>
        Zadané číslo: <strong>{{ $n }}</strong>
    </p>
    <p>Prvých 10 hodnôt postupnosti:</p>

    <ul>
        @foreach($sequence as $value)
            <li>{{ $value }}</li>
        @endforeach
    </ul>

    <p>
        <a href="/example/create">Späť</a>
    </p>

</body>
</html>
