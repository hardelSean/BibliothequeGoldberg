<?php

namespace App\Form;

use App\Entity\Author;
use App\Entity\Book;
use App\Entity\Genre;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Vich\UploaderBundle\Form\Type\VichImageType;

class BookType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, ['label' => 'Titre du livre'])
            ->add('isbn', TextType::class, ['label' => 'Code ISBN', 'required' => false])
            ->add('description', TextareaType::class, ['label' => 'Description', 'required' => false])
            ->add('publicationDate', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date de publication',
                'required' => false
            ])
            ->add('availableCopies', IntegerType::class, ['label' => 'Nombre de copies'])
            ->add('author', EntityType::class, [
                'class' => Author::class,
                'choice_label' => 'fullName', // Assure-toi d'avoir une méthode getFullName() dans Author
                'label' => 'Auteur'
            ])
            ->add('genre', EntityType::class, [
                'class' => Genre::class,
                'choice_label' => 'name',
                'label' => 'Genre'
            ])
            ->add('imageFile', VichImageType::class, [
                'required' => false,
                'label' => 'Couverture personnalisée (Optionnel)',
                'allow_delete' => true,
                'download_uri' => false,
                'image_uri' => true,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Book::class,
        ]);
    }
}