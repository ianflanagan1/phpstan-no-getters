<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoGetters\Tests\data;

final readonly class Order
{
    public function __construct(private int $id, public string $note)
    {
    }

    public function id(): int // reported: id
    {
        return $this->id;
    }

    public function getNote(): string // reported: note, already public
    {
        return $this->note;
    }
}

final class Counter
{
    private int $count = 0;

    public function count(): int // reported: count
    {
        return $this->count;
    }

    public function increment(): void
    {
        $this->count++;
    }
}

enum Suit: string
{
    case Hearts = 'hearts';

    public function text(): string // reported: value
    {
        return $this->value;
    }
}
