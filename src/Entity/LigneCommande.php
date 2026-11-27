<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Une ligne de commande garde une copie du produit Strapi (titre, prix, image)
 * pour que l'historique reste juste même si le produit change ensuite.
 */
#[ORM\Entity]
class LigneCommande
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'lignes')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Commande $commande = null;

    #[ORM\Column(length: 64)]
    private string $documentId;

    #[ORM\Column(length: 255)]
    private string $titre;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private string $prixUnitaire;

    #[ORM\Column]
    private int $quantite;

    public function __construct(string $documentId, string $titre, float $prixUnitaire, int $quantite, ?string $image = null)
    {
        $this->documentId = $documentId;
        $this->titre = $titre;
        $this->prixUnitaire = number_format($prixUnitaire, 2, '.', '');
        $this->quantite = $quantite;
        $this->image = $image;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCommande(): ?Commande
    {
        return $this->commande;
    }

    public function setCommande(Commande $commande): static
    {
        $this->commande = $commande;

        return $this;
    }

    public function getDocumentId(): string
    {
        return $this->documentId;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function getPrixUnitaire(): float
    {
        return (float) $this->prixUnitaire;
    }

    public function getQuantite(): int
    {
        return $this->quantite;
    }

    public function getSousTotal(): float
    {
        return $this->getPrixUnitaire() * $this->quantite;
    }
}
