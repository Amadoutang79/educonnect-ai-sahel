<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduConnect Sahel - Créer un compte</title>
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
        .role-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .role-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .role-card.selected {
            border-color: #667eea;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            box-shadow: 0 0 0 2px #667eea;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden max-w-6xl w-full">
            <div class="grid md:grid-cols-2">
                <!-- Colonne gauche - Formulaire -->
                <div class="p-8 md:p-10">
                    <div class="mb-6">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="gradient-bg rounded-lg p-2">
                                <i class="fas fa-graduation-cap text-white text-xl"></i>
                            </div>
                            <span class="text-xl font-bold gradient-bg bg-clip-text text-transparent">EduConnect Sahel</span>
                        </div>
                        <h1 class="text-2xl font-bold text-gray-800 mb-2">Créer un compte</h1>
                        <p class="text-gray-500">Rejoignez EduConnect Sahel et accédez à un monde d'apprentissage intelligent.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" id="registerForm">
                        @csrf
                        
                        <!-- Type de compte -->
                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-semibold mb-3">Type de compte</label>
                            <div class="grid grid-cols-3 gap-3">
                                <div class="role-card border rounded-xl p-3 text-center cursor-pointer" data-role="admin" onclick="selectRole('admin')">
                                    <i class="fas fa-building text-2xl text-blue-500 mb-2"></i>
                                    <p class="text-sm font-semibold">École / Admin</p>
                                    <p class="text-xs text-gray-500 hidden md:block">Gérez votre établissement</p>
                                </div>
                                <div class="role-card border rounded-xl p-3 text-center cursor-pointer" data-role="enseignant" onclick="selectRole('enseignant')">
                                    <i class="fas fa-chalkboard-user text-2xl text-green-500 mb-2"></i>
                                    <p class="text-sm font-semibold">Enseignant</p>
                                    <p class="text-xs text-gray-500 hidden md:block">Créez des cours et suivez vos élèves</p>
                                </div>
                                <div class="role-card border rounded-xl p-3 text-center cursor-pointer" data-role="eleve" onclick="selectRole('eleve')">
                                    <i class="fas fa-user-graduate text-2xl text-purple-500 mb-2"></i>
                                    <p class="text-sm font-semibold">Élève</p>
                                    <p class="text-xs text-gray-500 hidden md:block">Apprenez avec l'assistant IA</p>
                                </div>
                            </div>
                            <!-- Champ caché CORRIGÉ avec valeur par défaut "eleve" -->
                            <input type="hidden" name="role" id="role_input" value="{{ old('role', 'eleve') }}">
                            @error('role')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            <div id="role_error" class="text-red-500 text-xs mt-1 hidden"></div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Nom complet</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl input-focus transition"
                                   placeholder="Votre nom complet">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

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

                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-semibold mb-2">Confirmer le mot de passe</label>
                            <input type="password" name="password_confirmation" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl input-focus transition"
                                   placeholder="••••••••">
                        </div>

                        <button type="submit" class="w-full gradient-bg text-white font-semibold py-3 rounded-xl hover:opacity-90 transition flex items-center justify-center gap-2">
                            <i class="fas fa-user-plus"></i>
                            S'inscrire
                        </button>
                    </form>

                    <p class="text-center text-gray-600 mt-6">
                        Déjà un compte ?
                        <a href="{{ route('login') }}" class="text-purple-600 font-semibold hover:underline">Se connecter</a>
                    </p>
                </div>

                <!-- Colonne droite - Image et fonctionnalités -->
                <div class="gradient-bg p-8 md:p-10 text-white hidden md:flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-8">
                            <div class="bg-white/20 rounded-lg p-2">
                                <i class="fas fa-graduation-cap text-white text-xl"></i>
                            </div>
                            <span class="text-xl font-bold">EduConnect Sahel</span>
                        </div>
                        
                        <div class="mt-8 space-y-4">
                            <div class="bg-white/10 rounded-xl p-4">
                                <div class="flex items-center gap-3 mb-2">
                                    <i class="fas fa-laptop text-xl"></i>
                                    <h3 class="font-semibold">Cours en ligne</h3>
                                </div>
                                <p class="text-sm opacity-90">Accédez à des ressources de qualité.</p>
                            </div>
                            <div class="bg-white/10 rounded-xl p-4">
                                <div class="flex items-center gap-3 mb-2">
                                    <i class="fas fa-robot text-xl"></i>
                                    <h3 class="font-semibold">Assistant IA</h3>
                                </div>
                                <p class="text-sm opacity-90">Apprenez avec l'intelligence artificielle.</p>
                            </div>
                            <div class="bg-white/10 rounded-xl p-4">
                                <div class="flex items-center gap-3 mb-2">
                                    <i class="fas fa-chart-line text-xl"></i>
                                    <h3 class="font-semibold">Suivi personnalisé</h3>
                                </div>
                                <p class="text-sm opacity-90">Suivez vos progrès en temps réel.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <div class="bg-white/10 rounded-2xl p-6 backdrop-blur-sm">
                            <i class="fas fa-quote-left text-2xl opacity-50 mb-3"></i>
                            <p class="text-sm leading-relaxed">
                                "Une plateforme révolutionnaire qui rend l'éducation accessible et intelligente pour tous les apprenants du Sahel."
                            </p>
                            <div class="mt-4 flex items-center gap-3">
                                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user-tie text-sm"></i>
                                </div>
                                <div>
                                    <p class="font-semibold text-sm">Amadou Diallo</p>
                                    <p class="text-xs opacity-75">Directeur d'école, Dakar</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function selectRole(role) {
            // Met à jour le champ caché
            document.getElementById('role_input').value = role;
            
            // Met à jour l'affichage des cartes
            document.querySelectorAll('.role-card').forEach(card => {
                card.classList.remove('selected');
            });
            const selectedCard = document.querySelector(`.role-card[data-role="${role}"]`);
            if (selectedCard) {
                selectedCard.classList.add('selected');
            }
            
            // Cache l'erreur si elle était affichée
            const errorDiv = document.getElementById('role_error');
            errorDiv.classList.add('hidden');
            errorDiv.innerText = '';
        }
        
        // Validation avant soumission
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const role = document.getElementById('role_input').value;
            if (!role || (role !== 'admin' && role !== 'enseignant' && role !== 'eleve')) {
                e.preventDefault();
                const errorDiv = document.getElementById('role_error');
                errorDiv.innerText = 'Veuillez sélectionner un type de compte (École, Enseignant ou Élève)';
                errorDiv.classList.remove('hidden');
            }
        });
        
        // Initialisation : sélectionner le rôle par défaut ou celui pré-rempli
        @if(old('role'))
            selectRole('{{ old('role') }}');
        @else
            selectRole('eleve');
        @endif
    </script>
</body>
</html>