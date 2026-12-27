<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoGetters\Tests\data;

use Override;
use Stringable;

interface Identifiable
{
    public function id(): int;
}

final readonly class Product implements Identifiable, Stringable
{
    private const int LIMIT = 3;

    /**
     * @param list<string> $names
     */
    public function __construct(private int $id, private array $names, private string $text, private ?self $parent)
    {
    }

    #[Override]
    public function id(): int
    {
        return $this->id;
    }

    #[Override]
    public function __toString(): string
    {
        return $this->text;
    }

    public function size(): int
    {
        return count($this->names);
    }

    public function name(int $position): string
    {
        return $this->names[$position];
    }

    public function limit(): int
    {
        return self::LIMIT;
    }

    public function parentId(): ?int
    {
        return $this->parent?->id;
    }

    public function same(): self
    {
        return $this;
    }

    public function read(string $name): mixed
    {
        return $this->$name;
    }
}
