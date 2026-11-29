
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compte suspendu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-100 p-6">

    <div class="max-w-md w-full bg-white rounded-2xl shadow-lg p-8 text-center">

        <div class="text-5xl mb-5">
            ⚠️
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-4">
            Compte suspendu
        </h1>

        <div role="alert"
             class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-6">

            Votre compte a été temporairement suspendu.
            Vous ne pouvez actuellement pas accéder à votre espace personnel.

        </div>

        <p class="text-gray-600 text-sm mb-6">
            Si vous pensez qu'il s'agit d'une erreur,
            veuillez contacter l'administration.
        </p>

        <a href="{{ route('login') }}"
           class="inline-block bg-gray-800 text-white px-6 py-3 rounded-lg hover:bg-gray-700">

            Retour à la connexion

        </a>

    </div>

</body>
</html>
