<?php

namespace App\Controller;

use App\Service\Catalogue;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/produits')]
final class ProduitController extends AbstractController
{
    public const TRIS = [
        'nouveautes' => 'Nouveautés',
        'prix-croissant' => 'Prix croissant',
        'prix-decroissant' => 'Prix décroissant',
        'nom' => 'Nom (A → Z)',
    ];

    #[Route('', name: 'produit_index', methods: ['GET'])]
    public function index(
        Catalogue $catalogue,
        #[MapQueryParameter] ?string $categorie = null,
        #[MapQueryParameter] string $tri = 'nouveautes',
    ): Response {
        $tous = $catalogue->tousLesProduits();
        $categories = $catalogue->categories($tous);

        if ($categorie !== null && !isset($categories[$categorie])) {
            $categorie = null;
        }

        $produits = $categorie
            ? array_values(array_filter($tous, static fn (array $p) => $p['categorieSlug'] === $categorie))
            : $tous;

        $tri = isset(self::TRIS[$tri]) ? $tri : 'nouveautes';
        $collator = new \Collator('fr_FR');
        usort($produits, match ($tri) {
            'prix-croissant' => static fn ($a, $b) => (float) $a['prix'] <=> (float) $b['prix'],
            'prix-decroissant' => static fn ($a, $b) => (float) $b['prix'] <=> (float) $a['prix'],
            'nom' => static fn ($a, $b) => $collator->compare($a['titre'] ?? '', $b['titre'] ?? ''),
            default => static fn ($a, $b) => strcmp($b['createdAt'] ?? '', $a['createdAt'] ?? ''),
        });

        return $this->render('produit/index.html.twig', [
            'produits' => $produits,
            'categories' => $categories,
            'categorieActive' => $categorie,
            'total' => \count($tous),
            'tri' => $tri,
            'tris' => self::TRIS,
        ]);
    }

    #[Route('/{documentId}', name: 'produit_show', methods: ['GET'], requirements: ['documentId' => '[a-z0-9]+'])]
    public function show(string $documentId, Catalogue $catalogue): Response
    {
        $produit = $catalogue->produit($documentId)
            ?? throw $this->createNotFoundException('Ce produit n’existe pas ou n’est plus disponible.');

        // « Vous aimerez aussi » : d'autres produits de la même catégorie, sinon du catalogue.
        $autres = array_values(array_filter(
            $catalogue->tousLesProduits(),
            static fn (array $p) => $p['documentId'] !== $documentId,
        ));
        usort($autres, static fn ($a, $b) => ($b['categorieSlug'] === $produit['categorieSlug']) <=> ($a['categorieSlug'] === $produit['categorieSlug']));

        return $this->render('produit/show.html.twig', [
            'produit' => $produit,
            'suggestions' => \array_slice($autres, 0, 3),
        ]);
    }
}
