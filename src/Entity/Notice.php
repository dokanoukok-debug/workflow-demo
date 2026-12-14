<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Notice
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $titre = '';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    // Propriété lue et écrite par le Workflow (marking store "method")
    #[ORM\Column(length: 50)]
    private string $statut = 'brouillon';

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $publieeLe = null;

    public function getId(): ?int { return $this->id; }

    public function getTitre(): string { return $this->titre; }
    public function setTitre(string $titre): static { $this->titre = $titre; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }

    public function getStatut(): string { return $this->statut; }
    public function setStatut(string $statut, array $context = []): static { $this->statut = $statut; return $this; }

    public function getPublieeLe(): ?\DateTimeImmutable { return $this->publieeLe; }
    public function setPublieeLe(?\DateTimeImmutable $publieeLe): static { $this->publieeLe = $publieeLe; return $this; }
}
