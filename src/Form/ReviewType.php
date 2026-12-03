<?php

namespace App\Form;

use App\Entity\Review;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('rating', IntegerType::class, [
                'label' => 'Note (0 à 5)',
                'attr' => ['min' => 0, 'max' => 5],
            ])
            ->add('content', TextareaType::class, [
                'label' => 'Ton avis',
                'attr' => ['rows' => 4],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        // Pas de champ author ni movie : impossible de publier au nom d'un autre.
        $resolver->setDefaults(['data_class' => Review::class]);
    }
}
