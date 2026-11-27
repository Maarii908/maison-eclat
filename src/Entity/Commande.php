<?php

namespace App\Entity;

use App\Repository\CommandeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CommandeRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_commande_reference', fields: ['reference'])]
class Commande
{
    public const STATUT_EN_PREPARATION = 'en_preparation';
    public const STATUT_EXPEDIEE = 'expediee';
    public const STATUT_LIVREE = 'livree';
    public const STATUT_ANNULEE = 'annulee';

    public const STATUTS = [
        self::STATUT_EN_PREPARATION => 'En préparation',
        self::STATUT_EXPEDIEE => 'Expédiée',
        self::STATUT_LIVREE => 'Livrée',
        self::STATUT_ANNULEE => 'Annulée',
    ];

    public const LIVRAISONS = [
        'standard' => ['libelle' => 'Livraison standard (3 à 5 jours)', 'prix' => 4.90],
        'express' => ['libelle' => 'Livraison express (24 h)', 'prix' => 9.90],
        'retrait' => ['libelle' => 'Retrait en boutique', 'prix' => 0.0],
    ];

    /** Livraison standard offerte à partir de ce montant. */
    public const SEUIL_LIVRAISON_OFFERTE = 50.0;

    public const PAIEMENTS = [
        'carte' => 'Carte bancaire',
        'livraison' => 'Paiement à la livraison',
    ];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    private string $reference;

    #[ORM\ManyToOne(inversedBy: 'commandes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Client $client = null;

    #[ORM\Column(length: 20)]
    private string $statut = self::STATUT_EN_PREPARATION;

    #[ORM\Column(length: 160)]
    #[Assert\NotBlank(message: 'Indiquez le nom du destinataire.')]
    private ?string $nomLivraison = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $adresseLivraison = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $codePostalLivraison = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $villeLivraison = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $telephone = null;

    #[ORM\Column(length: 20)]
    #[Assert\Choice(choices: ['standard', 'express', 'retrait'])]
    private string $modeLivraison = 'standard';

    #[ORM\Column(length: 20)]
    #[Assert\Choice(choices: ['carte', 'livraison'])]
    private string $modePaiement = 'carte';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 500)]
    private ?string $note = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private string $sousTotal = '0.00';

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private string $fraisLivraison = '0.00';

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private string $total = '0.00';

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $creeLe;

    /** @var Collection<int, LigneCommande> */
    #[ORM\OneToMany(targetEntity: LigneCommande::class, mappedBy: 'commande', cascade: ['persist'], orphanRemoval: true)]
    private Collection $lignes;

    public function __construct()
    {
        $this->creeLe = new \DateTimeImmutable();
        $this->reference = 'ME-' . $this->creeLe->format('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $this->lignes = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getReference(): string
    {
        return $this->reference;
    }

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(Client $client): static
    {
        $this->client = $client;

        return $this;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function getStatutLibelle(): string
    {
        return self::STATUTS[$this->statut] ?? $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getNomLivraison(): ?string
    {
        return $this->nomLivraison;
    }

    public function setNomLivraison(?string $nomLivraison): static
    {
        $this->nomLivraison = $nomLivraison;

        return $this;
    }

    public function getAdresseLivraison(): ?string
    {
        return $this->adresseLivraison;
    }

    public function setAdresseLivraison(?string $adresseLivraison): static
    {
        $this->adresseLivraison = $adresseLivraison;

        return $this;
    }

    public function getCodePostalLivraison(): ?string
    {
        return $this->codePostalLivraison;
    }

    public function setCodePostalLivraison(?string $codePostalLivraison): static
    {
        $this->codePostalLivraison = $codePostalLivraison;

        return $this;
    }

    public function getVilleLivraison(): ?string
    {
        return $this->villeLivraison;
    }

    public function setVilleLivraison(?string $villeLivraison): static
    {
        $this->villeLivraison = $villeLivraison;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }

    public function getModeLivraison(): string
    {
        return $this->modeLivraison;
    }

    public function getModeLivraisonLibelle(): string
    {
        return self::LIVRAISONS[$this->modeLivraison]['libelle'] ?? $this->modeLivraison;
    }

    public function setModeLivraison(string $modeLivraison): static
    {
        $this->modeLivraison = $modeLivraison;

        return $this;
    }

    public function getModePaiement(): string
    {
        return $this->modePaiement;
    }

    public function getModePaiementLibelle(): string
    {
        return self::PAIEMENTS[$this->modePaiement] ?? $this->modePaiement;
    }

    public function setModePaiement(string $modePaiement): static
    {
        $this->modePaiement = $modePaiement;

        return $this;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): static
    {
        $this->note = $note;

        return $this;
    }

    public function getSousTotal(): float
    {
        return (float) $this->sousTotal;
    }

    public function getFraisLivraison(): float
    {
        return (float) $this->fraisLivraison;
    }

    public function getTotal(): float
    {
        return (float) $this->total;
    }

    /** Calcule le sous-total, les frais de port et le total à partir des lignes. */
    public function calculerTotaux(): static
    {
        $sousTotal = 0.0;

        foreach ($this->lignes as $ligne) {
            $sousTotal += $ligne->getSousTotal();
        }

        $frais = self::fraisPour($this->modeLivraison, $sousTotal);

        $this->sousTotal = number_format($sousTotal, 2, '.', '');
        $this->fraisLivraison = number_format($frais, 2, '.', '');
        $this->total = number_format($sousTotal + $frais, 2, '.', '');

        return $this;
    }

    public static function fraisPour(string $modeLivraison, float $sousTotal): float
    {
        if ($modeLivraison === 'standard' && $sousTotal >= self::SEUIL_LIVRAISON_OFFERTE) {
            return 0.0;
        }

        return self::LIVRAISONS[$modeLivraison]['prix'] ?? 0.0;
    }

    public function getCreeLe(): \DateTimeImmutable
    {
        return $this->creeLe;
    }

    /** @return Collection<int, LigneCommande> */
    public function getLignes(): Collection
    {
        return $this->lignes;
    }

    public function ajouterLigne(LigneCommande $ligne): static
    {
        if (!$this->lignes->contains($ligne)) {
            $this->lignes->add($ligne);
            $ligne->setCommande($this);
        }

        return $this;
    }

    public function getNombreArticles(): int
    {
        $total = 0;

        foreach ($this->lignes as $ligne) {
            $total += $ligne->getQuantite();
        }

        return $total;
    }
}
