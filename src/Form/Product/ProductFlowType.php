<?php

namespace App\Form\Product;

use App\Entity\Product;
use App\Enum\ProductType;
use App\Form\Product\Step\ProductDetailsStepType;
use App\Form\Product\Step\ProductLicenseStepType;
use App\Form\Product\Step\ProductLogisticsStepType;
use App\Form\Product\Step\ProductTypeStepType;
use App\Form\Product\Step\ReviewType;
use App\Form\Product\Step\PriceConfirmationStepType;
use Symfony\Component\Form\Flow\AbstractFlowType;
use Symfony\Component\Form\Flow\FormFlowBuilderInterface;
use Symfony\Component\Form\Flow\Type\NavigatorFlowType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProductFlowType extends AbstractFlowType
{
    public function buildFormFlow(FormFlowBuilderInterface $builder, array $options): void
    {
        $builder
            ->addStep('type', ProductTypeStepType::class, [
                'label' => 'Type de produit',
                'help' => 'Choisissez si votre produit est physique ou numérique.',
            ])
            ->addStep('details', ProductDetailsStepType::class, [
                'label' => 'Détails du produit',
                'help' => 'Remplissez les informations de base du produit.',
            ])
            // Étape logistique - uniquement si type = PHYSICAL
            ->addStep('logistics', ProductLogisticsStepType::class, [
                'label' => 'Logistique',
                'help' => 'Renseignez le poids, les dimensions et le stock.',
            ], fn(Product $data) => $data->getType() !== ProductType::PHYSICAL)
            // Étape licence - uniquement si type = DIGITAL
            ->addStep('license', ProductLicenseStepType::class, [
                'label' => 'Licence / Accès',
                'help' => 'Configurez la clé de licence et le nombre de téléchargements.',
            ], fn(Product $data) => $data->getType() !== ProductType::DIGITAL)
            // Étape confirmation - uniquement si prix > 100€
            ->addStep('confirmation', PriceConfirmationStepType::class, [
                'label' => 'Confirmation du prix',
                'help' => 'Confirmez le prix avant de continuer.',
            ], fn(Product $data) => $data->getPrice() === null || $data->getPrice() <= 100)
            // Étape finale de review
            ->addStep('review', ReviewType::class, [
                'label' => 'Récapitulatif',
                'help' => 'Vérifiez vos informations avant de valider.',
            ]);
        
        $builder->add('navigator', NavigatorFlowType::class);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
            'step_property_path' => 'currentStep',
        ]);
    }
}