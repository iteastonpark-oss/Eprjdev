$(function () {
	// Set up the number formatting.
	$('.getNumber').on('change', function () {
		console.log('Change event.');
		var val = $('.getNumber').val();

	});
	$('.getNumber').number(true, 0);

});
$(function () {
	// Set up the number formatting.
	var val = $('.getNumeric').val();
	$('.getNumeric').on('change', function () {
		console.log('Change event.');
		val = $('.getNumeric').val();
	});
	if (val.split('.').length > 2) {
		$('.getNumeric').number(true, 0);
	} else {
		$('.getNumeric').number(true, 1);

	}
	//val =val.replace(/\.+$/,"");


});
$(function () {
	// Set up the number formatting.
	$('.getInt').on('change', function () {
		console.log('Change event.');
		var val = $('.getNumeric').val();

	});
	$('.getInt').number(true, 0);

});



