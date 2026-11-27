<?php

namespace App\Controller;

use App\Entity\Client;
use App\Form\InformationsType;
use App\Form\MotDePasseType;
use App\Repository\CommandeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/compte')]
#[IsGranted('ROLE_USER')]
final class CompteController extends AbstractController
{
    #[Route('', name: 'compte_index', methods: ['GET'])]
    public function index(CommandeRepository $commandes, #[CurrentUser] Client $client): Response
    {
        $liste = $commandes->findPourClient($client);

        return $this->render('compte/index.html.twig', [
            'derniereCommande' => $liste[0] ?? null,
            'nombreCommandes' => \count($liste),
            'totalDepense' => array_sum(array_map(static fn ($c) => $c->getTotal(), $liste)),
        ]);
    }

    #[Route('/commandes', name: 'compte_commandes', methods: ['GET'])]
    public function commandes(CommandeRepository $commandes, #[CurrentUser] Client $client): Response
    {
        return $this->render('compte/commandes.html.twig', [
            'commandes' => $commandes->findPourClient($client),
        ]);
    }

    #[Route('/commandes/{reference}', name: 'compte_commande', methods: ['GET'])]
    public function commande(string $reference, CommandeRepository $commandes, #[CurrentUser] Client $client): Response
    {
        // Une cliente ne voit que ses propres commandes.
        $commande = $commandes->findUnePourClient($client, $reference)
            ?? throw $this->createNotFoundException('Commande introuvable.');

        return $this->render('compte/commande.html.twig', [
            'commande' => $commande,
        ]);
    }

    #[Route('/informations', name: 'compte_informations')]
    public function informations(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher,
        #[CurrentUser] Client $client,
    ): Response {
        $infos = $this->createForm(InformationsType::class, $client);
        $infos->handleRequest($request);

        if ($infos->isSubmitted() && $infos->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Vos informations ont été mises à jour.');

            return $this->redirectToRoute('compte_informations');
        }

        if ($infos->isSubmitted()) {
            // Ne pas garder en mémoire une saisie invalide (ex. e-mail déjà pris).
            $em->refresh($client);
        }

        $motDePasse = $this->createForm(MotDePasseType::class);
        $motDePasse->handleRequest($request);

        if ($motDePasse->isSubmitted() && $motDePasse->isValid()) {
            $client->setPassword($hasher->hashPassword($client, $motDePasse->get('nouveau')->getData()));
            $em->flush();
            $this->addFlash('success', 'Votre mot de passe a été modifié.');

            return $this->redirectToRoute('compte_informations');
        }

        $erreur = ($infos->isSubmitted() && !$infos->isValid()) || ($motDePasse->isSubmitted() && !$motDePasse->isValid());

        return $this->render('compte/informations.html.twig', [
            'infos' => $infos,
            'motDePasse' => $motDePasse,
        ], new Response(status: $erreur ? 422 : 200));
    }
}
