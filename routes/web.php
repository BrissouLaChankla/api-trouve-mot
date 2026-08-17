<?php

use Illuminate\Support\Facades\Route;
use App\Models\Word;
use App\Models\Categorie;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {

    $wordsCount = Word::query()->count();
    $categories = Categorie::query()->select(['id', 'name'])->get();
    $categoriesCount = $categories->count();

    return view('welcome')->with([
        "categories" => $categories,
        "wordsCount" => $wordsCount,
        "categoriesCount" => $categoriesCount,
    ]);
});

Route::view('/outils-et-guides', 'pages.index')->name('content.index');
Route::view('/generateur-de-mots-aleatoires', 'pages.random-word')->name('content.random');
Route::view('/mots-commencant-par-une-lettre', 'pages.words-by-letter')->name('content.letter');
Route::view('/mots-par-longueur', 'pages.words-by-length')->name('content.length');
Route::view('/idees-jeux-de-mots', 'pages.word-games')->name('content.games');
Route::view('/guide-api-mots-aleatoires', 'pages.api-guide')->name('content.api-guide');
Route::view('/a-propos', 'pages.about')->name('content.about');
Route::view('/confidentialite', 'pages.privacy')->name('content.privacy');

Route::redirect('/confidentials', '/confidentialite', 301);

// Blog routes
Route::get('/blog', [App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');

// Sitemap
Route::get('/sitemap.xml', [App\Http\Controllers\BlogController::class, 'sitemap'])->name('sitemap');
