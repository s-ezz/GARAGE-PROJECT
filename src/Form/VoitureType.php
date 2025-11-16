<?php

namespace App\Form;

use App\Entity\Voiture;
use App\Entity\Marque;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VoitureType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('marque', EntityType::class, [
                'class' => Marque::class,
                'choice_label' => 'nom',
                'label' => 'Marque',
                'attr' => ['class' => 'form-select']
            ])
            ->add('modele', TextType::class, [
                'label' => 'Modèle',
                'attr' => ['class' => 'form-control']
            ])
            ->add('kilometrage', IntegerType::class, [
                'label' => 'Kilométrage (km)',
                'attr' => ['class' => 'form-control']
            ])
            ->add('prix', NumberType::class, [
                'label' => 'Prix (€)',
                'attr' => ['class' => 'form-control', 'step' => '0.01']
            ])
            ->add('nombreProprietaires', IntegerType::class, [
                'label' => 'Nombre de propriétaires',
                'required' => false,
                'attr' => ['class' => 'form-control']
            ])
            ->add('cylindree', TextType::class, [
                'label' => 'Cylindrée',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: 1.5L, 2.0L']
            ])
            ->add('puissance', IntegerType::class, [
                'label' => 'Puissance (CV)',
                'required' => false,
                'attr' => ['class' => 'form-control']
            ])
            ->add('carburant', TextType::class, [
                'label' => 'Carburant',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: Diesel, Essence, Électrique']
            ])
            ->add('anneeCirculation', IntegerType::class, [
                'label' => 'Année de mise en circulation',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: 2020']
            ])
            ->add('transmission', TextType::class, [
                'label' => 'Transmission',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'Ex: Manuelle, Automatique']
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'required' => false,
                'attr' => ['class' => 'form-control', 'rows' => 5]
            ])
            ->add('options', TextareaType::class, [
                'label' => 'Options',
                'required' => false,
                'attr' => ['class' => 'form-control', 'rows' => 3, 'placeholder' => 'Ex: GPS, Climatisation, Radar de recul']
            ])
            ->add('urlImage', TextType::class, [
                'label' => 'URL de l\'image',
                'required' => false,
                'attr' => ['class' => 'form-control', 'placeholder' => 'https://exemple.com/image.jpg']
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Voiture::class,
        ]);
    }
}
