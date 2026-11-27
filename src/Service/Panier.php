<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Panier gardé en session : [documentId Strapi => quantité].
 */
final class Panier
{
    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly Catalogue $catalogue,
    ) {
    }

    /** @return array<string, int> */
    public function brut(): array
    {
        return $this->requestStack->getSession()->get('panier', []);
    }

    public function ajouter(string $documentId): void
    {
        $panier = $this->brut();
        $panier[$documentId] = ($panier[$documentId] ?? 0) + 1;
        $this->enregistrer($panier);
    }

    public function diminuer(string $documentId): void
    {
        $panier = $this->brut();

        if (isset($panier[$documentId])) {
            $panier[$documentId]--;

            if ($panier[$documentId] <= 0) {
                unset($panier[$documentId]);
            }
        }

        $this->enregistrer($panier);
    }

    public function supprimer(string $documentId): void
    {
        $panier = $this->brut();
        unset($panier[$documentId]);
        $this->enregistrer($panier);
    }

    public function vider(): void
    {
        $this->enregistrer([]);
    }

    /**
     * Détail du panier avec les infos à jour de Strapi.
     *
     * @return array{produits: list<array{documentId: string, titre: string, image: ?string, prix: float, quantite: int, sousTotal: float}>, total: float, nombreArticles: int}
     */
    public function contenu(): array
    {
        $produits = [];
        $total = 0.0;
        $nombre = 0;

        foreach ($this->brut() as $documentId => $quantite) {
            $produit = $this->catalogue->produit((string) $documentId);

            if (!$produit) {
                continue;
            }

            $prix = (float) ($produit['prix'] ?? 0);
            $sousTotal = $prix * $quantite;

            $produits[] = [
                'documentId' => (string) $documentId,
                'titre' => $produit['titre'] ?? 'Produit beauté',
                'image' => $produit['images'][0]['url'] ?? null,
                'prix' => $prix,
                'quantite' => $quantite,
                'sousTotal' => $sousTotal,
            ];

            $total += $sousTotal;
            $nombre += $quantite;
        }

        return [
            'produits' => $produits,
            'total' => $total,
            'nombreArticles' => $nombre,
        ];
    }

    /** @param array<string, int> $panier */
    private function enregistrer(array $panier): void
    {
        $this->requestStack->getSession()->set('panier', $panier);
    }
}
