<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduConnect AI Sahel - L'éducation intelligente pour l'Afrique</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gradient-text {
            background: linear-gradient(135deg, #1e40af 0%, #7e22ce 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-pattern {
            background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC" fill-opacity="0.05"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
        }
    </style>
</head>
<body class="hero-pattern">
    <!-- Navigation -->
    <nav class="bg-white/90 backdrop-blur-md shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl p-2">
                    <i class="fas fa-graduation-cap text-white text-2xl"></i>
                </div>
                <span class="text-2xl font-bold gradient-text">EduConnect AI Sahel</span>
            </div>
            <div class="space-x-4">
                <a href="{{ route('login') }}" class="px-5 py-2 rounded-lg text-gray-700 hover:bg-gray-100 transition">Connexion</a>
                <a href="{{ route('register') }}" class="px-5 py-2 rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 text-white font-medium hover:shadow-lg transition">Inscription gratuite</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="container mx-auto px-6 py-20">
        <div class="text-center max-w-4xl mx-auto">
            <div class="inline-flex items-center px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-sm font-semibold mb-6">
                <i class="fas fa-robot mr-2"></i> Innovation IA pour l'éducation en Afrique
            </div>
            <h1 class="text-5xl md:text-6xl font-extrabold mb-6">
                L'IA au service de<br>
                <span class="gradient-text">l'apprentissage au Sahel</span>
            </h1>
            <p class="text-xl text-gray-600 mb-8">
                Une plateforme éducative intelligente qui personnalise l'enseignement, génère des exercices adaptés 
                et aide chaque élève à réussir, où qu'il soit.
            </p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('register') }}" class="px-8 py-3 rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold hover:shadow-xl transition transform hover:scale-105">
                    Commencer gratuitement <i class="fas fa-arrow-right ml-2"></i>
                </a>
                <a href="#features" class="px-8 py-3 rounded-lg border-2 border-gray-300 text-gray-700 font-semibold hover:border-blue-500 hover:text-blue-600 transition">
                Découvrir
            </a>
            </div>
            <div class="flex justify-center gap-6 mt-8 text-gray-500">
                <div><i class="fas fa-check-circle text-green-500 mr-2"></i> Gratuit pour les écoles pilotes</div>
                <div><i class="fas fa-check-circle text-green-500 mr-2"></i> Sans matériel requis</div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section id="features" class="bg-white py-20">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl md:text-4xl font-bold text-center mb-4">Une IA au cœur de l'apprentissage</h2>
            <p class="text-center text-gray-600 mb-12 max-w-2xl mx-auto">Des fonctionnalités intelligentes conçues pour les réalités des écoles africaines.</p>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center p-6 hover:shadow-lg rounded-xl transition">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-comment-dots text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Assistant IA pédagogique</h3>
                    <p class="text-gray-600">Les élèves posent des questions et l'IA répond avec des explications adaptées à leur niveau.</p>
                </div>
                <div class="text-center p-6 hover:shadow-lg rounded-xl transition">
                    <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Analyse des performances</h3>
                    <p class="text-gray-600">L'IA détecte les difficultés et propose des exercices ciblés.</p>
                </div>
                <div class="text-center p-6 hover:shadow-lg rounded-xl transition">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-alt text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Génération automatique</h3>
                    <p class="text-gray-600">Créez exercices et évaluations en un clic, adaptés au programme local.</p>
                </div>
                <div class="text-center p-6 hover:shadow-lg rounded-xl transition">
                    <div class="bg-orange-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-globe text-orange-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Contenu localisé</h3>
                    <p class="text-gray-600">Intégration des programmes scolaires africains et langues locales.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Finale -->
    <section class="py-16 bg-gradient-to-r from-blue-600 to-purple-600 text-white">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-4">Prêt à révolutionner l'éducation ?</h2>
            <p class="text-xl mb-8 opacity-90">Rejoignez les établissements qui utilisent déjà l'IA pour former les leaders de demain.</p>
            <a href="{{ route('register') }}" class="px-8 py-3 bg-white text-purple-600 rounded-lg font-semibold hover:shadow-xl transition inline-block">
                Créer un compte gratuitement <i class="fas fa-rocket ml-2"></i>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-8 text-center text-sm">
        © 2025 EduConnect AI Sahel - L'éducation intelligente pour l'Afrique
    </footer>
</body>
</html>