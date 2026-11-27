<?php

namespace App\Controller;

use App\Entity\Client;
use App\Entity\Commande;
use App\Entity\LigneCommande;
use App\Form\CommandeType;
use App\Repository\CommandeRepository;
use App\Service\Panier;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/commande')]
#[IsGranted('ROLE_USER')]
final class CommandeController extends AbstractController
{
    #[Route('', name: 'commande_index')]
    public function index(
        Request $request,
        Panier $panier,
        EntityManagerInterface $em,
        #[CurrentUser] Client $client,
    ): Response {
        $contenu = $panier->contenu();

        if (!$contenu['produits']) {
            $this->addFlash('error', 'Votre panier est vide : ajoutez un produit avant de commander.');

            return $this->redirectToRoute('panier_index');
        }

        // Le formulaire est pré-rempli avec les informations du compte.
        $commande = (new Commande())
            ->setClient($client)
            ->setNomLivraison($client->getNomComplet())
            ->setTelephone($client->getTelephone())
            ->setAdresseLivraison($client->getAdresse())
            ->setCodePostalLivraison($client->getCodePostal())
            ->setVilleLivraison($client->getVille());

        $form = $this->createForm(CommandeType::class, $commande);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Les prix viennent de Strapi au moment de la commande, jamais du navigateur.
            foreach ($contenu['produits'] as $produit) {
                $commande->ajouterLigne(new LigneCommande(
                    $produit['documentId'],
                    $produit['titre'],
                    $produit['prix'],
                    $produit['quantite'],
                    $produit['image'],
                ));
            }

            if ($commande->getModeLivraison() === 'retrait') {
                $commande
                    ->setAdresseLivraison(null)
                    ->setCodePostalLivraison(null)
                    ->setVilleLivraison(null);
            } elseif ($form->get('enregistrerAdresse')->getData()) {
                $client
                    ->setAdresse($commande->getAdresseLivraison())
                    ->setCodePostal($commande->getCodePostalLivraison())
                    ->setVille($commande->getVilleLivraison());

                if ($commande->getTelephone()) {
                    $client->setTelephone($commande->getTelephone());
                }
            }

            $commande->calculerTotaux();
            $em->persist($commande);
            $em->flush();

            $panier->vider();

            return $this->redirectToRoute('commande_confirmation', ['reference' => $commande->getReference()]);
        }

        $fraisParMode = [];
        foreach (array_keys(Commande::LIVRAISONS) as $mode) {
            $fraisParMode[$mode] = Commande::fraisPour($mode, $contenu['total']);
        }

        return $this->render('commande/index.html.twig', [
            'form' => $form,
            'produitsPanier' => $contenu['produits'],
            'sousTotal' => $contenu['total'],
            'fraisParMode' => $fraisParMode,
            'seuilLivraisonOfferte' => Commande::SEUIL_LIVRAISON_OFFERTE,
        ], new Response(status: $form->isSubmitted() ? 422 : 200));
    }

    #[Route('/confirmation/{reference}', name: 'commande_confirmation', methods: ['GET'])]
    public function confirmation(
        string $reference,
        CommandeRepository $commandes,
        #[CurrentUser] Client $client,
    ): Response {
        $commande = $commandes->findUnePourClient($client, $reference)
            ?? throw $this->createNotFoundException('Commande introuvable.');

        return $this->render('commande/confirmation.html.twig', [
            'commande' => $commande,
        ]);
    }
}
