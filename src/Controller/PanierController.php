<?php

namespace App\Controller;

use App\Service\Catalogue;
use App\Service\Panier;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/panier')]
final class PanierController extends AbstractController
{
    public function __construct(private readonly Panier $panier)
    {
    }

    #[Route('', name: 'panier_index', methods: ['GET'])]
    public function index(): Response
    {
        $contenu = $this->panier->contenu();

        return $this->render('panier/index.html.twig', [
            'produitsPanier' => $contenu['produits'],
            'total' => $contenu['total'],
            'nombreArticles' => $contenu['nombreArticles'],
        ]);
    }

    #[Route('/contenu', name: 'panier_contenu', methods: ['GET'])]
    public function contenu(): Response
    {
        return $this->json($this->panier->contenu());
    }

    #[Route('/ajouter/{documentId}', name: 'panier_ajouter', methods: ['POST'])]
    public function ajouter(string $documentId, Request $request, Catalogue $catalogue): Response
    {
        if (!$catalogue->produit($documentId)) {
            return $this->repondre($request, false, 'Impossible d’ajouter ce produit.', 404);
        }

        $this->panier->ajouter($documentId);

        return $this->repondre($request, true, 'Produit ajouté au panier.');
    }

    #[Route('/diminuer/{documentId}', name: 'panier_diminuer', methods: ['POST'])]
    public function diminuer(string $documentId, Request $request): Response
    {
        $this->panier->diminuer($documentId);

        return $this->repondre($request, true);
    }

    #[Route('/supprimer/{documentId}', name: 'panier_supprimer', methods: ['POST'])]
    public function supprimer(string $documentId, Request $request): Response
    {
        $this->panier->supprimer($documentId);

        return $this->repondre($request, true, 'Produit retiré du panier.');
    }

    /**
     * Le popup (JavaScript) reçoit du JSON ; la page panier (formulaires) est redirigée.
     */
    private function repondre(Request $request, bool $succes, ?string $message = null, int $statut = 200): Response
    {
        if ($request->isXmlHttpRequest() || str_contains((string) $request->headers->get('Accept'), 'application/json')) {
            return $this->json([
                'success' => $succes,
                'message' => $message,
                'panier' => $this->panier->contenu(),
            ], $statut);
        }

        if ($message) {
            $this->addFlash($succes ? 'success' : 'error', $message);
        }

        return $this->redirectToRoute('panier_index');
    }
}
