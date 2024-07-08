<?php

declare(strict_types=1);

namespace App\Form\GameCreation\UnitCreation\WeaponCreation;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
//mapped fields automatically use entity asserts

class ApiWeaponCreationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('weaponId', IntegerType::class, [
                'required' => true,
            ])
            ->add('quantity', IntegerType::class, [
                'required' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
//      "data_class" => Weapon::class,
            'csrf_protection' => false,
        ]);
    }
}
