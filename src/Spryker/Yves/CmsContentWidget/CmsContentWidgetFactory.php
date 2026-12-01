<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Yves\CmsContentWidget;

use Spryker\Shared\Twig\Sandbox\TwigSandboxApplicationCallableBinder;
use Spryker\Shared\Twig\Sandbox\TwigSandboxApplicationCallableBinderInterface;
use Spryker\Shared\Twig\Sandbox\TwigSandboxEnvironmentBuilder;
use Spryker\Shared\Twig\Sandbox\TwigSandboxEnvironmentBuilderInterface;
use Spryker\Shared\Twig\Sandbox\TwigSandboxFragmentValidator;
use Spryker\Shared\Twig\Sandbox\TwigSandboxFragmentValidatorInterface;
use Spryker\Shared\Twig\Sandbox\TwigSandboxFunctionGuard;
use Spryker\Shared\Twig\Sandbox\TwigSandboxFunctionGuardInterface;
use Spryker\Shared\Twig\Sandbox\TwigSandboxNodeVisitor;
use Spryker\Shared\Twig\Sandbox\TwigSandboxRenderer;
use Spryker\Shared\Twig\Sandbox\TwigSandboxRendererInterface;
use Spryker\Shared\Twig\Sandbox\TwigSandboxRestrictedCallableExpander;
use Spryker\Shared\Twig\Sandbox\TwigSandboxRestrictedCallableExpanderInterface;
use Spryker\Shared\Twig\Sandbox\TwigSandboxSecurityErrorHandler;
use Spryker\Shared\Twig\Sandbox\TwigSandboxSecurityErrorHandlerInterface;
use Spryker\Shared\Twig\Sandbox\TwigSandboxSecurityPolicy;
use Spryker\Shared\Twig\Sandbox\TwigSandboxSecurityPolicyInterface;
use Spryker\Yves\CmsContentWidget\Twig\TwigCmsContentRenderer;
use Spryker\Yves\Kernel\AbstractFactory;
use Twig\NodeVisitor\NodeVisitorInterface;

/**
 * @method \Spryker\Yves\CmsContentWidget\CmsContentWidgetConfig getConfig()
 */
class CmsContentWidgetFactory extends AbstractFactory
{
    protected ?TwigSandboxRendererInterface $twigSandboxRenderer = null;

    /**
     * @return \Spryker\Yves\CmsContentWidget\Twig\TwigCmsContentRendererInterface
     */
    public function createTwigContentRenderer()
    {
        return new TwigCmsContentRenderer($this->getTwigEnvironment(), $this->getConfig(), $this->createTwigSandboxRenderer());
    }

    public function createTwigSandboxRenderer(): TwigSandboxRendererInterface
    {
        if ($this->twigSandboxRenderer === null) {
            $this->twigSandboxRenderer = new TwigSandboxRenderer($this->createTwigSandboxEnvironmentBuilder(), $this->createTwigSandboxSecurityPolicy());
        }

        return $this->twigSandboxRenderer;
    }

    public function createTwigSandboxEnvironmentBuilder(): TwigSandboxEnvironmentBuilderInterface
    {
        return new TwigSandboxEnvironmentBuilder(
            $this->createTwigSandboxSecurityPolicy(),
            $this->createTwigSandboxFunctionGuard(),
            $this->createTwigSandboxRestrictedCallableExpander(),
            $this->createTwigSandboxApplicationCallableBinder(),
            $this->createTwigSandboxSecurityErrorHandler(),
            $this->createTwigSandboxNodeVisitor(),
        );
    }

    public function createTwigSandboxNodeVisitor(): NodeVisitorInterface
    {
        return new TwigSandboxNodeVisitor();
    }

    public function createTwigSandboxApplicationCallableBinder(): TwigSandboxApplicationCallableBinderInterface
    {
        return new TwigSandboxApplicationCallableBinder();
    }

    public function createTwigSandboxRestrictedCallableExpander(): TwigSandboxRestrictedCallableExpanderInterface
    {
        return new TwigSandboxRestrictedCallableExpander($this->createTwigSandboxSecurityPolicy());
    }

    public function createTwigSandboxFunctionGuard(): TwigSandboxFunctionGuardInterface
    {
        return new TwigSandboxFunctionGuard(
            $this->createTwigSandboxSecurityPolicy(),
            $this->createTwigSandboxFragmentValidator(),
        );
    }

    public function createTwigSandboxSecurityErrorHandler(): TwigSandboxSecurityErrorHandlerInterface
    {
        return new TwigSandboxSecurityErrorHandler();
    }

    public function createTwigSandboxFragmentValidator(): TwigSandboxFragmentValidatorInterface
    {
        return new TwigSandboxFragmentValidator();
    }

    public function createTwigSandboxSecurityPolicy(): TwigSandboxSecurityPolicyInterface
    {
        return new TwigSandboxSecurityPolicy($this->getConfig());
    }

    /**
     * @return array<\Spryker\Yves\CmsContentWidget\Dependency\CmsContentWidgetPluginInterface>
     */
    public function getCmsContentWidgetPlugins()
    {
        return $this->getProvidedDependency(CmsContentWidgetDependencyProvider::CMS_CONTENT_WIDGET_PLUGINS);
    }

    /**
     * @return \Twig\Environment
     */
    protected function getTwigEnvironment()
    {
        return $this->getProvidedDependency(CmsContentWidgetDependencyProvider::SERVICE_TWIG);
    }
}
