<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoGetters\Tests;

use IanFlanagan\PhpstanRules\NoGetters\NoGettersRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoGettersRule>
 */
final class NoGettersRuleTest extends RuleTestCase
{
    public function test_a_method_that_only_returns_a_property_is_reported_with_how_to_make_the_property_readable(): void
    {
        $this->analyse([__DIR__ . '/data/reported.php'], [
            ['`id()` only returns `$this->id`, so it is a getter.', 13, 'Make `$id` public, which its being readonly makes safe, and read it where the method is called.'],
            ['`getNote()` only returns `$this->note`, so it is a getter.', 18, 'Take the method off, and read `note` where it is called.'],
            ['`count()` only returns `$this->count`, so it is a getter.', 28, 'Make `$count` `public readonly`, or `public private(set)` where the class changes it, and read it where the method is called.'],
            ['`text()` only returns `$this->value`, so it is a getter.', 43, 'Take the method off, and read `value` where it is called.'],
        ]);
    }

    public function test_a_method_that_an_interface_declares_or_that_does_more_is_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/allowed.php'], []);
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoGettersRule::class);
    }
}
