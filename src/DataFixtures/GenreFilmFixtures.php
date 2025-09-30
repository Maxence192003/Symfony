<?php

namespace App\DataFixtures;

use App\Entity\GenreFilm;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class GenreFilmFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $genres = [
            "Action",
            "Aventure",
            "Comédie",
            "Comédie dramatique",
            "Drame",
            "Fantastique",
            "Guerre",
            "Policier"
        ];

        foreach ($genres as $nom) {
            $genre = new GenreFilm();
            $genre->setNom($nom);
            $manager->persist($genre);
        }

        $manager->flush();
    }
}
