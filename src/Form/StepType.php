<?php

namespace App\Form;

use App\Entity\Step;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class StepType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('stepTitle', TextType::class, [
                'label' => 'Titre de l\'étape',
                'attr' => ['placeholder' => 'ex: Visite de Rome'],
            ])
            ->add('locationName', TextType::class, [
                'label' => 'Destination',
                'mapped' => false,
                'attr' => [
                    'placeholder' => 'ex: Paris, Jakarta...',
                    'autocomplete' => 'off',
                    'class' => 'form-control city-autocomplete',
                    'data-endpoint' => '/search/cities',
                ],
            ])
            ->add('locationCountry', HiddenType::class, [
                'mapped' => false,
                'required' => false,
            ])
            ->add('stepStartDate', DateType::class, [
                'label' => 'Date de début',
                'widget' => 'single_text',
            ])
            ->add('stepEndDate', DateType::class, [
                'label' => 'Date de fin',
                'widget' => 'single_text',
            ])
            ->add('locationLatitude', HiddenType::class, ['mapped' => false, 'required' => false])
            ->add('locationLongitude', HiddenType::class, ['mapped' => false, 'required' => false])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Step::class,
        ]);
    }
}
