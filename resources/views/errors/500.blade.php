<!DOCTYPE html>
<html lang="pt-br" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erro no Servidor</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #030712; color: #f9fafb; }
    </style>
</head>
<body class="min-h-screen bg-gray-900 flex items-center justify-center text-center px-4">

    <div>
        <h1 class="text-6xl md:text-9xl font-extrabold text-red-500">500</h1>
        <h2 class="mt-4 text-3xl md:text-5xl font-bold text-white">Ocorreu um Erro Inesperado</h2>
        <p class="mt-4 text-lg text-gray-400">Nossa equipe já foi notificada sobre o problema. Por favor, tente novamente mais tarde.</p>

        <div class="mt-8">
            <a href="{{ route('home') }}" class="inline-block bg-green-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-green-600 transition-colors">
                Voltar para a Página Inicial
            </a>
        </div>
    </div>

</body>
</html>