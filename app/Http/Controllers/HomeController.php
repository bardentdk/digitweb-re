<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil (Landing Page).
     */
    public function index(): Response
    {
        // Si plus tard tu veux passer des données dynamiques (ex: derniers articles de blog)
        // tu pourras les ajouter dans le tableau, comme ceci :
        // 'latestPosts' => Post::where('is_published', true)->latest()->take(3)->get()
        
        return Inertia::render('Home');
    }
}