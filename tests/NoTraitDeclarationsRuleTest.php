<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTraits\Tests;

use IanFlanagan\PhpstanRules\NoTraits\NoTraitDeclarationsRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoTraitDeclarationsRule>
 */
final class NoTraitDeclarationsRuleTest extends RuleTestCase
{
    public function test_a_trait_is_reported_where_it_is_declared_whether_or_not_anything_uses_it(): void
    {
        $this->analyse([__DIR__ . '/data/traits.php'], [
            self::declares('Logs', 9),
            self::declares('Times', 13),
            self::declares('Unused', 18),
        ]);
    }

    public function test_a_class_an_enum_and_an_interface_are_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/no-traits.php'], []);
    }

    /**
     * @return array{string, int, string}
     */
    private static function declares(string $trait, int $line): array
    {
        return [
            "`{$trait}` is a trait, which gives each class that uses it methods and properties that the class doesn't declare.",
            $line,
            'Make it a final class, and have each class that needs it take an object of it in the constructor.',
        ];
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoTraitDeclarationsRule::class);
    }
}
