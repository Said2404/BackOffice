<?php

namespace App\Security\Voter;

use App\Entity\Product;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class ProductVoter extends Voter
{
    public const EDIT = 'edit';
    public const DELETE = 'delete';
    public const VIEW = 'view';
    public const CREATE = 'create';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::EDIT, self::DELETE, self::VIEW, self::CREATE])
            && (
                $subject instanceof Product
                || $subject === 'Product' // pour les actions sans sujet (comme CREATE)
            );
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        // Si pas connecté
        if (!$user instanceof \App\Entity\User) {
            // Les utilisateurs non authentifiés peuvent VIEW les produits
            if ($attribute === self::VIEW) {
                return true;
            }
            return false;
        }

        // Les utilisateurs non-admin peuvent seulement VIEW
        if ($attribute === self::VIEW) {
            return true;
        }

        // Pour EDIT, DELETE, CREATE - seul ROLE_ADMIN peut
        return in_array('ROLE_ADMIN', $user->getRoles());
    }
}
