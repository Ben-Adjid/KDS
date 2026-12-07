<?php

namespace App\Http\Controllers;

use App\Models\Contenu;
use App\Models\Realisation;
use App\Models\Service;
use App\Models\Temoignage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

// Pages publiques de la version 1 (cahier §5). Les prix et les services viennent de la base (V1-01).
class PagesPubliquesController extends Controller
{
    public function accueil(): View
    {
        // Trois services phares, dans l'ordre du cahier (§5.1) ; prix lus dans la base.
        $phares = Service::actif()
            ->whereIn('slug', ['cv-professionnel', 'pack-cv-lettre', 'lettre-motivation'])
            ->orderBy('ordre')
            ->get();

        return view('pages.accueil', [
            'phares' => $phares,
            'realisations' => Realisation::publique()->orderBy('ordre')->limit(4)->get(),
            'temoignage' => Temoignage::public()->latest('accord_at')->first(),
        ]);
    }

    public function services(): View
    {
        return view('pages.services', [
            'services' => $this->catalogue(),
        ]);
    }

    public function service(string $slug): View
    {
        $service = Service::actif()->where('slug', $slug)->firstOrFail();

        return view('pages.service', [
            'service' => $service->load('composants'),
        ]);
    }

    public function tarifs(): View
    {
        return view('pages.tarifs', [
            'services' => $this->catalogue(),
        ]);
    }

    public function realisations(Request $requete): View
    {
        $types = ['cv', 'lettre', 'stage_emploi', 'administrative', 'amelioration'];
        $type = in_array($requete->query('type'), $types, true) ? $requete->query('type') : null;

        return view('pages.realisations', [
            'realisations' => Realisation::publique()
                ->with('service')
                ->when($type, fn ($requete) => $requete->where('type', $type))
                ->orderBy('ordre')
                ->simplePaginate(12)
                ->withQueryString(),
            'typeChoisi' => $type,
        ]);
    }

    public function temoignages(): View
    {
        return view('pages.temoignages', [
            'temoignages' => Temoignage::public()->latest('accord_at')->simplePaginate(6),
            'noteMoyenne' => Temoignage::public()->whereNotNull('note')->avg('note'),
            'nombreNotes' => Temoignage::public()->whereNotNull('note')->count(),
        ]);
    }

    public function faq(): View
    {
        return view('pages.faq', [
            'questions' => $this->questionsFaq(),
        ]);
    }

    public function aPropos(): View
    {
        return view('pages.a-propos');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    private function catalogue(): Collection
    {
        return Service::actif()->with('composants')->orderBy('ordre')->get();
    }

    // Questions et réponses de la FAQ, lues dans les contenus (clés faq.N.question / faq.N.reponse).
    private function questionsFaq(): Collection
    {
        $questions = collect();

        for ($numero = 1; $numero <= 30; $numero++) {
            $question = Contenu::valeur("faq.{$numero}.question");

            if ($question === null) {
                continue;
            }

            $questions->push([
                'question' => $question,
                'reponse' => Contenu::valeur("faq.{$numero}.reponse"),
            ]);
        }

        return $questions;
    }
}
