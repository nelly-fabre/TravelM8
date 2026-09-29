<?php

namespace App\Form;

use App\Entity\Trip;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TripType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('tripName', TextType::class, [
                'label' => 'Nom du voyage',
                'attr' => [
                    'placeholder' => 'Entrez le nom du voyage',
                ],
            ])
            ->add('tripPeopleCount', IntegerType::class, [
                'label' => 'Nombre de personnes',
                'attr' => [
                    'placeholder' => 'Entrez le nombre de personnes',
                ],
            ])
            ->add('tripPlannedBudget', NumberType::class, [
                'label' => 'Budget prévu',
                'currency' => 'EUR',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Entrez le budget prévu',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Trip::class,
        ]);
    }
}
