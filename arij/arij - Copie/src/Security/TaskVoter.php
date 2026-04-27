<?php

namespace App\Security;

use App\Entity\Task;
use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class TaskVoter extends Voter
{
    public const VIEW = 'view';
    public const EDIT = 'edit';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::VIEW, self::EDIT])
            && $subject instanceof Task;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();
        if (!$user instanceof User) {
            return false;
        }

        /** @var Task $task */
        $task = $subject;

        // Managers can do anything
        if (in_array('ROLE_MANAGER', $user->getRoles())) {
            return true;
        }

        return match ($attribute) {
            self::VIEW => $task->getAssignedTo()?->getId() === $user->getId(),
            self::EDIT => $task->getAssignedTo()?->getId() === $user->getId(),
            default    => false,
        };
    }
}
