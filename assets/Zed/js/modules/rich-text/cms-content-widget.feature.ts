import type { IconShape } from '@zed/gui/js/modules/libs/rich-text-editor/toolbar/icons';
import type { RichTextEditorFeature } from '@zed/gui/js/modules/libs/rich-text-editor/types';
import { createTwigBlockExtensions } from './twig-block';

// A puzzle piece, drawn in the 24 × 24 grid and stroke weight of the Gui editor's toolbar icons.
const ICON_CONTENT_WIDGET: IconShape = {
    stroke: ['M5 7h4a2 2 0 1 1 4 0h4v4a2 2 0 1 1 0 4v4H5z'],
};

/**
 * The "content widget" menu of the CMS glossary editors. `functionNames` are the CMS content widget Twig
 * functions (Assets/index.twig); without any, only the Twig block node is registered, which keeps stored
 * `<div>{{ … }}</div>` content intact.
 */
export const createCmsContentWidgetFeature = (functionNames: readonly string[]): RichTextEditorFeature => ({
    name: 'cms-content-widget',
    order: 20,
    extensions: (tiptap) => createTwigBlockExtensions(tiptap),
    toolbarItems: (context) =>
        functionNames.length === 0
            ? []
            : [
                  {
                      id: 'cms-content-widget',
                      label: context.label('cmsContentWidget', 'Content widget'),
                      iconShape: ICON_CONTENT_WIDGET,
                      kind: 'menu',
                      menuItems: functionNames.map((functionName) => ({ value: functionName, label: functionName })),
                      run: (editor, value) => {
                          if (value) {
                              editor.chain().focus().insertContentWidget(value).run();
                          }
                      },
                  },
              ],
});

/** Reads the function names rendered by Assets/index.twig; anything else yields an empty list. */
export const readContentWidgetFunctionNames = (source: Window): string[] => {
    const configuration = (
        source as unknown as { editorConfiguration?: { cmsContentWidgetConfigData?: { dropdownItems?: unknown } } }
    ).editorConfiguration?.cmsContentWidgetConfigData?.dropdownItems;

    return Array.isArray(configuration) ? configuration.filter((name): name is string => typeof name === 'string') : [];
};
