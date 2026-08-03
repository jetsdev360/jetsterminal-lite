var a = [];
var isedit = undefined;
var orders = [];
function seta(st) {
	a = st
}
function setedit(ed) {
	isedit = ed;
	// alert(isedit);
}
function setorders(ord) {
	orders = ord;
}
function onccy(num) {
	opt = "";
	var tip = [];
	if ($("#ccy" + num).val() == "IDR")
		tip = Object.keys(a.IDR).map((key) => [key, a.IDR[key]]);
	else
		tip = Object.keys(a.USD).map((key) => [key, a.USD[key]]);

	tip.forEach(den => {
		var sel = "";
		if (isedit !== undefined) {
			if (detailRow <= orders.length) {

				if (den[0] == orders[detailRow - 1].type) {
					sel = "selected";
				}
			}
		}
		var text = "";
		if(den[0] == "Notes"){
			text = "LEMBAR";
		}else{
			text = "KOIN";
		}
		opt += "<option value='" + den[0] + "' " + sel + ">" + text + "</option>";
	});
	$("#type" + num).html(opt);
	ontype(num);
	calculatenom(num);
}
var opt = "";
var emisi = "";
var types = [];
function ontype(num) {
	opt = "";
	var denom = [];
	if ($("#ccy" + num).val() == "IDR")
		denom = Object.keys(a.IDR).map((key) => [key, a.IDR[key]]);
	else
		denom = Object.keys(a.USD).map((key) => [key, a.USD[key]]);

	denom.forEach(type => {
		if (type[0] == $("#type" + num).val())
			types = Object.keys(type[1]).map((key) => [key, type[1][key]]);
	});
	types.reverse();
	types.forEach(em => {
		var sel = "";
		if (isedit !== undefined) {
			if (detailRow <= orders.length) {
				if (parseInt(em[0]) == parseInt(orders[detailRow - 1].denom) && detailRow <= orders.length) {
					sel = "selected";
				}
			}
		}
		var d = numberWithDot(em[0]);
		opt += "<option value='" + d + "' " + sel + ">" + d + "</option>";
	});
	$("#denom" + num).html(opt);
	if (detailRow > 1) {
		// alert("a");
		for (let index = detailRow; index > 1; index--) {
			// console.log('index', index);
			// console.log('object :>> ', $("#denom" + (index - 1)));
			if($("#denom" + (index - 1)).val() === undefined)
				continue;
			var denbefore = $("#denom" + (index - 1)).val().replaceAll(".", "");
			var tipebef = $("#type" + (index - 1)).val()
			$("#denom" + num + " option").each(function () {
				var isInvault = false;
				var dento = $(this).val().replaceAll(".", "");
				var tipeto = $("#type" + num).val();
				// console.log("dento=" + dento);
				// console.log("denbef=" + denbefore);

				if (denbefore == dento && tipebef == tipeto) {
					isInvault = true;
				}

				if (isInvault) {
					$(this).remove();
				}
			});
		}
		if($('#type1').val() == $('#type'+num).val())
			$('#denom1 option[value="'+$("#denom" + num).val()+'"]').remove();
	}
	
	ondenom(num);
}
function ondenom(num) {
	// alert($("#denom" + num).val());
	if($("#denom" + num).val() == null && $("#type"+num).val() == "Notes"){
		$("#type"+num).val("Coin").change();
		// ontype();
		// $("#type"+num).val("Coin");
	} else if($("#denom" + num).val() == null && $("#type"+num).val() == "Coin"){
		$("#ccy"+num).val("USD").change();
		$("#type"+num).val("Notes").change();
	}
	else{

		opt = "";
		var denom = [];
		if ($("#ccy" + num).val() == "IDR")
			denom = Object.keys(a.IDR).map((key) => [key, a.IDR[key]]);
		else
			denom = Object.keys(a.USD).map((key) => [key, a.USD[key]]);
	
		types.forEach(den => {
			if (den[0] == $("#denom" + num).val().replace(".", ""))
				emisi = Object.keys(den[1]).map((key) => [key, den[1][key]]);
		});
		emisi.forEach(em => {
			var sel = "";
			if (isedit !== undefined) {
				if (detailRow <= orders.length) {
					if (parseInt(em[0]) == parseInt(orders[detailRow - 1].emisi) && detailRow <= orders.length) {
						sel = "selected";
					}
				}
			}
			opt += "<option value='" + em[0] + "' " + sel + ">" + em[0] + "</option>";
		});
		$("#emisi" + num).html(opt);
	
	
		if ($("#type" + num).val() == "Coin") {
			$("#lembar-text" + num).html("<b>KOIN</b>");
		} else {
			$("#lembar-text" + num).html("<b>LEMBAR</b>");
		}
		if (detailRow <= orders.length && $("#lembar" + num).val() == "")
			$("#lembar" + num).val(parseInt(orders[detailRow - 1].lembar));
		calculatenom(num);
	}

}
function calculatenom(num) {
	var lem = $("#lembar" + num).val();
	if (lem != "") {
		var den = $('#denom' + num).val().replace(".", "");
		var nominal = lem * den;
		$('#nominal' + num).val(numberWithDot(nominal));
	}
}
function calculatenom(num) {
	var lem = $("#lembar" + num).val();
	if (lem != "") {
		var den = $('#denom' + num).val().replace(".", "");
		var nominal = lem * den;
		$('#nominal' + num).val(numberWithDot(nominal));
		if (isedit != 1 && isedit !== undefined && isedit != 2) {

			$('input').prop('disabled', true);
			$('select').attr('disabled', true);
			$('#addrow').remove();
			$('#delete'+num).remove();
		}
		if(isedit == 2){
			$('input').prop('readonly', true);
			$('select').attr('disabled', true);
			$('[id^=lembar]').each(function () {
				$(this).prop('readonly', false);
			});
			$('#addrow').remove();
			$('#delete'+num).remove();
		}
		console.log('isedit :>> ', isedit);
	}
	var nomsettotal = 0;
	$('[id^=nominal]').each(function () {
		// alert("a");
		var nom = $(this).val().replaceAll(".", "");
		nomsettotal += isNaN(parseInt(nom)) ? 0 : parseInt(nom);
	});
	$('#total_order').val(numberWithDot(nomsettotal));

}
function numberWithDot(x) {
	return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
function generateSwal(msg){
	Swal.fire({
		title: msg,
		html: "",
		timer: 1500,
		timerProgressBar: true,
		didOpen: () => {
		  Swal.showLoading();
		  const timer = Swal.getPopup().querySelector("b");
		  timerInterval = setInterval(() => {
			timer.textContent = `${Swal.getTimerLeft()}`;
		  }, 100);
		},
		willClose: () => {
		  clearInterval(timerInterval);
		}
	  }).then((result) => {
		/* Read more about handling dismissals below */
		if (result.dismiss === Swal.DismissReason.timer) {
		}
	  });
}

