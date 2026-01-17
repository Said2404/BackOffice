<?php

namespace App\Form\Product\Step;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReviewType extends AbstractType
{
    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'label' => 'Récapitulatif & Validation',
            'help' => 'Vérifiez vos informations avant de valider.',
            'inherit_data' => true,
        ]);
    }
}
