<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduConnect AI Sahel - Plateforme éducative intelligente</title>
    <meta name="description" content="Plateforme éducative basée sur l'IA pour l'Afrique">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar-active {
            background: linear-gradient(135deg, #1e40af 0%, #7e22ce 100%);
        }
        .hover-scale:hover {
            transform: scale(1.02);
            transition: transform 0.2s;
        }
        .sidebar-scroll::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Navigation principale (identique pour tous les rôles) -->
    <nav class="bg-gradient-to-r from-blue-800 to-purple-800 text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-white/20 rounded-lg p-2">
                        <i class="fas fa-graduation-cap text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">EduConnect AI Sahel</h1>
                        <p class="text-xs text-blue-200">L'éducation intelligente</p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <!-- Liens rapides selon le rôle (desktop) -->
                    <div class="hidden md:flex items-center space-x-4">
                        @if(Auth::user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-blue-200 transition">Dashboard</a>
                            <a href="{{ route('admin.enseignants.index') }}" class="hover:text-blue-200 transition">Enseignants</a>
                            <a href="{{ route('admin.eleves.index') }}" class="hover:text-blue-200 transition">Élèves</a>
                            <a href="{{ route('admin.statistiques') }}" class="hover:text-blue-200 transition">Statistiques</a>
                        @elseif(Auth::user()->role == 'enseignant')
                            <a href="{{ route('enseignant.dashboard') }}" class="hover:text-blue-200 transition">Dashboard</a>
                            <a href="{{ route('cours.index') }}" class="hover:text-blue-200 transition">Mes cours</a>
                            <a href="{{ route('generateur.index') }}" class="hover:text-blue-200 transition">Générateur IA</a>
                            <a href="{{ route('notes.index') }}" class="hover:text-blue-200 transition">Notes</a>
                        @else
                            <a href="{{ route('eleve.dashboard') }}" class="hover:text-blue-200 transition">Dashboard</a>
                            <a href="{{ route('cours.index') }}" class="hover:text-blue-200 transition">Mes cours</a>
                            <a href="{{ route('assistant.index') }}" class="hover:text-blue-200 transition">Assistant IA</a>
                            <a href="{{ route('notes.eleve') }}" class="hover:text-blue-200 transition">Mes notes</a>
                        @endif
                    </div>

                    <span class="text-sm hidden md:inline">
                        <i class="fas fa-user-circle mr-1"></i>
                        {{ Auth::user()->name }} 
                        <span class="text-xs bg-white/20 px-2 py-1 rounded ml-1">
                            {{ ucfirst(Auth::user()->role) }}
                        </span>
                    </span>
                    
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg transition flex items-center gap-2">
                            <i class="fas fa-sign-out-alt"></i>
                            <span class="hidden md:inline">Déconnexion</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Conteneur principal avec sidebar selon le rôle -->
    <div class="flex min-h-screen">
        <!-- SIDEBAR ADMIN (complète avec tous les liens) -->
        @if(Auth::user()->role == 'admin')
        <aside class="w-64 bg-white shadow-lg hidden md:block overflow-y-auto sidebar-scroll">
            <nav class="mt-6 pb-6">
                <div class="px-4 mb-4">
                    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl p-4 text-white">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-school"></i>
                            <span class="font-semibold">Lycée Moderne</span>
                        </div>
                        <p class="text-xs opacity-80">Administrateur</p>
                    </div>
                </div>
                
                <!-- GESTION -->
                <div class="px-4 mb-4">
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">GESTION</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.eleves.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition">
                            <i class="fas fa-users w-5 mr-3"></i> Élèves
                        </a>
                        <a href="{{ route('admin.enseignants.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition">
                            <i class="fas fa-chalkboard-user w-5 mr-3"></i> Enseignants
                        </a>
                        <a href="{{ route('admin.cours.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition">
                            <i class="fas fa-book w-5 mr-3"></i> Cours
                        </a>
                        <a href="{{ route('admin.notes') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition">
                            <i class="fas fa-chart-line w-5 mr-3"></i> Notes & Évaluations
                        </a>
                        <a href="{{ route('admin.classes.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition">
                            <i class="fas fa-layer-group w-5 mr-3"></i> Classes
                        </a>
                        <a href="{{ route('admin.emploi') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition">
                            <i class="fas fa-calendar w-5 mr-3"></i> Emploi du temps
                        </a>
                    </div>
                </div>
                
                <!-- INTELLIGENCE ARTIFICIELLE (CORRIGÉ) -->
                <div class="px-4 mb-4">
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">INTELLIGENCE ARTIFICIELLE</p>
                    <div class="space-y-1">
                        <a href="{{ route('assistant.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition">
                            <i class="fas fa-robot w-5 mr-3"></i> Assistant IA
                        </a>
                        <a href="{{ route('generateur.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition">
                            <i class="fas fa-magic w-5 mr-3"></i> Générateur d'exercices
                        </a>
                        <a href="{{ route('admin.analyse') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition">
                            <i class="fas fa-chart-pie w-5 mr-3"></i> Analyse & Recommandations
                            <span class="ml-auto text-xs bg-purple-100 text-purple-600 px-1 rounded">IA</span>
                        </a>
                    </div>
                </div>
                
                <!-- COMMUNICATION -->
                <div class="px-4 mb-4">
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">COMMUNICATION</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.messages') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition">
                            <i class="fas fa-envelope w-5 mr-3"></i> Messages
                            <span class="ml-auto bg-red-500 text-white text-xs px-1 rounded">{{ $unreadMessagesCount ?? 0 }}</span>
                        </a>
                        <a href="{{ route('admin.notifications') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition">
                            <i class="fas fa-bell w-5 mr-3"></i> Notifications
                        </a>
                    </div>
                </div>
                
                <!-- PARAMÈTRES -->
                <div class="px-4">
                    <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">PARAMÈTRES</p>
                    <div class="space-y-1">
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition">
                            <i class="fas fa-sliders-h w-5 mr-3"></i> Paramètres
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition">
                            <i class="fas fa-user-circle w-5 mr-3"></i> Mon profil
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline w-full">
                            @csrf
                            <button type="submit" class="flex items-center w-full px-4 py-2 text-gray-700 hover:bg-red-50 hover:text-red-600 rounded-lg transition">
                                <i class="fas fa-sign-out-alt w-5 mr-3"></i> Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
        </aside>
        @endif

        <!-- SIDEBAR ENSEIGNANT (simplifiée) -->
        @if(Auth::user()->role == 'enseignant')
        <aside class="w-64 bg-white shadow-lg hidden md:block sidebar-scroll">
            <nav class="mt-6 pb-6">
                <div class="px-4 mb-4">
                    <div class="bg-gradient-to-r from-green-600 to-teal-600 rounded-xl p-4 text-white">
                        <div class="flex items-center gap-2 mb-2">
                            <i class="fas fa-chalkboard-user"></i>
                            <span class="font-semibold">Espace Enseignant</span>
                        </div>
                        <p class="text-xs opacity-80">{{ Auth::user()->name }}</p>
                    </div>
                </div>
                <div class="space-y-1">
                    <a href="{{ route('enseignant.dashboard') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition">
                        <i class="fas fa-tachometer-alt w-5 mr-3"></i> Dashboard
                    </a>
                    <a href="{{ route('cours.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition">
                        <i class="fas fa-book w-5 mr-3"></i> Mes cours
                    </a>
                    <a href="{{ route('generateur.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition">
                        <i class="fas fa-robot w-5 mr-3"></i> Générateur IA
                    </a>
                    <a href="{{ route('notes.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-50 hover:text-blue-600 rounded-lg transition">
                        <i class="fas fa-chart-line w-5 mr-3"></i> Gestion des notes
                    </a>
                    <a href="{{ route('assistant.index') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-purple-50 hover:text-purple-600 rounded-lg transition">
                        <i class="fas fa-comments w-5 mr-3"></i> Assistant IA
                    </a>
                </div>
                <div class="mt-6 pt-4 border-t border-gray-200">
                    <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-50 rounded-lg transition">
                        <i class="fas fa-user-circle w-5 mr-3"></i> Mon profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline w-full">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-4 py-2 text-gray-700 hover:bg-red-50 hover:text-red-600 rounded-lg transition">
                            <i class="fas fa-sign-out-alt w-5 mr-3"></i> Déconnexion
                        </button>
                    </form>
                </div>
            </nav>
        </aside>
        @endif

        <!-- CONTENU PRINCIPAL -->
        <main class="flex-1 p-6">
            <div class="container mx-auto">
                @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>