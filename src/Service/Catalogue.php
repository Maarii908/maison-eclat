<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\String\Slugger\AsciiSlugger;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Lit les produits exposés par l'API Strapi.
 */
final class Catalogue
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        #[Autowire('%env(STRAPI_URL)%')]
        private readonly string $strapiUrl,
    ) {
    }

    /** @return list<array<string, mixed>> */
    public function tousLesProduits(): array
    {
        try {
            $data = $this->httpClient
                ->request('GET', $this->strapiUrl . '/api/produits', [
                    'query' => [
                        'populate' => '*',
                        'pagination' => ['pageSize' => 100],
                        'sort' => 'createdAt:asc',
                    ],
                ])
                ->toArray();

            return array_map($this->enrichir(...), $data['data'] ?? []);
        } catch (\Throwable) {
            // La page reste accessible si Strapi est indisponible.
            return [];
        }
    }

    /** @return array<string, mixed>|null */
    public function produit(string $documentId): ?array
    {
        try {
            $data = $this->httpClient
                ->request('GET', $this->strapiUrl . '/api/produits/' . rawurlencode($documentId) . '?populate=*')
                ->toArray();

            return isset($data['data']) ? $this->enrichir($data['data']) : null;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Catégories présentes dans les produits, dans l'ordre d'apparition.
     *
     * @param list<array<string, mixed>> $produits
     * @return array<string, array{nom: string, slug: string, nombre: int}>
     */
    public function categories(array $produits): array
    {
        $categories = [];

        foreach ($produits as $produit) {
            $slug = $produit['categorieSlug'];
            if (!$slug) {
                continue;
            }

            $categories[$slug] ??= ['nom' => $produit['categorieNom'], 'slug' => $slug, 'nombre' => 0];
            $categories[$slug]['nombre']++;
        }

        return $categories;
    }

    /** Ajoute le nom et le slug de la catégorie pour simplifier les templates. */
    private function enrichir(array $produit): array
    {
        $nom = $produit['category']['name'] ?? null;

        $produit['categorieNom'] = $nom ?? 'Soins de beauté';
        $produit['categorieSlug'] = $nom ? (new AsciiSlugger('fr'))->slug($nom)->lower()->toString() : null;

        return $produit;
    }
}
