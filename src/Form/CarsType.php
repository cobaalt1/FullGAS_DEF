<?php

namespace App\Form;

use App\Entity\Cars;
use App\Enum\Carburant;
use App\Form\CarImageType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;

class CarsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('marque', TextType::class, [
                'label' => 'Marque',
                'attr' => [
                    'placeholder' => 'Ex : BMW, Audi, Mercedes',
                ],
            ])

            ->add('modele', TextType::class, [
                'label' => 'Modèle',
                'attr' => [
                    'placeholder' => 'Ex : Série 1, A3, Classe A',
                ],
            ])

            ->add('cover', TextType::class, [
                'label' => 'Image de couverture',
                'attr' => [
                    'placeholder' => 'Ex : uploads/cars/bmw.jpg',
                ],
            ])

            ->add('km', IntegerType::class, [
                'label' => 'Kilométrage',
                'attr' => [
                    'placeholder' => 'Ex : 125000',
                ],
            ])

            ->add('prix', NumberType::class, [
                'label' => 'Prix (€)',
                'scale' => 2,
                'attr' => [
                    'placeholder' => 'Ex : 15990.00',
                ],
            ])

            ->add('nbproprio', IntegerType::class, [
                'label' => 'Nombre de propriétaires',
                'attr' => [
                    'placeholder' => 'Ex : 2',
                ],
            ])

            ->add('cylindre', IntegerType::class, [
                'label' => 'Cylindrée (cm³)',
                'attr' => [
                    'placeholder' => 'Ex : 1995',
                ],
            ])

            ->add('puissance', IntegerType::class, [
                'label' => 'Puissance (ch)',
                'attr' => [
                    'placeholder' => 'Ex : 150',
                ],
            ])

            ->add('carburant', EnumType::class, [
                'class' => Carburant::class,
                'choice_label' => fn (Carburant $choice) => ucfirst($choice->value),
                'label' => 'Carburant',
                'placeholder' => 'Choisir un carburant',
            ])

            ->add('annee', IntegerType::class, [
                'label' => 'Année de mise en circulation',
                'attr' => [
                    'placeholder' => 'Ex : 2022',
                ],
            ])

            ->add('transmission', TextType::class, [
                'label' => 'Transmission',
                'attr' => [
                    'placeholder' => 'Ex : Manuelle, Automatique',
                ],
            ])

            ->add('description', TextareaType::class, [
                'label' => 'Description du véhicule',
                'attr' => [
                    'placeholder' => 'Décrivez le véhicule, son état et son historique...',
                    'rows' => 5,
                ],
            ])

            ->add('equipement', TextareaType::class, [
                'label' => 'Équipements et options',
                'attr' => [
                    'placeholder' => 'Ex : GPS, caméra de recul, sièges chauffants...',
                    'rows' => 5,
                ],
            ])

            ->add('carImages', CollectionType::class, [
                'entry_type' => CarImageType::class,
                'entry_options' => [
                    'label' => false,
                ],
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'prototype' => true,
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Cars::class,
        ]);
    }
}
