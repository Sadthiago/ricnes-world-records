/* Selector de imagen para los campos de las fichas. */
jQuery(function ($) {
	$(document).on('click', '.ricnes-pick', function (e) {
		e.preventDefault();
		var box = $(this).closest('.ricnes-img');
		var frame = wp.media({ title: 'Elegir imagen', button: { text: 'Usar esta imagen' }, library: { type: 'image' }, multiple: false });
		frame.on('select', function () {
			var a = frame.state().get('selection').first().toJSON();
			var url = (a.sizes && a.sizes.thumbnail) ? a.sizes.thumbnail.url : a.url;
			box.find('input').val(a.id);
			box.find('img').attr('src', url).show();
		});
		frame.open();
	});
	$(document).on('click', '.ricnes-clear', function (e) {
		e.preventDefault();
		var box = $(this).closest('.ricnes-img');
		box.find('input').val('');
		box.find('img').attr('src', '').hide();
	});
});
