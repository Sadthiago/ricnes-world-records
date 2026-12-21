/* Editor de bloques: botones para pintar texto en dorado, rojo o azul (colores de la marca). */
(function (wp) {
	if (!wp || !wp.richText || !wp.blockEditor) return;
	var el = wp.element.createElement;
	var formats = [
		['ricnes/dorado', 'Texto dorado RICNES', 'gold-text', 'star-filled'],
		['ricnes/rojo', 'Texto rojo Desafío 21', 'red-text', 'heart'],
		['ricnes/azul', 'Texto azul Fundación', 'blue-text', 'flag']
	];
	formats.forEach(function (f) {
		wp.richText.registerFormatType(f[0], {
			title: f[1],
			tagName: 'span',
			className: f[2],
			edit: function (props) {
				return el(wp.blockEditor.RichTextToolbarButton, {
					icon: f[3],
					title: f[1],
					isActive: props.isActive,
					onClick: function () { props.onChange(wp.richText.toggleFormat(props.value, { type: f[0] })); }
				});
			}
		});
	});
})(window.wp);
