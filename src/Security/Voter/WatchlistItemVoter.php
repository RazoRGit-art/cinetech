<?php

namespace App\Security\Voter;

use App\Entity\User;
use App\Entity\WatchlistItem;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

/**
 * Seul le propriétaire d'une entrée de watchlist peut la modifier ou la supprimer.
 *
 * @extends Voter<string, WatchlistItem>
 */
final class WatchlistItemVoter extends Voter
{
    public const MANAGE = 'WATCHLIST_MANAGE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return self::MANAGE === $attribute && $subject instanceof WatchlistItem;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        return $user instanceof User && $subject->getOwner()->getId() === $user->getId();
    }
}
