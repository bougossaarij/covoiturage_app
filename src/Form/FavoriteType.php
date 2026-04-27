<?php

namespace App\Form;

use App\Entity\Favorite;
use App\Entity\Trip;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FavoriteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('trip', EntityType::class, [
                'class' => Trip::class,
                'choice_label' => 'villeDepart',
                'attr' => ['class' => 'form-control'],
                'label' => 'Trajet'
            ])
            ->add('note_perso', null, [
                'label' => 'Note personnelle',
                'attr' => ['class' => 'form-control', 'rows' => 3],
                'required' => false
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Favorite::class,
        ]);
    }
}
