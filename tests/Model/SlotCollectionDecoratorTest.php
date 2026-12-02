<?php

namespace App\Tests\Model;

use App\Entity\Card;
use App\Model\SlotCollectionDecorator;
use App\Model\SlotInterface;
use Doctrine\Common\Collections\ArrayCollection;
use PHPUnit\Framework\TestCase;

/**
 * A deck picks one version per card: the original or its optional errata (Free to Choose
 * List) version, never both. Other cards are free to use either version.
 */
class SlotCollectionDecoratorTest extends TestCase
{
    /**
     * @param array<int, array{0: Card, 1: int}> $cards
     *
     * @return SlotCollectionDecorator<SlotInterface>
     */
    private function slots(array $cards): SlotCollectionDecorator
    {
        $slots = new ArrayCollection();
        foreach ($cards as [$card, $quantity]) {
            $slots->add(new class($card, $quantity) implements SlotInterface {
                public function __construct(
                    private readonly Card $card,
                    private int $quantity
                ) {
                }

                public function getCard(): Card
                {
                    return $this->card;
                }

                public function getQuantity(): int
                {
                    return $this->quantity;
                }

                public function setQuantity($quantity): self
                {
                    $this->quantity = (int) $quantity;

                    return $this;
                }
            });
        }

        return new SlotCollectionDecorator($slots);
    }

    private function card(string $code, ?Card $errataOf = null): Card
    {
        $card = new Card();
        $card->setCode($code);
        $card->setErrataOf($errataOf);

        return $card;
    }

    public function testLaneCode(): void
    {
        $original = $this->card('01001');
        $this->assertSame('01001', $original->getLaneCode());
        $this->assertSame('01001', $this->card('900001', $original)->getLaneCode());
    }

    public function testOneVersionPerCardIsValid(): void
    {
        $a = $this->card('01001');
        $b = $this->card('01002');
        $ftclB = $this->card('900002', $b);
        $c = $this->card('01003');

        // The original of A, the FTCL version of B, and an unrelated card.
        $this->assertSame([], $this->slots([[$a, 3], [$ftclB, 2], [$c, 1]])->getMixedCardVersions());
    }

    public function testBothVersionsOfACardAreMixed(): void
    {
        $a = $this->card('01001');
        $ftclA = $this->card('900001', $a);
        $b = $this->card('01002');

        $this->assertSame(
            ['01001' => ['01001', '900001']],
            $this->slots([[$a, 2], [$ftclA, 1], [$b, 3]])->getMixedCardVersions()
        );
    }
}
