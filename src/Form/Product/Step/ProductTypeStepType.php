<?php

namespace App\Form\Product\Step;

use App\Entity\Product;
use App\Enum\ProductType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductTypeStepType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', EnumType::class, [
                'class' => ProductType::class,
                'label' => 'Type de produit',
                'placeholder' => 'Sélectionnez un type',
                'expanded' => true,
                'choice_label' => fn(ProductType $type) => $type->label(),
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
            'inherit_data' => true,
        ]);
    }
}
