<?php

namespace App\Form;

use App\Entity\Film;
use App\Entity\GenreFilm;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints as Assert;

class FilmType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom du film',
                'constraints' => [
                    new Assert\NotBlank(message: "Le nom est obligatoire."),
                    new Assert\Length([
                        'min' => 2,
                        'max' => 255,
                        'minMessage' => "Le nom doit avoir au moins {{ limit }} caractères.",
                        'maxMessage' => "Le nom ne peut pas dépasser {{ limit }} caractères.",
                    ]),
                ],
            ])
            ->add('genre', EntityType::class, [
                'class' => GenreFilm::class,
                'choice_label' => 'nom',
                'label' => 'Genre',
                'placeholder' => 'Choisir un genre',
                'constraints' => [
                    new Assert\NotNull(message: "Le genre est obligatoire."),
                ],
            ])
            ->add('duree', IntegerType::class, [
                'label' => 'Durée (minutes)',
                'constraints' => [
                    new Assert\NotBlank(message: "La durée est obligatoire."),
                    new Assert\Positive(message: "La durée doit être positive."),
                    new Assert\Range([
                        'min' => 1,
                        'max' => 500,
                        'notInRangeMessage' => "La durée doit être comprise entre {{ min }} et {{ max }} minutes.",
                    ]),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Film::class,
        ]);
    }
}

