<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoGetters;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\PropertyFetch;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\Identifier;
use PhpParser\Node\Stmt\Return_;
use PHPStan\Analyser\Scope;
use PHPStan\Node\InClassMethodNode;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports a method that takes nothing and only returns one of its object's properties. The
 * property itself can be read instead. A method that an interface or parent class declares is
 * left alone, since callers know the object by that type.
 *
 * @implements Rule<InClassMethodNode>
 */
final readonly class NoGettersRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return InClassMethodNode::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $method = $node->getOriginalNode();
        $class = $node->getClassReflection();
        $property = $method->params === [] ? self::returnedProperty($method->stmts ?? []) : null;

        if ($property === null || self::isDeclaredAbove($class, $method->name->toString())) {
            return [];
        }

        return [
            RuleErrorBuilder::message(sprintf('`%s()` only returns `$this->%s`, so it is a getter.', $method->name->toString(), $property))
                ->identifier('noGetters.getter')
                ->tip(self::tip($class, $property))
                ->build(),
        ];
    }

    /**
     * @param array<Node\Stmt> $statements
     */
    private static function returnedProperty(array $statements): ?string
    {
        $statement = count($statements) === 1 ? reset($statements) : null;
        $value = $statement instanceof Return_ ? $statement->expr : null;

        return $value instanceof PropertyFetch
            && $value->var instanceof Variable
            && $value->var->name === 'this'
            && $value->name instanceof Identifier
                ? $value->name->toString()
                : null;
    }

    private static function isDeclaredAbove(ClassReflection $class, string $method): bool
    {
        foreach ([...$class->getParents(), ...array_values($class->getInterfaces())] as $ancestor) {
            if ($ancestor->hasNativeMethod($method) && !$ancestor->getNativeMethod($method)->isPrivate()) {
                return true;
            }
        }

        return false;
    }

    private static function tip(ClassReflection $class, string $property): string
    {
        $reflection = $class->hasNativeProperty($property) ? $class->getNativeProperty($property) : null;

        return match (true) {
            $reflection === null || $reflection->isPublic() => sprintf('Take the method off, and read `%s` where it is called.', $property),
            $reflection->isReadOnly() => sprintf('Make `$%s` public, which its being readonly makes safe, and read it where the method is called.', $property),
            default => sprintf('Make `$%1$s` `public readonly`, or `public private(set)` where the class changes it, and read it where the method is called.', $property),
        };
    }
}
