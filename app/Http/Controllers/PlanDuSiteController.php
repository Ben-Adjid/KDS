<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Response;

// Plan du site (cahier §16) : pages publiques et fiches de service actives. Pas de page de confirmation ni d'administration.
class PlanDuSiteController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect([
            '/', '/services', '/tarifs', '/realisations', '/temoignages', '/faq', '/a-propos', '/contact', '/commander',
            '/mentions-legales', '/confidentialite', '/conditions',
        ])->map(fn (string $chemin) => ['loc' => url($chemin), 'lastmod' => null]);

        $fiches = Service::actif()->orderBy('ordre')->get()
            ->map(fn (Service $service) => [
                'loc' => url('/services/'.$service->slug),
                'lastmod' => $service->updated_at?->toDateString(),
            ]);

        return response()
            ->view('sitemap', ['urls' => $urls->concat($fiches)])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
