<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Yves\CmsContentWidget\Twig;

use Spryker\Shared\Log\LoggerTrait;
use Spryker\Shared\Twig\Sandbox\TwigSandboxRendererInterface;
use Spryker\Yves\CmsContentWidget\CmsContentWidgetConfig;
use Throwable;
use Twig\Environment;
use Twig\Sandbox\SecurityError;

class TwigCmsContentRenderer implements TwigCmsContentRendererInterface
{
    use LoggerTrait;

    /**
     * @var \Twig\Environment
     */
    protected $twigEnvironment;

    /**
     * @var \Spryker\Yves\CmsContentWidget\CmsContentWidgetConfig
     */
    protected $cmsContentWidgetConfig;

    public function __construct(
        Environment $twigEnvironment,
        CmsContentWidgetConfig $cmsContentWidgetConfig,
        protected TwigSandboxRendererInterface $twigSandboxRenderer
    ) {
        $this->twigEnvironment = $twigEnvironment;
        $this->cmsContentWidgetConfig = $cmsContentWidgetConfig;
    }

    /**
     * @param array $contentList
     * @param array $context
     *
     * @return array
     */
    public function render(array $contentList, array $context)
    {
        $rendered = [];
        foreach ($contentList as $key => $content) {
            if ($this->isTwigContent($content)) {
                $rendered[$key] = $this->renderTwigContent($context, $content);
            } else {
                $rendered[$key] = $content;
            }
        }

        return $rendered;
    }

    /**
     * @param array $context
     * @param string $content
     *
     * @throws \Throwable
     *
     * @return string
     */
    protected function renderTwigContent(array $context, $content)
    {
        try {
            return $this->renderTemplate($content, $context);
        } catch (Throwable $exception) {
            if ($this->cmsContentWidgetConfig->isDebugModeEnabled() || $this->isSandboxSecurityError($exception)) {
                throw $exception;
            }

            $this->getLogger()->error($exception->getMessage(), ['exception' => $exception]);

            return $content;
        }
    }

    protected function isSandboxSecurityError(Throwable $exception): bool
    {
        return $exception instanceof SecurityError && $this->cmsContentWidgetConfig->isTwigContentSandboxEnabled();
    }

    /**
     * @param array<string, mixed> $context
     */
    protected function renderTemplate(string $content, array $context): string
    {
        if ($this->cmsContentWidgetConfig->isTwigContentSandboxEnabled()) {
            return $this->twigSandboxRenderer->render($this->twigEnvironment, $content, $context);
        }

        return $this->twigEnvironment->createTemplate($content)->render($context);
    }

    /**
     * @param string $content
     *
     * @return bool
     */
    protected function isTwigContent($content)
    {
        if (strpos($content, '{{') !== false && strpos($content, '}}') !== false) {
            return true;
        }

        return false;
    }
}
