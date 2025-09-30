<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use App\Entity\GenreFilm;

#[ORM\Entity]
class Film
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column]
    private ?int $duree = null;

    #[ORM\ManyToOne(targetEntity: GenreFilm::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?GenreFilm $genre = null;

    public function getId(): ?int { return $this->id; }
    public function getNom(): ?string { return $this->nom; }
    public function setNom(string $nom): static { $this->nom = $nom; return $this; }
    public function getDuree(): ?int { return $this->duree; }
    public function setDuree(int $duree): static { $this->duree = $duree; return $this; }
    public function getGenre(): ?GenreFilm { return $this->genre; }
    public function setGenre(?GenreFilm $genre): static { $this->genre = $genre; return $this; }
}