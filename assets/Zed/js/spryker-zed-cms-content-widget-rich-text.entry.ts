import {
    createCmsContentWidgetFeature,
    readContentWidgetFunctionNames,
} from './modules/rich-text/cms-content-widget.feature';

// Without the registry (a Gui version before RichTextEditorType) there are no rich-text fields to extend; a field
// that needs a missing registry is reported by the Gui field initialization.
window.SprykerRichTextEditor?.registerFeature(
    'cms',
    createCmsContentWidgetFeature(readContentWidgetFunctionNames(window)),
);
