<?php

namespace App\Security\Voter;

use App\Entity\Client;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

class ClientVoter extends Voter
{
    const LIST = 'list';
    const CREATE = 'create';
    const EDIT = 'edit';
    const DELETE = 'delete';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::LIST, self::CREATE, self::EDIT, self::DELETE])
            && (
                $subject instanceof Client || $subject === null
            );
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (!$user instanceof UserInterface) {
            return false;
        }

        $roles = $user->getRoles();

        // Les administrateurs et gestionnaires peuvent lister les clients
        if ($attribute === self::LIST) {
            return in_array('ROLE_ADMIN', $roles) || in_array('ROLE_MANAGER', $roles);
        }

        // Les administrateurs et gestionnaires peuvent créer des clients
        if ($attribute === self::CREATE) {
            return in_array('ROLE_ADMIN', $roles) || in_array('ROLE_MANAGER', $roles);
        }

        // Les administrateurs et gestionnaires peuvent éditer des clients
        if ($attribute === self::EDIT) {
            return in_array('ROLE_ADMIN', $roles) || in_array('ROLE_MANAGER', $roles);
        }

        // Les administrateurs et gestionnaires peuvent supprimer des clients
        if ($attribute === self::DELETE) {
            return in_array('ROLE_ADMIN', $roles) || in_array('ROLE_MANAGER', $roles);
        }

        return false;
    }
}
