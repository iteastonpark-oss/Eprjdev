$(document).ready(function () {
	$(".satu").select2({});
	$(".banyak").select2({
		theme: "bootstrap"
	});

	$('.tag').select2({
		multiple: true,
		placeholder: ".:: Tag ::.",
		tags: true,
		tokenSeparators: [",", " "],
	});

});

