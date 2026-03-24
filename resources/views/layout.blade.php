<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Stagiaires et cartes</title>
</head>
<body>
    <h1>gestion stagiaires / Cartes</h1>
    <a href="{{ route('stagiaires.index') }}">stagiaires</a> /
    <a href="{{ route('cartes.index') }}">Cartes</a>

    @yield('content')
</body>
</html>
