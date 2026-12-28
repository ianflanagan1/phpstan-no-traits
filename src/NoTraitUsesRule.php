<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTraits;

use Override;
use PhpParser\Node;
use PhpParser\Node\Stmt\ClassLike;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports each trait that a class, enum or trait uses, a package's trait too. The methods and
 * properties a trait brings are ones the class has and doesn't declare. A trait is read where it is
 * declared, so what it uses is reported once, and even when nothing uses it.
 *
 * @implements Rule<ClassLike>
 */
final readonly class NoTraitUsesRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return ClassLike::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $errors = [];

        foreach ($node->getTraitUses() as $use) {
            foreach ($use->traits as $trait) {
                $errors[] = RuleErrorBuilder::message(sprintf('The trait `%s` gives this class methods and properties that it doesn\'t declare.', $trait->toString()))
                    ->identifier('noTraits.use')
                    ->line($trait->getStartLine())
                    ->tip('Put the shared code in a class of its own, take an object of it in the constructor, and call that.')
                    ->build();
            }
        }

        return $errors;
    }
}
