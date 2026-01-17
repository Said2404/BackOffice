<?php

namespace App\Form\Product\Step;

use App\Entity\Product;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductLicenseStepType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('licenseKey', TextType::class, [
                'label' => 'Clé de licence',
                'attr' => ['placeholder' => 'Ex: XXXX-XXXX-XXXX-XXXX'],
            ])
            ->add('maxDownloads', IntegerType::class, [
                'label' => 'Nombre de téléchargements maximum',
                'attr' => ['placeholder' => '-1 pour illimité'],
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
