<?php

namespace App\Form;

use App\Entity\Trip;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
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
            ->add('tripPlannedBudget', null, [
                'label' => 'Budget prévu (optionnel)',
                'required' => false,
                'attr' => ['placeholder' => '1000', 'type' => 'number', 'step' => '0.01']
            ])
            ->add('tripStartDate', DateType::class, [
                'label' => 'Date de début',
                'widget' => 'single_text',
                'required' => true,
            ])
            ->add('tripEndDate', DateType::class, [
                'label' => 'Date de fin',
                'widget' => 'single_text',
                'required' => false,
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
