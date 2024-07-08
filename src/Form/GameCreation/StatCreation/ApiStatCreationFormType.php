<?php

declare(strict_types=1);

namespace App\Form\GameCreation\StatCreation;

use App\Entity\Stat;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
//mapped fields automatically use entity asserts

class ApiStatCreationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'required' => true,
            ])
            ->add('shortName', TextType::class, [
                'required' => true,
            ])
            ->add('type', TextType::class, [
                'required' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Stat::class,
            'csrf_protection' => false,
        ]);
    }
}
