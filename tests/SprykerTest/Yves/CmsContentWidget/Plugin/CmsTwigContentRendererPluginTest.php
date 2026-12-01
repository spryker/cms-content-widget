<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Yves\CmsContentWidget\Plugin;

use Codeception\Test\Unit;
use SprykerTest\Yves\CmsContentWidget\CmsContentWidgetPluginTester;
use Twig\Error\Error;
use Twig\Sandbox\SecurityError;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Yves
 * @group CmsContentWidget
 * @group Plugin
 * @group CmsTwigContentRendererPluginTest
 * Add your own group annotations below this line
 */
class CmsTwigContentRendererPluginTest extends Unit
{
    /**
     * @uses \Spryker\Shared\Twig\TwigConfig::SANDBOX_ACCESS_RESTRICTED_OUTPUT
     */
    protected const string ACCESS_RESTRICTED_OUTPUT = 'ACCESS RESTRICTED';

    protected CmsContentWidgetPluginTester $tester;

    public function testGivenTwigContentSandboxEnabledWhenContentPassesFunctionNameToFilterThenTwigErrorIsThrownInDebugMode(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isTwigContentSandboxEnabled', true);
        $this->tester->mockConfigMethod('isDebugModeEnabled', true);

        // Expect
        $this->expectException(Error::class);
        $this->expectExceptionMessageMatches('/The callable passed to the "map" filter must be a Closure in sandbox mode/');

        // Act
        $this->tester->renderCmsContent("{{ ['HOME']|map('getenv')|join }}", [], true);
    }

    public function testGivenTwigContentSandboxEnabledWhenContentPassesFunctionNameToFilterThenAccessRestrictedIsRenderedInItsPlaceOutsideDebugMode(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isTwigContentSandboxEnabled', true);
        $this->tester->mockConfigMethod('isDebugModeEnabled', false);

        // Act
        $output = $this->tester->renderCmsContent("before {{ ['HOME']|map('getenv')|join }} after");

        // Assert
        $this->assertSame(sprintf('before %s after', static::ACCESS_RESTRICTED_OUTPUT), $output);
    }

    public function testGivenTwigContentSandboxEnabledWhenContentUsesRestrictedFunctionThenAccessRestrictedIsRenderedInItsPlaceOutsideDebugMode(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isTwigContentSandboxEnabled', true);
        $this->tester->mockConfigMethod('isDebugModeEnabled', false);

        // Act
        $output = $this->tester->renderCmsContent("before {{ constant('PHP_INT_SIZE') }} after");

        // Assert
        $this->assertSame(sprintf('before %s after', static::ACCESS_RESTRICTED_OUTPUT), $output);
    }

    public function testGivenTwigContentSandboxEnabledWhenContentUsesRestrictedFunctionThenSecurityErrorIsThrownInDebugMode(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isTwigContentSandboxEnabled', true);
        $this->tester->mockConfigMethod('isDebugModeEnabled', true);

        // Expect
        $this->expectException(SecurityError::class);

        // Act
        $this->tester->renderCmsContent("before {{ constant('PHP_INT_SIZE') }} after", [], true);
    }

    /**
     * The sandbox follows the debug mode of the Twig environment, so its security error is not replaced with the raw
     * content when the application debug mode is off.
     */
    public function testGivenTwigContentSandboxEnabledWhenContentUsesRestrictedFunctionInDebugModeOfTwigEnvironmentThenSecurityErrorIsThrown(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isTwigContentSandboxEnabled', true);
        $this->tester->mockConfigMethod('isDebugModeEnabled', false);

        // Expect
        $this->expectException(SecurityError::class);

        // Act
        $this->tester->renderCmsContent("before {{ constant('PHP_INT_SIZE') }} after", [], true);
    }

    public function testGivenTwigContentSandboxEnabledWhenContentUsesAllowedConstructsThenContentIsRendered(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isTwigContentSandboxEnabled', true);

        // Act
        $output = $this->tester->renderCmsContent('{% for name in names %}{{ name|upper }}{% endfor %}', ['names' => ['a', 'b']]);

        // Assert
        $this->assertSame('AB', $output);
    }

    public function testGivenTwigContentSandboxEnabledWhenContentRendersInternalFragmentsThenFragmentsAreRendered(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isTwigContentSandboxEnabled', true);

        // Act
        $output = $this->tester->renderCmsContent("{{ render('/en/cart') }}|{{ render('/en/my_page') }}|{{ render('/en/page.html') }}|{{ render('/') }}|{{ render(controller('/cart/cart/index')) }}");

        // Assert
        $this->assertSame('path:/en/cart|path:/en/my_page|path:/en/page.html|path:/|controller:/cart/cart/index', $output);
    }

