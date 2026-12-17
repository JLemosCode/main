<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InteractionController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Site público
Route::get('/', HomeController::class)->name('home');

// Páginas institucionais (sobre, contato, termos, privacidade)
Route::controller(PageController::class)->group(function () {
    Route::get('/sobre', 'about')->name('pages.about');
    Route::get('/contato', 'contact')->name('pages.contact');
    Route::get('/termos', 'terms')->name('pages.terms');
    Route::get('/privacidade', 'privacy')->name('pages.privacy');
});

// Para agentes de IA: llms.txt, Markdown, MCP Server Card e servidor MCP
Route::controller(AgentController::class)->group(function () {
    Route::get('/robots.txt', 'robots')->name('agent.robots');
    Route::get('/sitemap.xml', 'sitemap')->name('agent.sitemap');
    Route::get('/llms.txt', 'llms')->name('agent.llms');
    Route::get('/index.md', 'markdown')->name('agent.markdown');
    Route::get('/.well-known/mcp/server-card.json', 'card')->name('agent.card');
    Route::post('/mcp', 'mcp')->middleware('throttle:60,1')->name('agent.mcp');
});

Route::controller(InteractionController::class)->middleware('throttle:30,1')->group(function () {
    Route::post('/follow', 'follow')->name('follow');
    Route::post('/posts/{post}/like', 'like')->name('posts.like');
    Route::get('/posts/{post}/comments', 'comments')->name('posts.comments');
    Route::post('/posts/{post}/comments', 'comment')->middleware('throttle:6,1')->name('posts.comment');
    Route::post('/leads', 'lead')->middleware('throttle:5,1')->name('leads.store');
    Route::get('/stats/views', 'views')->name('stats.views');
    Route::get('/ambiente', 'ambient')->name('ambient');
});

// Painel administrativo (Breeze)
Route::get('/dashboard', Admin\DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('posts', Admin\PostController::class)->except('show');
    Route::delete('comments/{comment}', [Admin\PostController::class, 'destroyComment'])->name('comments.destroy');
    Route::resource('projects', Admin\ProjectController::class)->except('show');
    Route::resource('services', Admin\ServiceController::class)->except('show');
    Route::resource('highlights', Admin\HighlightController::class)->except('show');
    Route::resource('leads', Admin\LeadController::class)->only(['index', 'show', 'destroy']);
    Route::get('perfil', [Admin\ProfileSettingsController::class, 'edit'])->name('profile-settings.edit');
    Route::put('perfil', [Admin\ProfileSettingsController::class, 'update'])->name('profile-settings.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
