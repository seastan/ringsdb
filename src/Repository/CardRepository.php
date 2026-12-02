<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Card;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Card>
 */
class CardRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Card::class);
    }

    /**
     * The original card named by an import's errataOf column, by code (an errata version shares
     * its original's name). Empty means the card is no errata version.
     *
     * @throws \Exception when no card has that code, or that card is itself an errata version
     */
    public function findErrataOriginal(mixed $code): ?Card
    {
        $code = trim((string) $code);
        if ('' === $code) {
            return null;
        }

        $card = $this->findOneBy(['code' => $code]);
        if (!$card instanceof Card) {
            throw new \Exception("cannot find the original card [$code] named in errataOf");
        }

        if ($card->getErrataOf() instanceof Card) {
            throw new \Exception("card [$code] named in errataOf is itself an errata version");
        }

        return $card;
    }
}
