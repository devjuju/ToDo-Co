<?php

namespace AppBundle\Security;

use AppBundle\Entity\Task;
use AppBundle\Entity\User;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;

class TaskVoter extends Voter
{
    const EDIT = 'edit';
    const DELETE = 'delete';
    const TOGGLE = 'toggle';


    protected function supports($attribute, $subject)
    {

        return in_array($attribute, [
            self::EDIT,
            self::DELETE,
            self::TOGGLE
        ])
            && $subject instanceof Task;
    }


    protected function voteOnAttribute($attribute, $task, TokenInterface $token)
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }



        switch ($attribute) {

            case self::EDIT:
            case self::TOGGLE:

                return $task->getUser()
                    && $task->getUser()->getId() == $user->getId();


            case self::DELETE:

                // Le propriétaire peut supprimer sa tâche
                if (
                    $task->getUser()
                    && $task->getUser()->getId() == $user->getId()
                ) {
                    return true;
                }

                // Un administrateur peut supprimer une tâche anonyme
                if ($this->isAdmin($user) && $task->getUser() === null) {
                    return true;
                }

                return false;
        }
        return false;
    }


    private function isAdmin(User $user)
    {
        return in_array(
            'ROLE_ADMIN',
            $user->getRoles(),
            true
        );
    }
}
