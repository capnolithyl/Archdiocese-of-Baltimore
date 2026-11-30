/**
 * Add block-level section heading fields to the native Accordion.
 * Server-registered attributes are saved in the block comment, not extra HTML.
 */
const { createElement: el, Fragment } = wp.element;
const { InspectorControls } = wp.blockEditor;
const { PanelBody, TextControl, SelectControl } = wp.components;
const { __ } = wp.i18n;

wp.hooks.addFilter('editor.BlockEdit', 'baltimore/accordion-section', (BlockEdit) => {
	return function BaltimoreAccordionEdit(props) {
		if (props.name !== 'core/accordion') return el(BlockEdit, props);
		const { attributes, setAttributes, isSelected } = props;
		const eyebrow = attributes.baltEyebrow || '';
		const heading = attributes.baltHeading || '';
		const alignment = attributes.baltHeadingAlignment || 'default';
		const header = eyebrow.trim() || heading.trim()
			? el('header', { className: 'balt-accordion-section__header m-0 mb-12' + (alignment === 'left' ? ' balt-accordion-section__header--left text-left' : ' text-center') },
				eyebrow.trim() && el('p', { className: 'balt-accordion-section__eyebrow m-0 font-body text-sm font-bold leading-5 tracking-[3px] uppercase text-tertiary' }, eyebrow),
				heading.trim() && el('h2', { className: 'balt-accordion-section__heading m-0 font-heading text-[clamp(2rem,3vw,2.5rem)] font-extrabold leading-[1.5] text-foreground text-balance' }, heading))
			: null;
		return el(Fragment, null,
			isSelected && el(InspectorControls, null,
				el(PanelBody, { title: __('Section Heading', 'baltimore'), initialOpen: true },
					el(TextControl, {
						label: __('Eyebrow', 'baltimore'), value: eyebrow,
						onChange: (value) => setAttributes({ baltEyebrow: value }),
						help: __('Optional small line above the heading.', 'baltimore'),
					}),
					el(TextControl, {
						label: __('Heading', 'baltimore'), value: heading,
						onChange: (value) => setAttributes({ baltHeading: value }),
						help: __('Optional section title, separate from the accordion questions.', 'baltimore'),
					}),
					el(SelectControl, {
						label: __('Heading Alignment', 'baltimore'),
						value: alignment,
						options: [
							{ label: __('Default', 'baltimore'), value: 'default' },
							{ label: __('Left', 'baltimore'), value: 'left' },
							{ label: __('Center', 'baltimore'), value: 'center' },
						],
						onChange: (value) => setAttributes({ baltHeadingAlignment: value }),
					}))),
			el('div', { className: 'balt-accordion-section balt-accordion-section--editor box-border bg-[#f5f3ee] py-[clamp(3rem,5.62vw,6rem)]' },
				el('div', { className: 'balt-accordion-section__inner box-border mx-auto w-full max-w-[900px] px-[clamp(1.25rem,3vw,2.5rem)]' }, header, el(BlockEdit, props)))
		);
	};
});
