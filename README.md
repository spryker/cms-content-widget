# CmsContentWidget Module
[![Latest Stable Version](https://poser.pugx.org/spryker/cms-content-widget/v/stable.svg)](https://packagist.org/packages/spryker/cms-content-widget)
[![Minimum PHP Version](https://img.shields.io/badge/php-%3E%3D%208.3-8892BF.svg)](https://php.net/)

CmsContentWidget allows you to add dynamic content to CMS pages/blocks. With sets of connectors that we provide, you can add various type of content to your page and block placeholders. You can also extend this solution to provide your custom widgets for adding even more variety of objects into pages and blocks.

## Installation

```
composer require spryker/cms-content-widget
```

## Rendering CMS content in a Twig sandbox

`CmsTwigContentRendererPlugin` renders the Twig content of CMS pages and CMS blocks on the Storefront. The content is written in the Back Office. By default it is rendered by the Yves application Twig environment, so it can call every Twig function and filter registered there and read the `app` global, which holds the application container.

To render CMS content in a Twig sandbox, override `CmsContentWidgetConfig::isTwigContentSandboxEnabled()` at project level:

```php
namespace Pyz\Yves\CmsContentWidget;

use Spryker\Yves\CmsContentWidget\CmsContentWidgetConfig as SprykerCmsContentWidgetConfig;

class CmsContentWidgetConfig extends SprykerCmsContentWidgetConfig
{
    public function isTwigContentSandboxEnabled(): bool
    {
        return true;
    }
}
```

With the override in place:

- CMS content can use the Twig core tags and the filters, functions and tests of the Yves Twig environment, such as the content widget functions `product`, `cms_block` or `content_banner`, except the ones that the `getTwigSandboxRestricted*()` methods return. Tags that Twig extensions of the application add are not available.
- An output expression that uses a restricted filter, function, test or method, or passes a callable that is not an arrow function to a filter such as `map`, renders `ACCESS RESTRICTED` instead, and the rest of the content is rendered: `Hello {{ constant('PHP_VERSION') }}` renders `Hello ACCESS RESTRICTED`. A restricted name that no Yves extension provides, such as `getenv`, is restricted as well. A restricted tag, or a restricted call outside of an output expression, such as in a `set` or `if` tag or in a block rendered by `block()`, renders `ACCESS RESTRICTED` instead of the whole content. Each restriction is logged as a warning. In debug mode of the Yves Twig environment, which follows `ApplicationConstants::ENABLE_APPLICATION_DEBUG` by default, a restriction throws a `Twig\Sandbox\SecurityError` instead, so the page fails with the error that names the restricted call. Other Twig errors fail the rendering as before: in debug mode the `Twig\Error\Error` is thrown, otherwise it is logged and the content is shown as it is stored.
- By default, the restricted tags are `include`, `embed`, `extends`, `import`, `from` and `use`, the restricted filter is `serialize`, and the restricted functions are `include_only`, `template_from_string`, `constant`, `enum`, `enum_cases`, `attribute`, `getenv`, `dump`, `fragment_uri`, `render_*`, `widget*` and `findWidget`, and the restricted test is `constant`. A `*` matches any characters, so a name ending with `*` restricts every name with that prefix.
- A widget function that needs the Twig environment gets the application environment, so it renders its own template outside the sandbox. This is why `include_only`, `widget*` and `findWidget` are restricted. The chart functions stay available: they render the fixed template of a chart with the data of a chart plugin registered in Yves.
- `include()` and `source()` load only templates whose extension `getTwigSandboxAllowedTemplateExtensions()` returns, by default `twig` and `html`, and whose name does not start with `/` or contain `..`, a backslash or a control character, such as `{{ include('@MyModule/cms/snippet.twig') }}`. The included template is rendered in the sandbox as well, so a template that uses a restricted tag, such as `extends`, which most storefront templates use, renders `ACCESS RESTRICTED` in place of the `include()` expression. Any other name renders `ACCESS RESTRICTED`.
- `configurationValue()` and `configurationValues()` read configuration values from the storage, which does not contain the settings that the configuration schema marks as `secret`.
- `render()` and `controller()` can reuse existing page logic, limited to the application: `render()` only renders a relative URL, such as `{{ render('/en/cart') }}`, `{{ render('/en/my_page') }}` or `{{ render('/') }}`, or a controller action reference, such as `{{ render(controller('/cart/cart/index')) }}`, made of `/`-separated names of letters, digits and hyphens, with the inline strategy, given by position, by name or spread from a mapping. It renders at most three nested fragments, so a block that renders its own page stops. Absolute and protocol-relative URLs, the `hinclude` and `esi` strategies, the `alt` option, `service::method` references, path segments that start with `_`, such as `/_fragment`, a script name such as `index.php` in `/index.php/_fragment`, and attributes or query parameters starting with `_`, such as `_controller` or `_path`, HTML entities such as `&amp;_path=` included, render `ACCESS RESTRICTED`.
- Methods can only be called on objects of the classes that `getTwigSandboxAllowedMethodClasses()` returns, by default transfer objects. Every public method is allowed, such as `getName()` or `toArray()`, except the ones whose name starts with a prefix of `getTwigSandboxRestrictedMethodPrefixes()`: by default the writers, such as `setName()` and `fromArray()`, so CMS content cannot change data.
- Filters such as `map`, `filter`, `reduce` and `sort`, and the `has some` and `has every` operators, only accept arrow functions, not PHP function names.
- The `app` global is not available to the content. Widget functions still receive it in their context.

The sandbox needs Twig 3.29 or later and throws a `TwigSandboxNotSupportedException` on earlier versions. The method returns `false` by default, so a project keeps the previous behavior until it adds the override. The Spryker Suite ships the override in `src/Pyz/CmsContentWidget/src/Pyz/Yves/CmsContentWidget/CmsContentWidgetConfig.php`. When you add a Twig function or filter to Yves that reads configuration, secrets or files, or that renders other templates, add it to the restricted lists. Never remove the default restricted names.

## Documentation

[Spryker Documentation](https://docs.spryker.com)
