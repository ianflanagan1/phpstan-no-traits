<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoTraits\Tests;

use IanFlanagan\PhpstanRules\NoTraits\NoTraitUsesRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoTraitUsesRule>
 */
final class NoTraitUsesRuleTest extends RuleTestCase
{
    private const string DATA = 'IanFlanagan\PhpstanRules\NoTraits\Tests\data\\';

    public function test_each_trait_that_a_class_enum_or_trait_uses_is_reported_a_packages_among_them(): void
    {
        $this->analyse([__DIR__ . '/data/traits.php'], [
            self::uses('Logs', 15),
            self::uses('Logs', 24),
            self::uses('vendor\acme\Macros', 25),
            self::uses('Times', 26),
            self::uses('Times', 33),
            self::uses('Logs', 43),
        ]);
    }

    public function test_an_interface_a_collaborator_and_a_closures_use_are_allowed(): void
    {
        $this->analyse([__DIR__ . '/data/no-traits.php'], []);
    }

    /**
     * @return array{string, int, string}
     */
    private static function uses(string $trait, int $line): array
    {
        $name = self::DATA . $trait;

        return [
            "The trait `{$name}` gives this class methods and properties that it doesn't declare.",
            $line,
            'Put the shared code in a class of its own, take an object of it in the constructor, and call that.',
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
        return self::getContainer()->getByType(NoTraitUsesRule::class);
    }
}
