<?php
/**
 * For the full copyright and license information, please view the
 * docs/licenses/LICENSE.txt file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Tests\Unit\Core\Domain\Product\ValueObject;

use Generator;
use PHPUnit\Framework\Assert;
use PHPUnit\Framework\TestCase;
use PrestaShop\PrestaShop\Core\Domain\Product\Exception\ProductConstraintException;
use PrestaShop\PrestaShop\Core\Domain\Product\ValueObject\LocalizedTags;

class LocalizedTagsTest extends TestCase
{
    /**
     * @dataProvider getValidTags
     *
     * @param string[] $tags
     * @param string[] $expectedTags
     */
    public function testItIsSuccessfullyConstructedWithSearchableTags(array $tags, array $expectedTags): void
    {
        $localizedTags = new LocalizedTags(1, $tags);
        Assert::assertSame($expectedTags, $localizedTags->getTags());
    }

    /**
     * @dataProvider getNonSearchableTags
     *
     * @param string $tag
     */
    public function testItThrowsExceptionWhenTagHasNoSearchableCharacter(string $tag): void
    {
        $this->expectException(ProductConstraintException::class);
        $this->expectExceptionCode(ProductConstraintException::INVALID_TAG);

        new LocalizedTags(1, [$tag]);
    }

    /**
     * @return Generator
     */
    public function getValidTags(): Generator
    {
        // Empty tags are filtered out, not rejected.
        yield 'empty values are skipped' => [['', 'summer'], ['summer']];
        yield 'plain word' => [['summer'], ['summer']];
        yield 'digits only' => [['2024'], ['2024']];
        yield 'letters with special chars around' => [['+++promo'], ['+++promo']];
        yield 'cjk letters' => [['中文'], ['中文']];
        yield 'accented letters' => [['été'], ['été']];
    }

    /**
     * @return Generator
     */
    public function getNonSearchableTags(): Generator
    {
        yield 'plus signs' => ['++++'];
        yield 'dashes' => ['----'];
        yield 'asterisks' => ['***'];
        yield 'hashes' => ['###'];
        yield 'single special char' => ['+'];
        yield 'mixed punctuation' => ['+-*/'];
    }
}
