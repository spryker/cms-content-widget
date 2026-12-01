<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Yves\CmsContentWidget;

use Spryker\Shared\Application\ApplicationConstants;
use Spryker\Shared\Kernel\Transfer\AbstractTransfer;
use Spryker\Yves\Kernel\AbstractBundleConfig;

class CmsContentWidgetConfig extends AbstractBundleConfig
{
    /**
     * @api
     *
     * @return bool
     */
    public function isDebugModeEnabled(): bool
    {
        return $this->get(ApplicationConstants::ENABLE_APPLICATION_DEBUG, false);
    }

    /**
     * Specification:
     * - Defines whether `CmsTwigContentRendererPlugin` renders the Twig content of CMS pages and CMS blocks in a Twig sandbox.
     * - The content is written in the Back Office. In the sandbox, it cannot use the tags, filters, functions and tests that the `getTwigSandboxRestricted*()` methods return, it can only call the methods that `getTwigSandboxAllowedMethodClasses()` and `getTwigSandboxRestrictedMethodPrefixes()` allow, it can only load the templates that `getTwigSandboxAllowedTemplateExtensions()` allows, and it cannot read the `app` global.
     * - In the sandbox, an output expression that uses a restricted filter, function, test or method, such as `{{ constant('PHP_VERSION') }}`, renders `ACCESS RESTRICTED` instead, and the restriction is logged as a warning.
     * - In the sandbox, a restricted tag, or a restricted call outside of an output expression, renders `ACCESS RESTRICTED` instead of the whole content.
     * - In debug mode of the Yves Twig environment, a restriction throws a `Twig\Sandbox\SecurityError` instead of rendering `ACCESS RESTRICTED`.
     * - Without the sandbox, the content is rendered by the application Twig environment and can call any Twig function or filter registered there.
     *
     * @api
     */
    public function isTwigContentSandboxEnabled(): bool
    {
        return false;
    }

    /**
     * Specification:
     * - Returns the Twig tags that CMS content cannot use in the Twig sandbox.
     * - Restricts `include`, `embed`, `extends`, `import`, `from` and `use` by default. The `include()` function renders the templates that `getTwigSandboxAllowedTemplateExtensions()` allows.
     * - Tags that the application Twig extensions add are not available in the sandbox.
     *
     * @api
     *
     * @return array<string>
     */
    public function getTwigSandboxRestrictedTags(): array
    {
        return ['include', 'embed', 'extends', 'import', 'from', 'use'];
    }

    /**
     * Specification:
     * - Returns the Twig filters that CMS content cannot use in the Twig sandbox.
     * - `executeFilterIfExists` does not execute these filters either.
     * - Restricts `serialize` by default: it reads objects without the sandbox method checks.
     *
     * @api
     *
     * @return array<string>
     */
    public function getTwigSandboxRestrictedFilters(): array
    {
        return ['serialize'];
    }

    /**
     * Specification:
     * - Returns the Twig functions that CMS content cannot use in the Twig sandbox.
     * - A `*` matches any characters, so a name that ends with `*` restricts every function with that prefix.
     * - Restricts the functions that render a template from a string, read environment variables, constants or enums, or dump variables by default.
     * - Does not restrict `include()` and `source()` by default. They load only the templates that `getTwigSandboxAllowedTemplateExtensions()` allows.
     * - Does not restrict `configurationValue()` and `configurationValues()` by default. Yves reads configuration values from the storage, which does not contain the settings that the configuration schema marks as `secret`.
     * - Restricts `render_*` and `fragment_uri` by default. `render` stays available, but only renders a relative URL, such as `/en/my_page` or `/`, or a controller reference of `/`-separated names of letters, digits and hyphens, such as `controller('/module/controller/action')`, with the inline strategy and without query parameters that start with `_`.
     * - Restricts the widget functions by default: they build any registered widget with the given arguments and render it outside the sandbox.
     * - Does not restrict the chart functions by default. They render the fixed template of a chart with the data of a chart plugin registered in Yves.
     * - An application function that needs the Twig environment or context is called with the application environment and the application globals, so a content widget renders its own template outside the sandbox. Restrict every such function that CMS content must not use.
     *
     * @api
     *
     * @return array<string>
     */
    public function getTwigSandboxRestrictedFunctions(): array
    {
        return [
            'include_only',
            'template_from_string',
            'constant',
            'enum',
            'enum_cases',
            'attribute',
            'getenv',
            'dump',
            'fragment_uri',
            'render_*',
            'widget*',
            'findWidget',
        ];
    }

    /**
     * Specification:
     * - Returns the Twig tests that CMS content cannot use in the Twig sandbox.
     * - A `*` matches any characters, so a name that ends with `*` restricts every test with that prefix.
     * - Restricts `constant` by default: it reads any class constant.
     *
     * @api
     *
     * @return array<string>
     */
    public function getTwigSandboxRestrictedTests(): array
    {
        return ['constant'];
    }

    /**
     * Specification:
     * - Returns the class and interface names whose public methods CMS content can call in the Twig sandbox.
     * - Allows transfer objects by default, for example `{{ product.toArray() }}`.
     * - Methods of other objects cannot be called.
     *
     * @api
     *
     * @return array<string>
     */
    public function getTwigSandboxAllowedMethodClasses(): array
    {
        return [AbstractTransfer::class];
    }

    /**
     * Specification:
     * - Returns the method name prefixes that CMS content cannot call, even on the classes of `getTwigSandboxAllowedMethodClasses()`.
     * - Restricts the writers of transfer objects by default, such as `setName()` or `fromArray()`, so CMS content cannot change data.
     *
     * @api
     *
     * @return array<string>
     */
    public function getTwigSandboxRestrictedMethodPrefixes(): array
    {
        return ['set', 'add', 'unset', 'fromArray', 'offsetSet', 'offsetUnset', 'unserialize', '__'];
    }

    /**
     * Specification:
     * - Returns the template extensions that CMS content can load with the `include()` and `source()` Twig functions in the Twig sandbox, for example `{{ include('@MyModule/cms/snippet.twig') }}`.
     * - A template name cannot start with `/` or contain `..`, a backslash or a control character.
     * - The included template is rendered in the Twig sandbox as well, so it cannot use the restricted tags, such as `extends`.
     *
     * @api
     *
     * @return array<string>
     */
    public function getTwigSandboxAllowedTemplateExtensions(): array
    {
        return ['twig', 'html'];
    }
}
