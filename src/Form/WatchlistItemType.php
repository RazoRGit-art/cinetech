<?php

namespace App\Form;

use App\Entity\WatchlistItem;
use App\Enum\WatchStatus;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class WatchlistItemType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('status', EnumType::class, [
                'class' => WatchStatus::class,
                'label' => 'Statut',
                'choice_label' => fn (WatchStatus $status) => $status->label(),
            ])
            ->add('personalRating', IntegerType::class, [
                'label' => 'Ma note (0 à 5)',
                'required' => false,
                'attr' => ['min' => 0, 'max' => 5],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => WatchlistItem::class]);
    }
}
