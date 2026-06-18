<?php
/**
 * For the full copyright and license information, please view the
 * docs/licenses/LICENSE.txt file that was distributed with this source code.
 */

use PHPUnit\Framework\TestCase;

class ReleaseCreatorTest extends TestCase
{
    private const OLD_PHPSTAN_PATTERN = 'phpstan(.*)?';
    private const NEW_PHPSTAN_PATTERN = '^(?!.*vendor)phpstan.*\.neon';

    private function patternMatches(string $pattern, string $path): bool
    {
        return preg_match('#' . $pattern . '#', $path) === 1;
    }

    // -------------------------------------------------------------------------
    // New pattern — paths that SHOULD be excluded from the release
    // -------------------------------------------------------------------------

    /**
     * @dataProvider providePhpstanNeonFilesAtRoot
     */
    public function testNewPhpstanPatternMatchesNeonFilesAtRoot(string $path): void
    {
        $this->assertTrue(
            $this->patternMatches(self::NEW_PHPSTAN_PATTERN, $path),
            "Expected new phpstan pattern to match '{$path}' (should be excluded from release)"
        );
    }

    public static function providePhpstanNeonFilesAtRoot(): array
    {
        return [
            'phpstan.neon'                    => ['phpstan.neon'],
            'phpstan.neon.dist (partial hit)' => ['phpstan.neon.dist'],
            'phpstan-custom.neon'             => ['phpstan-custom.neon'],
            'phpstan-strict.neon'             => ['phpstan-strict.neon'],
        ];
    }

    // -------------------------------------------------------------------------
    // New pattern — paths that SHOULD NOT be excluded (kept in the release)
    // -------------------------------------------------------------------------

    /**
     * @dataProvider providePhpstanFilesInsideVendor
     */
    public function testNewPhpstanPatternDoesNotMatchVendorFiles(string $path): void
    {
        $this->assertFalse(
            $this->patternMatches(self::NEW_PHPSTAN_PATTERN, $path),
            "Expected new phpstan pattern NOT to match '{$path}' (vendor files must be kept)"
        );
    }

    public static function providePhpstanFilesInsideVendor(): array
    {
        return [
            'vendor/phpstan/phpstan/phpstan.neon'             => ['vendor/phpstan/phpstan/phpstan.neon'],
            'vendor/phpstan/phpstan-strict-rules/rules.neon'  => ['vendor/phpstan/phpstan-strict-rules/rules.neon'],
            'vendor/phpstan/extension-installer/phpstan.neon' => ['vendor/phpstan/extension-installer/phpstan.neon'],
            'vendor/foo/bar/phpstan.neon'                     => ['vendor/foo/bar/phpstan.neon'],
        ];
    }

    /**
     * @dataProvider provideNonNeonPhpstanFiles
     */
    public function testNewPhpstanPatternDoesNotMatchNonNeonFiles(string $path): void
    {
        $this->assertFalse(
            $this->patternMatches(self::NEW_PHPSTAN_PATTERN, $path),
            "Expected new phpstan pattern NOT to match '{$path}' (only .neon files should be excluded)"
        );
    }

    public static function provideNonNeonPhpstanFiles(): array
    {
        return [
            'phpstan.phar'    => ['phpstan.phar'],
            'phpstan (binary)' => ['phpstan'],
            'phpstan.php'     => ['phpstan.php'],
            'phpstan.xml'     => ['phpstan.xml'],
        ];
    }

    // -------------------------------------------------------------------------
    // Regression: old pattern was too broad
    // -------------------------------------------------------------------------

    /**
     * Documents the bug in the old pattern: it matched vendor phpstan configs,
     * causing vendor phpstan extensions to be stripped from the release.
     *
     * @dataProvider providePhpstanFilesInsideVendor
     */
    public function testOldPhpstanPatternWronglyMatchedVendorFiles(string $path): void
    {
        $this->assertTrue(
            $this->patternMatches(self::OLD_PHPSTAN_PATTERN, $path),
            "Old pattern should have matched '{$path}' — this was the bug being fixed"
        );
    }

    /**
     * @dataProvider provideNonNeonPhpstanFiles
     */
    public function testOldPhpstanPatternMatchedNonNeonFiles(string $path): void
    {
        $this->assertTrue(
            $this->patternMatches(self::OLD_PHPSTAN_PATTERN, $path),
            "Old pattern matched '{$path}' — this was unnecessarily broad"
        );
    }

    // -------------------------------------------------------------------------
    // Consistency: both patterns agree on root-level phpstan.neon files
    // -------------------------------------------------------------------------

    /**
     * @dataProvider providePhpstanNeonFilesAtRoot
     */
    public function testBothPatternsAgreeOnRootPhpstanNeonFiles(string $path): void
    {
        $this->assertEquals(
            $this->patternMatches(self::OLD_PHPSTAN_PATTERN, $path),
            $this->patternMatches(self::NEW_PHPSTAN_PATTERN, $path),
            "Old and new patterns should agree on '{$path}'"
        );
    }
}