    public function testGivenTwigContentSandboxEnabledWhenContentRendersPathsThatAreNotInternalThenAccessRestrictedIsRenderedOutsideDebugMode(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isTwigContentSandboxEnabled', true);
        $this->tester->mockConfigMethod('isDebugModeEnabled', false);

        // Act
        $output = $this->tester->renderCmsContent("{{ render('https://example.com/en/cart') }}|{{ render('//example.com/en/cart') }}|{{ render('/_fragment?_path=_controller%3Dtwig') }}");

        // Assert
        $this->assertSame(implode('|', array_fill(0, 3, static::ACCESS_RESTRICTED_OUTPUT)), $output);
    }

    /**
     * @dataProvider restrictedContentDataProvider
     */
    public function testGivenTwigContentSandboxEnabledWhenContentUsesRestrictedConstructOutsideOfAnOutputExpressionThenWholeContentIsAccessRestricted(
        string $content
    ): void {
        // Arrange
        $this->tester->mockConfigMethod('isTwigContentSandboxEnabled', true);
        $this->tester->mockConfigMethod('isDebugModeEnabled', false);

        // Act
        $output = $this->tester->renderCmsContent($content);

        // Assert
        $this->assertSame(static::ACCESS_RESTRICTED_OUTPUT, $output);
    }

    /**
     * @return array<string, array<string>>
     */
    public static function restrictedContentDataProvider(): array
    {
        return [
            'restricted tag' => [sprintf("before {%% include '%s' %%} {{ 'after' }}", CmsContentWidgetPluginTester::INCLUDABLE_TEMPLATE_NAME)],
            'restricted function in a set tag' => ["before {% set size = constant('PHP_INT_SIZE') %}{{ size }} after"],
        ];
    }

    /**
     * Yves has no `getenv()` function, and the sandbox restricts it all the same.
     */
    public function testGivenTwigContentSandboxEnabledWhenContentUsesRestrictedFunctionThatIsNotRegisteredThenAccessRestrictedIsRenderedInItsPlace(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isTwigContentSandboxEnabled', true);
        $this->tester->mockConfigMethod('isDebugModeEnabled', false);

        // Act
        $output = $this->tester->renderCmsContent("before {{ getenv('HOME') }} after");

        // Assert
        $this->assertSame(sprintf('before %s after', static::ACCESS_RESTRICTED_OUTPUT), $output);
    }

    public function testGivenTwigContentSandboxEnabledWhenContentLoadsTemplatesThenOnlyTemplateWithAllowedNameIsLoaded(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isTwigContentSandboxEnabled', true);
        $this->tester->mockConfigMethod('isDebugModeEnabled', false);
        $content = sprintf(
            "{{ include('%1\$s') }}|{{ source('%1\$s') }}|{{ include('%2\$s') }}",
            CmsContentWidgetPluginTester::INCLUDABLE_TEMPLATE_NAME,
            CmsContentWidgetPluginTester::TEMPLATE_NAME_WITH_EXTENSION_NOT_ALLOWED,
        );

        // Act
        $output = $this->tester->renderCmsContent($content, ['name' => 'a']);

        // Assert
        $this->assertSame(sprintf('snippet a|snippet {{ name }}|%s', static::ACCESS_RESTRICTED_OUTPUT), $output);
    }

    /**
     * Only a security error of the sandbox is thrown outside debug mode, so without the sandbox the content is shown as
     * it is stored, as before.
     */
    public function testGivenTwigContentSandboxDisabledWhenApplicationEnvironmentThrowsSecurityErrorThenContentIsShownAsStoredOutsideDebugMode(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isTwigContentSandboxEnabled', false);
        $this->tester->mockConfigMethod('isDebugModeEnabled', false);
        $content = 'before {{ failingSecurityCheck() }} after';

        // Act
        $output = $this->tester->renderCmsContent($content);

        // Assert
        $this->assertSame($content, $output);
    }

    public function testGivenTwigContentSandboxDisabledWhenContentUsesFunctionNotAllowedInSandboxThenContentIsRendered(): void
    {
        // Arrange
        $this->tester->mockConfigMethod('isTwigContentSandboxEnabled', false);

        // Act
        $output = $this->tester->renderCmsContent("{{ constant('PHP_INT_SIZE') }}");

        // Assert
        $this->assertSame((string)PHP_INT_SIZE, $output);
    }
}
