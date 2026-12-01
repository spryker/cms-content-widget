<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Yves\CmsContentWidget;

use Codeception\Actor;
use Spryker\Yves\CmsContentWidget\CmsContentWidgetDependencyProvider;
use Spryker\Yves\CmsContentWidget\Plugin\CmsTwigContentRendererPlugin;
use Symfony\Bridge\Twig\Extension\HttpKernelExtension;
use Symfony\Component\HttpKernel\Controller\ControllerReference;
use Twig\Environment;
use Twig\Loader\ArrayLoader;
use Twig\Sandbox\SecurityError;
use Twig\TwigFunction;

/**
 * @method void wantToTest($text)
 * @method void wantTo($text)
 * @method void execute($callable)
 * @method void expectTo($prediction)
 * @method void expect($prediction)
 * @method void amGoingTo($argumentation)
 * @method void am($role)
 * @method void lookForwardTo($achieveValue)
 * @method void comment($description)
 * @method void pause()
 *
 * @SuppressWarnings(PHPMD)
 */
class CmsContentWidgetPluginTester extends Actor
{
    use _generated\CmsContentWidgetPluginTesterActions;

    public const string INCLUDABLE_TEMPLATE_NAME = 'snippet.twig';

    public const string TEMPLATE_NAME_WITH_EXTENSION_NOT_ALLOWED = 'snippet.php';

    protected const string CONTENT_KEY = 'content';

    /**
     * @param array<string, mixed> $context
     */
    public function renderCmsContent(string $content, array $context = [], bool $isDebug = false): string
    {
        $this->setDependency(CmsContentWidgetDependencyProvider::SERVICE_TWIG, $this->createApplicationEnvironment($isDebug));

        $cmsTwigContentRendererPlugin = new CmsTwigContentRendererPlugin();
        $cmsTwigContentRendererPlugin->setFactory($this->getFactory());

        return $cmsTwigContentRendererPlugin->render([static::CONTENT_KEY => $content], $context)[static::CONTENT_KEY];
    }

    protected function createApplicationEnvironment(bool $isDebug): Environment
    {
        $applicationEnvironment = new Environment(new ArrayLoader([
            static::INCLUDABLE_TEMPLATE_NAME => 'snippet {{ name }}',
            static::TEMPLATE_NAME_WITH_EXTENSION_NOT_ALLOWED => 'php {{ name }}',
        ]), ['debug' => $isDebug]);
        $applicationEnvironment->addFunction(new TwigFunction(
            'render',
            fn (string|ControllerReference $uri): string => is_string($uri) ? sprintf('path:%s', $uri) : sprintf('controller:%s', $uri->controller),
        ));
        $applicationEnvironment->addFunction(new TwigFunction('controller', [HttpKernelExtension::class, 'controller']));
        $applicationEnvironment->addFunction(new TwigFunction('failingSecurityCheck', fn (): string => throw new SecurityError('The security check failed.')));

        return $applicationEnvironment;
    }
}
