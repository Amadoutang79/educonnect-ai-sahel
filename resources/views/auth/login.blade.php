<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduConnect Sahel - Connexion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        * { font-family: 'Inter', sans-serif; }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .input-focus:focus {
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            border-color: #667eea;
            outline: none;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden max-w-5xl w-full">
            <div class="grid md:grid-cols-2">
                <!-- Colonne gauche - Formulaire -->
                <div class="p-8 md:p-10">
                    <div class="mb-8">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="gradient-bg rounded-lg p-2">
                                <i class="fas fa-graduation-cap text-white text-xl"></i>
                            </div>
                            <span class="text-xl font-bold gradient-bg bg-clip-text text-transparent">EduConnect Sahel</span>
                        </div>
                        <h1 class="text-2xl font-bold text-gray-800 mb-2">Bienvenue de retour !</h1>
                        <p class="text-gray-500">Connectez-vous à votre compte pour continuer votre apprentissage.</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Adresse e-mail</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl input-focus transition"
                                   placeholder="exemple@mail.com">
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Mot de passe</label>
                            <input type="password" name="password" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl input-focus transition"
                                   placeholder="••••••••">
                            @error('password')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="remember" class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                                <span class="ml-2 text-sm text-gray-600">Se souvenir de moi</span>
                            </label>
                            <a href="#" class="text-sm text-purple-600 hover:text-purple-700 font-medium">Mot de passe oublié ?</a>
                        </div>

                        <button type="submit" class="w-full gradient-bg text-white font-semibold py-3 rounded-xl hover:opacity-90 transition flex items-center justify-center gap-2">
                            <i class="fas fa-arrow-right-to-bracket"></i>
                            Connexion
                        </button>

                        <div class="relative my-6">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-300"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-2 bg-white text-gray-500">Ou continuer avec</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" class="flex items-center justify-center gap-2 border border-gray-300 rounded-xl py-2 hover:bg-gray-50 transition">
                                <i class="fab fa-google text-red-500"></i>
                                <span class="text-sm font-medium">Google</span>
                            </button>
                            <button type="button" class="flex items-center justify-center gap-2 border border-gray-300 rounded-xl py-2 hover:bg-gray-50 transition">
                                <i class="fab fa-microsoft text-blue-600"></i>
                                <span class="text-sm font-medium">Microsoft</span>
                            </button>
                        </div>
                    </form>

                    <p class="text-center text-gray-600 mt-6">
                        Pas encore de compte ?
                        <a href="{{ route('register') }}" class="text-purple-600 font-semibold hover:underline">Créer un compte</a>
                    </p>
                </div>

                <!-- Colonne droite - Image et témoignage -->
                <div class="gradient-bg p-8 md:p-10 text-white hidden md:flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-8">
                            <div class="bg-white/20 rounded-lg p-2">
                                <i class="fas fa-graduation-cap text-white text-xl"></i>
                            </div>
                            <span class="text-xl font-bold">EduConnect Sahel</span>
                        </div>
                        
                        <div class="mt-8">
                            <div class="bg-white/10 rounded-2xl p-6 backdrop-blur-sm">
                                <i class="fas fa-quote-left text-3xl opacity-50 mb-4"></i>
                                <p class="text-lg leading-relaxed">
                                    "EduConnect Sahel a transformé notre façon d'apprendre et d'enseigner."
                                </p>
                                <div class="mt-4 flex items-center gap-3">
                                    <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center">
                                        <i class="fas fa-chalkboard-user"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold">Professeur Mariam</p>
                                        <p class="text-sm opacity-75">Lycée de Bamako</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white/10 rounded-xl p-4">
                                <i class="fas fa-book-open text-2xl mb-2"></i>
                                <p class="text-sm font-medium">Cours en ligne</p>
                                <p class="text-xs opacity-75">Accédez à des ressources de qualité</p>
                            </div>
                            <div class="bg-white/10 rounded-xl p-4">
                                <i class="fas fa-robot text-2xl mb-2"></i>
                                <p class="text-sm font-medium">Assistant IA</p>
                                <p class="text-xs opacity-75">Apprenez avec l'intelligence artificielle</p>
                            </div>
                            <div class="bg-white/10 rounded-xl p-4">
                                <i class="fas fa-chart-line text-2xl mb-2"></i>
                                <p class="text-sm font-medium">Suivi personnalisé</p>
                                <p class="text-xs opacity-75">Suivez vos progrès en temps réel</p>
                            </div>
                            <div class="bg-white/10 rounded-xl p-4">
                                <i class="fas fa-users text-2xl mb-2"></i>
                                <p class="text-sm font-medium">Communauté</p>
                                <p class="text-xs opacity-75">Échangez avec d'autres apprenants</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>