@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- En-tête avec bienvenue -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-6 text-white">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold mb-2">Bienvenue, Directeur ! 🎉</h1>
                <p class="text-blue-100">Voici un aperçu de votre établissement aujourd'hui.</p>
            </div>
            <div class="bg-white/20 rounded-lg px-4 py-2 text-sm">
                <i class="fas fa-calendar-alt mr-2"></i>
                {{ now()->format('d/m/Y') }}
            </div>
        </div>
    </div>

    <!-- Cartes statistiques principales -->
    <div class="grid md:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Élèves inscrits</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $stats['total_eleves'] ?? 842 }}</p>
                </div>
                <div class="bg-blue-100 rounded-lg p-3">
                    <i class="fas fa-users text-blue-600 text-2xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-sm">
                <span class="text-green-600"><i class="fas fa-arrow-up"></i> +45</span>
                <span class="text-gray-400 ml-2">par rapport au mois dernier</span>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Enseignants</p>
                    <p class="text-3xl font-bold text-green-600">{{ $stats['total_enseignants'] ?? 28 }}</p>
                </div>
                <div class="bg-green-100 rounded-lg p-3">
                    <i class="fas fa-chalkboard-user text-green-600 text-2xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-sm">
                <span class="text-green-600"><i class="fas fa-arrow-up"></i> +3</span>
                <span class="text-gray-400 ml-2">par rapport au mois dernier</span>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Cours</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $stats['total_cours'] ?? 128 }}</p>
                </div>
                <div class="bg-purple-100 rounded-lg p-3">
                    <i class="fas fa-book text-purple-600 text-2xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-sm">
                <span class="text-green-600"><i class="fas fa-arrow-up"></i> +12</span>
                <span class="text-gray-400 ml-2">ce trimestre</span>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Taux de réussite</p>
                    <p class="text-3xl font-bold text-orange-600">76.4%</p>
                </div>
                <div class="bg-orange-100 rounded-lg p-3">
                    <i class="fas fa-chart-line text-orange-600 text-2xl"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-sm">
                <span class="text-green-600"><i class="fas fa-arrow-up"></i> +5.2%</span>
                <span class="text-gray-400 ml-2">par rapport à l'an dernier</span>
            </div>
        </div>
    </div>

    <!-- Graphique et Analyse IA -->
    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Graphique évolution des notes -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold flex items-center">
                    <i class="fas fa-chart-line text-blue-600 mr-2"></i>
                    Évolution des notes moyennes
                </h2>
                <select class="border rounded-lg px-3 py-1 text-sm">
                    <option>2023-2024</option>
                    <option>2022-2023</option>
                </select>
            </div>
            <div class="h-64 relative">
                <canvas id="gradesChart"></canvas>
            </div>
            <div class="mt-4 grid grid-cols-6 gap-2 text-center text-sm">
                <div><span class="font-semibold">Sept.</span><br>12.4</div>
                <div><span class="font-semibold">Oct.</span><br>13.1</div>
                <div><span class="font-semibold">Nov.</span><br>13.8</div>
                <div><span class="font-semibold">Déc.</span><br>14.2</div>
                <div><span class="font-semibold">Jan.</span><br>14.5</div>
                <div><span class="font-semibold">Fév.</span><br>14.9</div>
                <div><span class="font-semibold">Mars</span><br>15.2</div>
                <div><span class="font-semibold">Avr.</span><br>15.6</div>
                <div><span class="font-semibold">Mai</span><br>15.8</div>
                <div><span class="font-semibold">Juin</span><br>16.0</div>
            </div>
        </div>

        <!-- Assistant IA rapide -->
        <div class="bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center gap-2 mb-4">
                <i class="fas fa-robot text-2xl"></i>
                <h2 class="text-xl font-bold">Assistant IA</h2>
            </div>
            <p class="text-purple-100 text-sm mb-4">Demandez, je vous aide ! L'IA peut vous aider à analyser les performances, générer des rapports ou créer des contenus pédagogiques.</p>
            <div class="bg-white/20 rounded-lg p-3 mb-4">
                <i class="fas fa-microphone mr-2"></i>
                <span class="text-sm">Que voulez-vous analyser aujourd'hui ?</span>
            </div>
            <div class="flex gap-2">
                <input type="text" placeholder="Posez votre question..." class="flex-1 bg-white/10 rounded-lg px-3 py-2 text-sm placeholder-white/50 focus:outline-none">
                <button class="bg-white text-purple-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-opacity-90">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Analyse intelligente des performances IA -->
    <div class="grid lg:grid-cols-2 gap-6">
        <!-- Élèves en difficulté -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold flex items-center">
                    <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                    Élèves en difficulté
                    <span class="bg-red-100 text-red-600 text-xs px-2 py-1 rounded ml-2">IA</span>
                </h2>
                <span class="text-2xl font-bold text-red-600">23</span>
            </div>
            <p class="text-gray-500 text-sm mb-3">Nécessitant une attention particulière</p>
            <div class="space-y-3">
                <div class="flex justify-between items-center p-2 bg-red-50 rounded">
                    <div>
                        <p class="font-semibold">Aminata Sow</p>
                        <p class="text-xs text-gray-500">Mathématiques - Note: 8/20</p>
                    </div>
                    <button class="text-sm text-blue-600">Voir</button>
                </div>
                <div class="flex justify-between items-center p-2 bg-red-50 rounded">
                    <div>
                        <p class="font-semibold">Moussa Diallo</p>
                        <p class="text-xs text-gray-500">Physique - Note: 7/20</p>
                    </div>
                    <button class="text-sm text-blue-600">Voir</button>
                </div>
                <div class="flex justify-between items-center p-2 bg-red-50 rounded">
                    <div>
                        <p class="font-semibold">Fatou Ndiaye</p>
                        <p class="text-xs text-gray-500">Anglais - Note: 9/20</p>
                    </div>
                    <button class="text-sm text-blue-600">Voir</button>
                </div>
            </div>
            <a href="#" class="text-blue-600 text-sm mt-3 inline-block">Voir la liste complète →</a>
        </div>

        <!-- Matières faibles -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold flex items-center">
                    <i class="fas fa-chart-simple text-orange-500 mr-2"></i>
                    Matières faibles
                    <span class="bg-red-100 text-red-600 text-xs px-2 py-1 rounded ml-2">IA</span>
                </h2>
            </div>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="font-semibold">Mathématiques</span>
                        <span class="text-red-600">62%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-red-500 h-2 rounded-full" style="width: 62%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="font-semibold">Physique-Chimie</span>
                        <span class="text-orange-600">68%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-orange-500 h-2 rounded-full" style="width: 68%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="font-semibold">Anglais</span>
                        <span class="text-yellow-600">71%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-yellow-500 h-2 rounded-full" style="width: 71%"></div>
                    </div>
                </div>
            </div>
            
            <!-- Recommandation IA -->
            <div class="mt-6 bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <i class="fas fa-lightbulb text-yellow-500 text-xl"></i>
                    <div>
                        <p class="font-semibold text-sm">Recommandation IA</p>
                        <p class="text-sm text-gray-600">Augmenter les exercices pratiques en Mathématiques pour améliorer les résultats de 18%.</p>
                        <a href="#" class="text-blue-600 text-xs mt-2 inline-block">Voir les suggestions →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Classes performantes et activités récentes -->
    <div class="grid lg:grid-cols-2 gap-6">
        <!-- Classes les plus performantes -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold flex items-center">
                    <i class="fas fa-trophy text-yellow-500 mr-2"></i>
                    Classes les plus performantes
                    <span class="bg-green-100 text-green-600 text-xs px-2 py-1 rounded ml-2">IA</span>
                </h2>
            </div>
            <div class="space-y-4">
                <div class="flex justify-between items-center p-3 bg-green-50 rounded-xl">
                    <div>
                        <p class="font-bold text-lg">6ème A</p>
                        <p class="text-sm text-gray-500">Moyenne générale</p>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-bold text-green-600">15.8</span>
                        <span class="text-gray-500">/20</span>
                    </div>
                </div>
                <div class="flex justify-between items-center p-3 bg-blue-50 rounded-xl">
                    <div>
                        <p class="font-bold text-lg">5ème B</p>
                        <p class="text-sm text-gray-500">Moyenne générale</p>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-bold text-blue-600">14.3</span>
                        <span class="text-gray-500">/20</span>
                    </div>
                </div>
                <div class="flex justify-between items-center p-3 bg-purple-50 rounded-xl">
                    <div>
                        <p class="font-bold text-lg">4ème A</p>
                        <p class="text-sm text-gray-500">Moyenne générale</p>
                    </div>
                    <div class="text-right">
                        <span class="text-2xl font-bold text-purple-600">13.9</span>
                        <span class="text-gray-500">/20</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activités récentes -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold flex items-center">
                    <i class="fas fa-clock text-gray-500 mr-2"></i>
                    Activités récentes
                </h2>
                <button class="text-sm text-blue-600">Voir tout</button>
            </div>
            <div class="space-y-4">
                <div class="flex items-start gap-3 p-3 hover:bg-gray-50 rounded-lg transition">
                    <div class="bg-blue-100 rounded-lg p-2">
                        <i class="fas fa-book text-blue-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold">Nouveau cours publié</p>
                        <p class="text-sm text-gray-500">Mathématiques - 6ème</p>
                    </div>
                    <span class="text-xs text-gray-400">Il y a 2h</span>
                </div>
                <div class="flex items-start gap-3 p-3 hover:bg-gray-50 rounded-lg transition">
                    <div class="bg-green-100 rounded-lg p-2">
                        <i class="fas fa-chart-line text-green-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold">15 nouvelles notes ajoutées</p>
                        <p class="text-sm text-gray-500">Classe de 3ème A</p>
                    </div>
                    <span class="text-xs text-gray-400">Il y a 4h</span>
                </div>
                <div class="flex items-start gap-3 p-3 hover:bg-gray-50 rounded-lg transition">
                    <div class="bg-purple-100 rounded-lg p-2">
                        <i class="fas fa-robot text-purple-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold">Exercice généré par IA</p>
                        <p class="text-sm text-gray-500">Physique - Série d'exercices</p>
                    </div>
                    <span class="text-xs text-gray-400">Il y a 6h</span>
                </div>
                <div class="flex items-start gap-3 p-3 hover:bg-gray-50 rounded-lg transition">
                    <div class="bg-yellow-100 rounded-lg p-2">
                        <i class="fas fa-user-plus text-yellow-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold">Nouvel élève inscrit</p>
                        <p class="text-sm text-gray-500">Amadou Traoré</p>
                    </div>
                    <span class="text-xs text-gray-400">Il y a 8h</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Utilisation IA et Mobile App -->
    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold flex items-center">
                        <i class="fas fa-chart-bar text-purple-600 mr-2"></i>
                        Utilisation de l'IA
                    </h2>
                    <p class="text-gray-500 text-sm">Cette semaine</p>
                </div>
                <div class="text-right">
                    <p class="text-3xl font-bold text-purple-600">2,450</p>
                    <p class="text-sm text-green-600"><i class="fas fa-arrow-up"></i> questions posées</p>
                    <p class="text-xs text-gray-500">↑ 32% par rapport à la semaine dernière</p>
                </div>
            </div>
            <div class="mt-4 h-20 flex items-end gap-2">
                <div class="bg-purple-200 rounded w-full h-8" style="height: 40px"></div>
                <div class="bg-purple-300 rounded w-full h-12" style="height: 55px"></div>
                <div class="bg-purple-400 rounded w-full h-16" style="height: 70px"></div>
                <div class="bg-purple-500 rounded w-full h-20" style="height: 85px"></div>
                <div class="bg-purple-600 rounded w-full h-14" style="height: 60px"></div>
                <div class="bg-purple-400 rounded w-full h-18" style="height: 75px"></div>
                <div class="bg-purple-300 rounded w-full h-10" style="height: 45px"></div>
            </div>
            <div class="flex justify-between text-xs text-gray-400 mt-2">
                <span>Lun</span><span>Mar</span><span>Mer</span><span>Jeu</span><span>Ven</span><span>Sam</span><span>Dim</span>
            </div>
        </div>

        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-sm p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fas fa-mobile-alt text-2xl"></i>
                        <h2 class="text-xl font-bold">Découvrez EduConnect Mobile</h2>
                    </div>
                    <p class="text-blue-100 text-sm mb-4">Accédez à la plateforme partout, tout le temps.</p>
                    <div class="flex gap-3">
                        <button class="bg-white text-purple-600 px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-2">
                            <i class="fab fa-apple"></i> App Store
                        </button>
                        <button class="bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-2">
                            <i class="fab fa-google-play"></i> Google Play
                        </button>
                    </div>
                </div>
                <i class="fas fa-qrcode text-5xl opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js pour le graphique -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('gradesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Sept', 'Oct', 'Nov', 'Déc', 'Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
            datasets: [
                {
                    label: '2023-2024',
                    data: [12.4, 13.1, 13.8, 14.2, 14.5, 14.9, 15.2, 15.6, 15.8, 16.0],
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                },
                {
                    label: '2022-2023',
                    data: [11.2, 11.8, 12.1, 12.5, 12.8, 13.0, 13.2, 13.5, 13.7, 14.0],
                    borderColor: '#a855f7',
                    backgroundColor: 'rgba(168, 85, 247, 0.1)',
                    tension: 0.4,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            }
        }
    });
</script>
@endsection