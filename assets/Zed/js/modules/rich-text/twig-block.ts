import type { AnyExtension, CommandProps } from '@tiptap/core';
import type { EditorState, Transaction } from '@tiptap/pm/state';
import type { TiptapApi } from '@zed/gui/js/modules/libs/rich-text-editor/types';

declare module '@tiptap/core' {
    interface Commands<ReturnType> {
        twigBlock: {
            /** Inserts `{{ functionName(['identifier']) }}` at the cursor, as the Summernote "content widget" button did. */
            insertContentWidget: (functionName: string) => ReturnType;
        };
    }
}

const TWIG_BLOCK_NODE_NAME = 'twigBlock';

// Summernote's ContentGui turned any paragraph containing a Twig expression into a <div> (content-item-editor.js,
// onChangeHandler), since a content widget renders block markup that is invalid inside <p>.
const TWIG_EXPRESSION = /\{\{[\s\S]*?\}\}/;
// Above the paragraph rule (default 50) and below content-item/video wrappers that match specific children.
const PRIORITY = 55;
const INLINE_TAGS = new Set([
    'A',
    'B',
    'BR',
    'CODE',
    'EM',
    'FONT',
    'I',
    'IMG',
    'S',
    'SPAN',
    'STRIKE',
    'STRONG',
    'SUB',
    'SUP',
    'U',
]);

const isInlineOnly = (element: Element): boolean =>
    [...element.querySelectorAll('*')].every((descendant) => INLINE_TAGS.has(descendant.tagName));

const padIfNeeded = (state: EditorState, text: string): string => {
    const { from, to } = state.selection;
    const before = state.doc.textBetween(Math.max(0, from - 1), from);
    const after = state.doc.textBetween(to, Math.min(state.doc.content.size, to + 1));

    return `${before !== '' && !/\s/.test(before) ? ' ' : ''}${text}${after !== '' && !/\s/.test(after) ? ' ' : ''}`;
};

// Top level only: a paragraph that must stay one (the first child of a list item) keeps its type.
const convertTwigParagraphs = (state: EditorState): Transaction | null => {
    const paragraph = state.schema.nodes.paragraph;
    const twigBlock = state.schema.nodes[TWIG_BLOCK_NODE_NAME];
    let transaction: Transaction | null = null;

    state.doc.forEach((node, offset) => {
        if (node.type === paragraph && TWIG_EXPRESSION.test(node.textContent)) {
            transaction ??= state.tr;
            transaction.setNodeMarkup(offset, twigBlock);
        }
    });

    return transaction;
};

/** A paragraph that renders as <div> because it holds a Twig expression, and the conversion that creates it. */
export const createTwigBlockExtensions = ({ Node, Extension, Plugin, PluginKey }: TiptapApi): AnyExtension[] => [
    Node.create({
        name: TWIG_BLOCK_NODE_NAME,
        group: 'block',
        content: 'inline*',

        parseHTML() {
            return [
                {
                    tag: 'div',
                    priority: PRIORITY,
                    // An attribute would be lost; such a div is left to the content guard.
                    getAttrs: (element: HTMLElement) =>
                        element.attributes.length === 0 &&
                        TWIG_EXPRESSION.test(element.textContent ?? '') &&
                        isInlineOnly(element)
                            ? null
                            : false,
                },
            ];
        },

        renderHTML() {
            return ['div', 0];
        },

        addCommands() {
            return {
                insertContentWidget:
                    (functionName: string) =>
                    ({ state, commands }: CommandProps): boolean =>
                        commands.insertContent(padIfNeeded(state, `{{ ${functionName}(['identifier']) }}`)),
            };
        },
    }),
    Extension.create({
        name: 'twigBlockConversion',

        addProseMirrorPlugins() {
            return [
                new Plugin({
                    key: new PluginKey('twigBlockConversion'),
                    appendTransaction: (transactions, oldState, newState) =>
                        transactions.some((transaction) => transaction.docChanged)
                            ? convertTwigParagraphs(newState)
                            : null,
                }),
            ];
        },
    }),
];
