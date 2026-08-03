function confirmDelete(e, form) {
	e.preventDefault();
	Swal.fire({
		title: "Ingin Menghapus Data Ini?",
		text: "Data yang sudah terhapus tidak dapat dikembalikan!",
		showCancelButton: true,
		confirmButtonText: "YA",
		cancelButtonText: "TIDAK",
		icon: "warning",
	}).then((result) => {
		if (result.isConfirmed) {
			form.submit();
		} else {
			return false;
		}
	});
}
function confirmEdit(e, form) {
	e.preventDefault();
	Swal.fire({
		title: "Ingin Mengubah Data Ini?",
		showCancelButton: true,
		confirmButtonText: "Ya",
		cancelButtonText: "Tidak",
		icon: "question",
	}).then((result) => {
		if (result.isConfirmed) {
			form.submit();
		} else {
			return false;
		}
	});
}
function saveEdit(e, form) {
	e.preventDefault();
	Swal.fire({
		title: "Konfirmasi Edit?",
		showCancelButton: true,
		confirmButtonText: "Ya",
		cancelButtonText: "Tidak",
		icon: "question",
	}).then((result) => {
		if (result.isConfirmed) {
			$("input").prop("disabled", false);
			$("select").removeAttr("disabled");
			form.submit();
		} else {
			return false;
		}
	});
}
function cancelEdit(e, a) {
	e.preventDefault();
	// alert(a);
	if (parseInt(a) > 0) {
		Swal.fire({
			title: "Batalkan Edit?",
			showCancelButton: true,
			confirmButtonText: "Ya",
			cancelButtonText: "Tidak",
			icon: "question",
		}).then((result) => {
			if (result.isConfirmed) {
				history.back();
			} else {
				return false;
			}
		});
	} else {
		history.back();
	}
}
function confirmApprove(e, form) {
	e.preventDefault();
	Swal.fire({
		title: "Setujui Order Ini?",
		showCancelButton: true,
		confirmButtonText: "Ya",
		cancelButtonText: "Tidak",
		icon: "question",
	}).then((result) => {
		if (result.isConfirmed) {
			form.submit();
		} else {
			return false;
		}
	});
}
function confirmCancel(e, form) {
	e.preventDefault();
	Swal.fire({
		title: "Batalkan Persetujuan?",
		showCancelButton: true,
		confirmButtonText: "Ya",
		cancelButtonText: "Tidak",
		icon: "question",
	}).then((result) => {
		if (result.isConfirmed) {
			form.submit();
		} else {
			return false;
		}
	});
}
function cancelOrder(e, form) {
	e.preventDefault();
	Swal.fire({
		title: "Reject Order?",
		showCancelButton: true,
		confirmButtonText: "Ya",
		cancelButtonText: "Tidak",
		icon: "question",
	}).then((result) => {
		if (result.isConfirmed) {
			form.submit();
		} else {
			return false;
		}
	});
}
function confirmInsert(e, form) {
	e.preventDefault();
	Swal.fire({
		title: "Konfirmasi Penambahan Data?",
		showCancelButton: true,
		confirmButtonText: "Ya",
		cancelButtonText: "Tidak",
		icon: "question",
	}).then((result) => {
		if (result.isConfirmed) {
			form.submit();
		} else {
			return false;
		}
	});
}
function confirmInsertJQ(form) {
	// e.preventDefault();
	Swal.fire({
		title: "Konfirmasi Penambahan Data?",
		showCancelButton: true,
		confirmButtonText: "Ya",
		cancelButtonText: "Tidak",
		icon: "question",
	}).then((result) => {
		if (result.isConfirmed) {
			form.submit();
		} else {
			return false;
		}
	});
}

function confirmValidate(form) {
	// e.preventDefault();
	Swal.fire({
		title: "Validasi gagal: Duplicate Order TID yang sama.",
		showCancelButton: true,
		confirmButtonText: "Ya",
		cancelButtonText: "Tidak",
		icon: "question",
	}).then((result) => {
		if (result.isConfirmed) {
			form.submit();
		} else {
			return false;
		}
	});
}
