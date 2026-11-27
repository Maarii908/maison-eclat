<?php

namespace App\Controller;

use App\Entity\Client;
use App\Form\InscriptionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

final class SecuriteController extends AbstractController
{
    #[Route('/connexion', name: 'app_connexion')]
    public function connexion(AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('compte_index');
        }

        return $this->render('securite/connexion.html.twig', [
            'onglet' => 'connexion',
            'dernierEmail' => $authenticationUtils->getLastUsername(),
            'erreur' => $authenticationUtils->getLastAuthenticationError(),
            'inscription' => $this->createForm(InscriptionType::class, new Client(), [
                'action' => $this->generateUrl('app_inscription'),
            ]),
        ]);
    }

    #[Route('/inscription', name: 'app_inscription')]
    public function inscription(
        Request $request,
        UserPasswordHasherInterface $hasher,
        EntityManagerInterface $em,
        Security $security,
    ): Response {
        if ($this->getUser()) {
            return $this->redirectToRoute('compte_index');
        }

        $client = new Client();
        $form = $this->createForm(InscriptionType::class, $client);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $client->setPassword($hasher->hashPassword($client, $form->get('motDePasse')->getData()));
            $em->persist($client);
            $em->flush();

            $this->addFlash('success', sprintf('Bienvenue %s, votre compte est créé.', $client->getPrenom()));

            // Connexion directe. La réponse renvoie vers la page demandée avant
            // (ex. « Passer commande »), sinon vers Mon compte.
            return $security->login($client, 'form_login', 'main')
                ?? $this->redirectToRoute('compte_index');
        }

        return $this->render('securite/connexion.html.twig', [
            'onglet' => 'inscription',
            'dernierEmail' => '',
            'erreur' => null,
            'inscription' => $form,
        ], new Response(status: $form->isSubmitted() ? 422 : 200));
    }

    #[Route('/deconnexion', name: 'app_deconnexion', methods: ['GET'])]
    public function deconnexion(): never
    {
        throw new \LogicException('Cette route est interceptée par le pare-feu (logout).');
    }
}
