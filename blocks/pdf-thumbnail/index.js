(function (wp) {
    const el = wp.element.createElement;
    const __ = wp.i18n.__;
    const registerBlockType = wp.blocks.registerBlockType;
    const InspectorControls = wp.blockEditor.InspectorControls;
    const useBlockProps = wp.blockEditor.useBlockProps;
    const MediaUpload = wp.blockEditor.MediaUpload;
    const MediaUploadCheck = wp.blockEditor.MediaUploadCheck;
    const PanelBody = wp.components.PanelBody;
    const Button = wp.components.Button;
    const TextControl = wp.components.TextControl;
    const SelectControl = wp.components.SelectControl;
    const ToggleControl = wp.components.ToggleControl;
    const Notice = wp.components.Notice;
    const RangeControl = wp.components.RangeControl;
    const ServerSideRender = wp.serverSideRender;

    function sanitizeIds(value) {
        const ids = Array.isArray(value) ? value : [];
        return ids
            .map(function (id) { return parseInt(id, 10); })
            .filter(function (id) { return !isNaN(id) && id > 0; })
            .filter(function (id, index, arr) { return arr.indexOf(id) === index; });
    }

    function getSelectedIds(attributes) {
        const ids = sanitizeIds(attributes.ids);
        if (ids.length) {
            return ids;
        }
        return attributes.id ? [parseInt(attributes.id, 10)] : [];
    }

    registerBlockType('pdf-thumbnail-inserter/pdf-thumbnail', {
        edit: function (props) {
            const attributes = props.attributes;
            const setAttributes = props.setAttributes;
            const selectedIds = getSelectedIds(attributes);
            const hasPdf = selectedIds.length > 0;
            const isSingle = selectedIds.length === 1;
            const previewRef = wp.element.useRef(null);
            const [previewError, setPreviewError] = wp.element.useState(false);
            const blockProps = useBlockProps({ className: 'pti-block-editor-wrap', ref: previewRef });
            wp.element.useEffect(function () {
                let cancelled = false;
                let disconnect;
                const rendererUrl = window.pdfThumbnailBlock && window.pdfThumbnailBlock.previewRendererUrl;
                if (!rendererUrl) return;
                import(rendererUrl).then(function (renderer) {
                    if (!cancelled && previewRef.current) disconnect = renderer.watchPreviewRendering(previewRef.current);
                }).catch(function () {
                    if (!cancelled) setPreviewError(true);
                });
                return function () {
                    cancelled = true;
                    if (disconnect) disconnect();
                };
            }, []);

            function setBoolAttr(key, value) {
                setAttributes({ [key]: value ? 'yes' : 'no' });
            }

            function onSelectPdf(media) {
                const items = Array.isArray(media) ? media : [media];
                const ids = sanitizeIds(items.map(function (item) {
                    return item && item.id ? item.id : 0;
                }));

                setAttributes({
                    ids: ids,
                    id: ids[0] || 0,
                    title: ids.length === 1 && items[0] && items[0].title ? (attributes.title || items[0].title) : ''
                });
            }

            function removePdf() {
                setAttributes({ id: 0, ids: [], title: '', thumbnail: '', url: '' });
            }

            const inspector = el(
                InspectorControls,
                {},
                el(
                    PanelBody,
                    { title: __('PDF settings', 'svedgfosa-pdf-thumbnail-inserter-featured-images'), initialOpen: true },
                    el(MediaUploadCheck, {},
                        el(MediaUpload, {
                            onSelect: onSelectPdf,
                            allowedTypes: ['application/pdf'],
                            multiple: true,
                            gallery: false,
                            value: selectedIds,
                            render: function (obj) {
                                return el(Button, { variant: 'secondary', onClick: obj.open }, hasPdf ? __('Replace PDFs', 'svedgfosa-pdf-thumbnail-inserter-featured-images') : __('Select PDFs', 'svedgfosa-pdf-thumbnail-inserter-featured-images'));
                            }
                        })
                    ),
                    hasPdf ? el(Button, { isDestructive: true, variant: 'link', onClick: removePdf }, __('Remove selection', 'svedgfosa-pdf-thumbnail-inserter-featured-images')) : null,
                    el(RangeControl, {
                        label: __('Widescreen columns', 'svedgfosa-pdf-thumbnail-inserter-featured-images'),
                        value: attributes.columns_widescreen || attributes.columns_desktop || 3,
                        min: 1,
                        max: 6,
                        onChange: function (value) { setAttributes({ columns_widescreen: value || attributes.columns_desktop || 3 }); }
                    }),
                    el(RangeControl, {
                        label: __('Desktop columns', 'svedgfosa-pdf-thumbnail-inserter-featured-images'),
                        value: attributes.columns_desktop || 3,
                        min: 1,
                        max: 6,
                        onChange: function (value) { setAttributes({ columns_desktop: value || 3 }); }
                    }),
                    el(RangeControl, {
                        label: __('Tablet columns', 'svedgfosa-pdf-thumbnail-inserter-featured-images'),
                        value: attributes.columns_laptop || 2,
                        min: 1,
                        max: 6,
                        onChange: function (value) { setAttributes({ columns_laptop: value || 2 }); }
                    }),
                    el(RangeControl, {
                        label: __('Mobile columns', 'svedgfosa-pdf-thumbnail-inserter-featured-images'),
                        value: attributes.columns_mobile || 1,
                        min: 1,
                        max: 6,
                        onChange: function (value) { setAttributes({ columns_mobile: value || 1 }); }
                    }),
                    el(SelectControl, {
                        label: __('Image size', 'svedgfosa-pdf-thumbnail-inserter-featured-images'),
                        value: attributes.size || 'medium',
                        options: [
                            { label: __('Thumbnail', 'svedgfosa-pdf-thumbnail-inserter-featured-images'), value: 'thumbnail' },
                            { label: __('Medium', 'svedgfosa-pdf-thumbnail-inserter-featured-images'), value: 'medium' },
                            { label: __('Large', 'svedgfosa-pdf-thumbnail-inserter-featured-images'), value: 'large' },
                            { label: __('Full', 'svedgfosa-pdf-thumbnail-inserter-featured-images'), value: 'full' }
                        ],
                        onChange: function (value) { setAttributes({ size: value }); }
                    }),
                    el(SelectControl, {
                        label: __('Link target', 'svedgfosa-pdf-thumbnail-inserter-featured-images'),
                        value: attributes.link_to || 'file',
                        options: [
                            { label: __('PDF file', 'svedgfosa-pdf-thumbnail-inserter-featured-images'), value: 'file' },
                            { label: __('Attachment page', 'svedgfosa-pdf-thumbnail-inserter-featured-images'), value: 'attachment' },
                            { label: __('Custom URL', 'svedgfosa-pdf-thumbnail-inserter-featured-images'), value: 'custom' },
                            { label: __('No link', 'svedgfosa-pdf-thumbnail-inserter-featured-images'), value: 'none' }
                        ],
                        onChange: function (value) { setAttributes({ link_to: value }); }
                    }),
                    isSingle && attributes.link_to === 'custom' ? el(TextControl, {
                        label: __('Custom URL', 'svedgfosa-pdf-thumbnail-inserter-featured-images'),
                        value: attributes.url || '',
                        onChange: function (value) { setAttributes({ url: value }); }
                    }) : null,
                    isSingle ? el(TextControl, {
                        label: __('Override title', 'svedgfosa-pdf-thumbnail-inserter-featured-images'),
                        value: attributes.title || '',
                        onChange: function (value) { setAttributes({ title: value }); }
                    }) : null,
                    !isSingle && hasPdf ? el(Notice, { status: 'warning', isDismissible: false }, __('Title, custom URL, and custom thumbnail overrides apply only when a single PDF is selected.', 'svedgfosa-pdf-thumbnail-inserter-featured-images')) : null,
                    el(TextControl, {
                        label: __('Override button text', 'svedgfosa-pdf-thumbnail-inserter-featured-images'),
                        value: attributes.button_text || '',
                        onChange: function (value) { setAttributes({ button_text: value }); }
                    }),
                    el(ToggleControl, {
                        label: __('Show title', 'svedgfosa-pdf-thumbnail-inserter-featured-images'),
                        checked: (attributes.show_title || 'yes') === 'yes',
                        onChange: function (value) { setBoolAttr('show_title', value); }
                    }),
                    el(ToggleControl, {
                        label: __('Show button', 'svedgfosa-pdf-thumbnail-inserter-featured-images'),
                        checked: (attributes.show_button || 'yes') === 'yes',
                        onChange: function (value) { setBoolAttr('show_button', value); }
                    }),
                    el(ToggleControl, {
                        label: __('Open in new tab', 'svedgfosa-pdf-thumbnail-inserter-featured-images'),
                        checked: (attributes.new_tab || 'yes') === 'yes',
                        onChange: function (value) { setBoolAttr('new_tab', value); }
                    })
                )
            );

            if (!hasPdf) {
                return el(
                    'div',
                    blockProps,
                    inspector,
                    el('div', { className: 'pti-block-placeholder' },
                        el('p', {}, __('Choose one or more PDFs and the block will render them in a responsive grid.', 'svedgfosa-pdf-thumbnail-inserter-featured-images')),
                        el(MediaUploadCheck, {},
                            el(MediaUpload, {
                                onSelect: onSelectPdf,
                                allowedTypes: ['application/pdf'],
                                multiple: true,
                                gallery: false,
                                render: function (obj) {
                                    return el(Button, { variant: 'primary', onClick: obj.open }, __('Select PDFs', 'svedgfosa-pdf-thumbnail-inserter-featured-images'));
                                }
                            })
                        )
                    )
                );
            }

            return el(
                'div',
                blockProps,
                inspector,
                previewError ? el(Notice, { status: 'error', isDismissible: false }, __('PDF preview could not be loaded.', 'svedgfosa-pdf-thumbnail-inserter-featured-images')) : null,
                el(Notice, { status: 'info', isDismissible: false }, __('This block renders dynamically on the server and uses the generated or existing PDF previews. Click the block border to select it; preview links are disabled inside the editor.', 'svedgfosa-pdf-thumbnail-inserter-featured-images')),
                el('div', {
                    className: 'pti-block-editor-preview',
                    'aria-hidden': 'true',
                    // Native inert also prevents keyboard activation; pointer-events
                    // alone leaves the preview's hidden links in the tab order.
                    ref: function (node) { if (node) node.setAttribute('inert', ''); }
                },
                    el(ServerSideRender, {
                        block: 'pdf-thumbnail-inserter/pdf-thumbnail',
                        attributes: attributes
                    })
                )
            );
        },
        save: function () {
            return null;
        }
    });

    // Inserter defaults apply only when creating a block. Keep the schema defaults
    // unchanged so loading an older block never rewrites its saved choices.
    wp.blocks.registerBlockVariation('pdf-thumbnail-inserter/pdf-thumbnail', {
        name: 'site-column-defaults',
        isDefault: true,
        scope: ['inserter'],
        attributes: Object.assign({},
            (window.pdfThumbnailBlock && window.pdfThumbnailBlock.columns) || {
                columns_widescreen: 4, columns_desktop: 3, columns_laptop: 2, columns_mobile: 1
            },
            (window.pdfThumbnailBlock && window.pdfThumbnailBlock.defaults) || {}
        )
    });
}(window.wp));
