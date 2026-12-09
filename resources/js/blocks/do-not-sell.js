// Editor side of the Do Not Sell or Share block: the link text is typed in place, PHP renders the link.
(function (wp) {
    const { registerBlockType } = wp.blocks;
    const { createElement: el } = wp.element;
    const { useBlockProps, RichText } = wp.blockEditor;
    const { __ } = wp.i18n;

    registerBlockType('digiconsent/do-not-sell', {
        edit({ attributes, setAttributes }) {
            return el(
                'p',
                useBlockProps(),
                el(RichText, {
                    tagName: 'a',
                    value: attributes.text,
                    onChange: (text) => setAttributes({ text }),
                    placeholder: window.digiconsentBlock?.text || __('Do Not Sell or Share My Personal Information', 'digiconsent'),
                    allowedFormats: [],
                    withoutInteractiveFormatting: true,
                })
            );
        },
        save: () => null,
    });
})(window.wp);
