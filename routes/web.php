<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\RealisationController;
use App\Http\Controllers\OffreController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CandidatureController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\RealisationController as AdminRealisation;
use App\Http\Controllers\Admin\OffreController as AdminOffre;
use App\Http\Controllers\Admin\ServiceController as AdminService;
use App\Http\Controllers\Admin\ConsultantController as AdminConsultant;
use App\Http\Controllers\Admin\PartenaireController as AdminPartenaire;
use App\Http\Controllers\Admin\MessageController as AdminMessage;
use App\Http\Controllers\Admin\SettingController as AdminSetting;
use App\Http\Controllers\Admin\CandidatureController as AdminCandidature;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

// ─── Pages Publiques ──────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/qui-sommes-nous', [AboutController::class, 'index'])->name('about');
Route::get('/nos-services', [ServiceController::class, 'index'])->name('services');
Route::get('/nos-realisations', [RealisationController::class, 'indexComplet'])->name('projects.completed');
Route::get('/en-cours-de-realisation', [RealisationController::class, 'indexEnCours'])->name('projects.ongoing');
Route::get('/offres-d-emploi', [OffreController::class, 'indexPublic'])->name('careers');
Route::get('/offres-d-emploi/{id}', [OffreController::class, 'showPublic'])->name('careers.show');
Route::post('/offres-d-emploi/{id}/postuler', [CandidatureController::class, 'store'])->name('careers.postuler');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

// Public settings (email, phone, address, social links…)
Route::get('settings-public', [AdminSetting::class, 'publicSettings'])->name('settings.public');

// SEO
Route::get('/sitemap.xml', [SitemapController::class, 'index']);

// ─── Changement de langue ─────────────────────────────────────────────────────
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['fr', 'en'])) {
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

// ─── Profil Utilisateur (Breeze) ──────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ─── Panneau Admin (Protégé par Login) ───────────────────────
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::resource('realisations', AdminRealisation::class);
    Route::resource('services', AdminService::class);
    Route::resource('offres', AdminOffre::class);
    Route::resource('consultants', AdminConsultant::class);
    Route::resource('partenaires', AdminPartenaire::class);
    Route::resource('candidatures', AdminCandidature::class)->only(['index', 'show', 'destroy']);
    Route::resource('messages', AdminMessage::class)->only(['index', 'show', 'destroy']);
    
    // Paramètres
    Route::get('settings', [AdminSetting::class, 'index'])->name('settings.index');
    Route::put('settings', [AdminSetting::class, 'update'])->name('settings.update');
});

require __DIR__.'/auth.php';
