<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTraits;

use Override;
use PhpParser\Node;
use PhpParser\Node\Stmt\Trait_;
use PHPStan\Analyser\Scope;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports the declaration of a trait. With no class allowed to use one, it is code that nothing
 * can run.
 *
 * @implements Rule<Trait_>
 */
final readonly class NoTraitDeclarationsRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return Trait_::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        return [
            RuleErrorBuilder::message(sprintf(
                '`%s` is a trait, which gives each class that uses it methods and properties that the class doesn\'t declare.',
                $node->name,
            ))
                ->identifier('noTraits.declaration')
                ->tip('Make it a final class, and have each class that needs it take an object of it in the constructor.')
                ->build(),
        ];
    }
}
