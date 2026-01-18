<?php

namespace App\Entity;

use App\Enum\ProductType;
use App\Repository\ProductRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(groups: ['step2'])]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(groups: ['step2'])]
    private ?string $description = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    #[Assert\NotBlank(groups: ['step2'])]
    #[Assert\Positive(groups: ['step2'])]
    private ?string $price = null;

    #[ORM\Column(enumType: ProductType::class, nullable: true)]
    #[Assert\NotNull(groups: ['step1'])]
    private ?ProductType $type = null;

    // Champs logistique (produit physique)
    #[ORM\Column(nullable: true)]
    #[Assert\NotBlank(groups: ['step3_physical'])]
    private ?float $weight = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\NotBlank(groups: ['step3_physical'])]
    private ?string $dimensions = null;

    #[ORM\Column(nullable: true)]
    #[Assert\NotBlank(groups: ['step3_physical'])]
    #[Assert\PositiveOrZero(groups: ['step3_physical'])]
    private ?int $stock = null;

    // Champs licence (produit numérique)
    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\NotBlank(groups: ['step3_digital'])]
    private ?string $licenseKey = null;

    #[ORM\Column(nullable: true)]
    #[Assert\NotBlank(groups: ['step3_digital'])]
    private ?int $maxDownloads = null;

    // Confirmation prix élevé
    #[ORM\Column(nullable: true)]
    private ?bool $priceConfirmed = null;

    // Tracking étape actuelle
    public ?string $currentStep = null;

    // Timestamps
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(?string $price): static
    {
        $this->price = $price;
        return $this;
    }

    public function getType(): ?ProductType
    {
        return $this->type;
    }

    public function setType(?ProductType $type): static
    {
        $this->type = $type;
        return $this;
    }

    public function getWeight(): ?float
    {
        return $this->weight;
    }

    public function setWeight(?float $weight): static
    {
        $this->weight = $weight;
        return $this;
    }

    public function getDimensions(): ?string
    {
        return $this->dimensions;
    }

    public function setDimensions(?string $dimensions): static
    {
        $this->dimensions = $dimensions;
        return $this;
    }

    public function getStock(): ?int
    {
        return $this->stock;
    }

    public function setStock(?int $stock): static
    {
        $this->stock = $stock;
        return $this;
    }

    public function getLicenseKey(): ?string
    {
        return $this->licenseKey;
    }

    public function setLicenseKey(?string $licenseKey): static
    {
        $this->licenseKey = $licenseKey;
        return $this;
    }

    public function getMaxDownloads(): ?int
    {
        return $this->maxDownloads;
    }

    public function setMaxDownloads(?int $maxDownloads): static
    {
        $this->maxDownloads = $maxDownloads;
        return $this;
    }

    public function isPriceConfirmed(): ?bool
    {
        return $this->priceConfirmed;
    }

    public function setPriceConfirmed(?bool $priceConfirmed): static
    {
        $this->priceConfirmed = $priceConfirmed;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }
}