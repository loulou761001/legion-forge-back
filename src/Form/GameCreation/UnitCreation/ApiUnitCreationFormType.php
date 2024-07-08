<?php

declare(strict_types=1);

namespace App\Form\GameCreation\UnitCreation;

use App\Entity\Unit;
use App\Form\GameCreation\UnitCreation\WeaponCreation\ApiWeaponCreationFormType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;
//mapped fields automatically use entity asserts

class ApiUnitCreationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'required' => true,
            ])
            ->add('description', TextType::class, [
                'required' => false,
            ])
            ->add('isHq', CheckboxType::class, [
                'required' => true,
            ])->add('modelCount', IntegerType::class, [
                'required' => true,
            ])->add('pointsCost', IntegerType::class, [
                'required' => true,
            ])->add('unitWeapons', CollectionType::class, [
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new Assert\Count(min: 0),
                ],
            ])->add('specialRules', CollectionType::class, [
                'mapped' => false,
                'allow_add' => true,
                'constraints' => [
                    new Assert\Count(min: 0),
                ],
            ])->add('weapons', CollectionType::class, [
                'mapped' => false,
                'required' => true,
                'entry_type' => ApiWeaponCreationFormType::class,
                'allow_add' => true,
            ])->add('gameId', IntegerType::class, [
                'mapped' => false,
                'required' => true,
            ])->add('armyId', IntegerType::class, [
                'mapped' => false,
                'required' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Unit::class,
            'csrf_protection' => false,
            'allow_extra_fields' => true,
        ]);
    }
}
