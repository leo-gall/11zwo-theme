(function () {
	var el = wp.element.createElement;
	var ServerSideRender = window.elfzwoBlocks.ServerSideRender;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;

	wp.blocks.registerBlockType('elfzwo/kontakt', {
		edit: function (props) {
			var a = props.attributes;
			function feld(Control, key, label, extra) {
				return el(Control, Object.assign({ label: label, value: a[key], onChange: function (v) { var o = {}; o[key] = v; props.setAttributes(o); } }, extra || {}));
			}
			return el(
				'div', {},
				el(
					InspectorControls,
					{},
					el(
						PanelBody,
						{ title: 'Inhalt' },
						feld(TextControl, 'title', 'Überschrift'),
						feld(TextareaControl, 'text', 'Text', { rows: 3 }),
						feld(TextControl, 'email', 'E-Mail-Adresse', { type: 'email' }),
						feld(TextControl, 'telefon', 'Telefon')
					)
				),
				el(ServerSideRender, { block: 'elfzwo/kontakt', attributes: a })
			);
		},
		save: function () {
			return null;
		},
	});
})();
