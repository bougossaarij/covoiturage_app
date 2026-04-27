<?php

namespace App\Form;

use App\Entity\Booking;
use App\Entity\Trip;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BookingType extends AbstractType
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
            ->add('nb_places', null, [
                'label' => 'Nombre de places',
                'attr' => ['class' => 'form-control']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Booking::class,
        ]);
    }
}
