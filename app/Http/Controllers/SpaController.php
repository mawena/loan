<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

/**
 * Sert l'application Vue (SPA). Seules les adresses connues répondent 200 ;
 * les autres reçoivent une vraie 404 (page soignée : resources/views/errors/404.blade.php).
 * Les pages publiques ont leur propre titre et description (référencement, aperçus).
 */
class SpaController extends Controller
{
    /** Pages publiques, indexables : chemin => [titre, description]. */
    private const PUBLIC_PAGES = [
        '' => [
            'Loan : simulateur de crédit en FCFA',
            "Simulez votre crédit en FCFA : tableau d'amortissement, comparateur de prêts, remboursement anticipé et capacité d'emprunt. Gratuit, sans carte bancaire.",
        ],
        'simulateur' => [
            "Tableau d'amortissement en FCFA | Loan",
            "Calculez la mensualité, le coût total et le tableau d'amortissement de votre crédit en FCFA, puis exportez-le en PDF, Word ou Excel.",
        ],
        'comparateur' => [
            'Comparateur de prêts | Loan',
            'Comparez plusieurs offres de crédit côte à côte : mensualité, intérêts et coût total en FCFA.',
        ],
        'remboursement-anticipe' => [
            'Remboursement anticipé de crédit | Loan',
            "Mesurez ce que vous économisez en remboursant votre crédit plus tôt : intérêts évités et nouvelle durée.",
        ],
        'capacite-emprunt' => [
            "Capacité d'emprunt | Loan",
            "Estimez le montant que vous pouvez emprunter selon vos revenus, vos charges et la durée du prêt.",
        ],
    ];

    /** Adresses gérées par vue-router (voir resources/js/pages). */
    private const ROUTES = '#^(|login|register|not-authorized|simulateur|comparateur|remboursement-anticipe|capacite-emprunt'
        .'|mes-simulations(/[^/]+)?|s/[^/]+|account/security|admin/(roles|users|permissions)|pages/.+)$#';

    public function __invoke(Request $request, string $any = '')
    {
        $path = trim($any, '/');
        abort_unless(preg_match(self::ROUTES, $path) === 1, 404);

        $page = self::PUBLIC_PAGES[$path] ?? null;

        return view('application', [
            'indexable' => $page !== null,
            'titre' => $page[0] ?? 'Loan',
            'description' => $page[1] ?? self::PUBLIC_PAGES[''][1],
        ]);
    }
}
