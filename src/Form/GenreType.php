<?php

namespace App\Form;

use App\Entity\Genre;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\NotBlank;

class GenreType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Nom du genre',
                'attr' => [
                    'class' => 'form-control',
                    'placeholder' => 'Ex: Science-Fiction, Polar, Manga...'
                ],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Veuillez donner un nom à ce genre.',
                    ]),
                ],
            ])
            // Décommente les lignes ci-dessous si tu as ajouté une propriété "description" dans ton entité Genre
            /*
            ->add('description', TextareaType::class, [
                'label' => 'Description (Optionnel)',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 4,
                    'placeholder' => 'Petite description pour aider les lecteurs...'
                ]
            ])
            */
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Genre::class,
        ]);
    }
}