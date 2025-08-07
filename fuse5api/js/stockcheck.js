$(document).on('click', '.removeProductButton', function() {
	$(this).closest(".productGroup").remove();
});

$(document).ready( function() {
	$(".addProductButton").click(function() {
		$(".template").find(".productGroup").clone().appendTo(".products");
	});
	
    $(".submit").click(function() {
		
		$(".responseCode").html("");
		
		var location = $('.location').val();
		var account = $('.account').val();
		if (location === '' || account === '' || location === 'Location' || account === 'Account Number') {
			alert('Location and account are required');
			return 0;
		}
		
		RequestByProxy(CreateStockCheckServices(location, account));

    });
	
	function CreateStockCheckServices(location, account) {
		var services = [];
		$(".productGroup").each(function (index) {
			var product = $(this).find(".product").val();
			var linecode = $(this).find(".linecode").val();
			
			if (product !== "" && linecode !== "") {
			
				var f5service = new Fuse5Service();
				f5service.SetCall("product/stockcheck");
				f5service.SetIdentifier("line_code", linecode);
				f5service.SetIdentifier("product_number", product);
				f5service.SetIdentifier("location", location);
				f5service.SetIdentifier("account_number", account);
				f5service.SetIdentifier("apitype", "Standalone");
				services.push(f5service.service);
				
			}
		});
		
		return services;
	}

	function RequestByProxy(services) {
		$.ajax({
            url: "fuse5.php",
            method: "POST",
            data: Fuse5Data(services, ""),
            success: function (response) { RequestHandler(response); }
        });
	}
	
	function RequestHandler (response) {
		var linted = jsonlint.parse(response);
		var formatted = JSON.stringify(linted, null, "  ");
		
		$('.responseCode').html(formatted);
	}

});