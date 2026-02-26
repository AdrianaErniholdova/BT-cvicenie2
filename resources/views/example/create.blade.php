<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Násobky čísla n</title>
</head>
<body>

<form method="POST" action="/example/result">
    @csrf
    <h4>Výpočet násobkov čísla n</h4>
    <p>
        <label for="number">Zadaj číslo:</label><br>
        <input type="number" name="number">
    </p>

    <button type="submit">Odoslať</button>
</form>

</body>
</html>
