$(document).ready(function () {
	 
 	$(".ts-sidebar-menu li a").each(function () {
 		if ($(this).next().length > 0) {
 			$(this).addClass("parent");
 		};
 	});

 	var menux = $('.ts-sidebar-menu li a.parent');
 	$('<div class="more"><i class="fa fa-angle-down"></i></div>').insertBefore(menux);

 	$('.more').click(function () {
 		$(this).parent('li').toggleClass('open');
 	});

	$('.parent').click(function (e) {
		e.preventDefault();
 		$(this).parent('li').toggleClass('open');
 	});

 	$('.menu-btn').click(function () {
 		$('nav.ts-sidebar').toggleClass('menu-open');
 	});
	 
	$('#zctb').DataTable();
	 
	$("#input-43").fileinput({
		showPreview: false,
		allowedFileExtensions: ["zip", "rar", "gz", "tgz"],
		elErrorContainer: "#errorBlock43"
	});

	// ===== ROOM FULL FEATURE =====
	$(".book-room-btn").click(function(e){

		var capacity = $(this).data("capacity");
		var booked = $(this).data("booked");

		if(booked >= capacity){
			e.preventDefault();
			alert("Room is full. You cannot access this room.");
		}else{
			alert("Room available. Booking successful.");
		}

	});

});