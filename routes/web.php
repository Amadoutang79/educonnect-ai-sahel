<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CoursController; // Pour les enseignants/élèves
use App\Http\Controllers\NoteController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\GenerateurExerciceController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\EnseignantController;
// Alias pour éviter le conflit avec CoursController existant
use App\Http\Controllers\Admin\CoursController as AdminCoursController;

// Contrôleurs d’authentification personnalisés
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;

// Contrôleurs d’administration (nouvelles ressources)
use App\Http\Controllers\Admin\GestionElevesController;
use App\Http\Controllers\Admin\GestionEnseignantsController;
use App\Http\Controllers\Admin\GestionCoursController;
use App\Http\Controllers\Admin\GestionNotesController;
use App\Http\Controllers\Admin\GestionClassesController;
use App\Http\Controllers\Admin\EmploiDuTempsController;
use App\Http\Controllers\Admin\AnalyseIAController;
use App\Http\Controllers\Admin\MessagesController;
use App\Http\Controllers\Admin\NotificationsController;

// Routes d’authentification (publiques)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

// Page d’accueil publique
Route::get('/', function () {
    return view('welcome');
});

// Routes protégées par authentification
Route::middleware('auth')->group(function () {

    // ========== ADMIN ÉCOLE ==========
    // Regroupement sous /admin avec préfixe de nom 'admin.'
    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        // Dashboard et statistiques
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/statistiques', [AdminController::class, 'statistiques'])->name('statistiques');

        // Gestion des élèves (CRUD standard)
        Route::resource('eleves', GestionElevesController::class);
        // Gestion des enseignants (CRUD standard)
        Route::resource('enseignants', GestionEnseignantsController::class);
        // Gestion des cours (CRUD standard)
        Route::resource('cours', GestionCoursController::class);
        // Gestion des classes (CRUD standard)
        Route::resource('classes', GestionClassesController::class);

        // Route supplémentaire pour affecter des élèves à une classe
        Route::get('/classes/{id}/affecter', [GestionClassesController::class, 'affecter'])->name('classes.affecter');
        Route::post('/classes/{id}/affecter', [GestionClassesController::class, 'affecterStore'])->name('classes.affecter.store');

        // Gestion des notes
        Route::get('/notes', [GestionNotesController::class, 'index'])->name('notes');
        Route::post('/notes', [GestionNotesController::class, 'store'])->name('notes.store');
        Route::delete('/notes/{id}', [GestionNotesController::class, 'destroy'])->name('notes.destroy');

        // Emploi du temps
        Route::get('/emploi', [EmploiDuTempsController::class, 'index'])->name('emploi');
        Route::post('/emploi', [EmploiDuTempsController::class, 'store'])->name('emploi.store');
        Route::delete('/emploi/{id}', [EmploiDuTempsController::class, 'destroy'])->name('emploi.destroy');

        // IA Analyse
        Route::get('/analyse', [AnalyseIAController::class, 'index'])->name('analyse');

        // Messages
        Route::get('/messages', [MessagesController::class, 'index'])->name('messages');
        Route::post('/messages', [MessagesController::class, 'send'])->name('messages.send');
        Route::patch('/messages/{id}/read', [MessagesController::class, 'markAsRead'])->name('messages.read');

        // Notifications
        Route::get('/notifications', [NotificationsController::class, 'index'])->name('notifications');
        Route::get('/notifications/create', [NotificationsController::class, 'create'])->name('notifications.create');
        Route::post('/notifications', [NotificationsController::class, 'store'])->name('notifications.store');
        Route::delete('/notifications/{id}', [NotificationsController::class, 'destroy'])->name('notifications.destroy');
    });

    // ========== ENSEIGNANT ==========
    Route::middleware('role:enseignant')->group(function () {
        Route::get('/enseignant', function () {
            return view('dashboard.enseignant');
        })->name('enseignant.dashboard');

        Route::resource('cours', CoursController::class);
        Route::get('/notes', [NoteController::class, 'index'])->name('notes.index');
        Route::get('/notes/create', [NoteController::class, 'create'])->name('notes.create');
        Route::post('/notes', [NoteController::class, 'store'])->name('notes.store');

        Route::get('/generateur', [GenerateurExerciceController::class, 'index'])->name('generateur.index');
        Route::get('/exercices/create', [GenerateurExerciceController::class, 'index'])->name('exercices.create');
        Route::post('/generateur/generate', [GenerateurExerciceController::class, 'generate'])->name('generateur.generate');
        Route::post('/generateur/save', [GenerateurExerciceController::class, 'save'])->name('generateur.save');
    });

    // ========== ÉLÈVE ==========
    Route::middleware('role:eleve')->group(function () {
        Route::get('/eleve', function () {
            return view('dashboard.eleve');
        })->name('eleve.dashboard');

        Route::get('/cours', [CoursController::class, 'index'])->name('cours.index');
        Route::get('/cours/{cours}', [CoursController::class, 'show'])->name('cours.show');
        Route::get('/notes', [NoteController::class, 'indexEleve'])->name('notes.eleve');
        Route::get('/assistant', [AssistantController::class, 'index'])->name('assistant.index');
        Route::post('/assistant/ask', [AssistantController::class, 'ask'])->name('assistant.ask');
    });

    // ========== ROUTES COMMUNES ==========
    Route::get('/dashboard', function () {
        $user = Auth::user();
        if ($user->role === 'admin') return redirect('/admin');
        if ($user->role === 'enseignant') return redirect('/enseignant');
        return redirect('/eleve');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
    // ... vos autres routes
    Route::resource('notes', GestionNotesController::class);
    // ou si vous voulez garder vos routes existantes :
    // Route::get('/notes', [GestionNotesController::class, 'index'])->name('notes');
    // Route::get('/notes/create', [GestionNotesController::class, 'create'])->name('notes.create');
    // Route::post('/notes', [GestionNotesController::class, 'store'])->name('notes.store');
    // Route::get('/notes/{id}/edit', [GestionNotesController::class, 'edit'])->name('notes.edit');
    // Route::put('/notes/{id}', [GestionNotesController::class, 'update'])->name('notes.update');
    // Route::delete('/notes/{id}', [GestionNotesController::class, 'destroy'])->name('notes.destroy');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // Gestion des notes
    Route::get('/notes', [GestionNotesController::class, 'index'])->name('notes');
    Route::post('/notes', [GestionNotesController::class, 'store'])->name('notes.store');
    Route::delete('/notes/{id}', [GestionNotesController::class, 'destroy'])->name('notes.destroy');
});

