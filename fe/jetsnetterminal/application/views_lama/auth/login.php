<link href="<?= base_url('assets/'); ?>vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
<title>JetsNet</title>

<script src="https://www.google.com/recaptcha/api.js"></script>


<style>
	.center {
		margin: auto;
		padding: 10px;
	}


	.middle {
		margin: 0;
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
		background-color: white;
	}

	.middle-top {
		margin: 0;
		position: absolute;
		top: 25%;
		left: 50%;
		transform: translate(-50%, -50%);
		/* background-color: white; */
	}

	.btn {
		background-color: #0f7a85;
		/* Green */
		border: none;
		color: white;
		text-align: center;
		text-decoration: none;
		display: inline-block;
		font-size: 12px;
	}


	.btn:hover {
		background-color: #0f7a85;
		/* Green */
		border: none;
		color: white;
		text-align: center;
		text-decoration: none;
		display: inline-block;
		font-size: 12px;
	}
</style>


<!DOCTYPE html>

<?= $this->session->flashdata('message'); ?>

<body style='background-image: linear-gradient(#e3e3e3, #459984);'>








	<div style='background-color:#a48cf5;width:100%;height:100%;' class='center'>
		<div class='middle-top'>
			<table>
				<tr>
					<td>
						<img src='assets/img/cash360.png' style='width:100px'>
					</td>
					<td>
						<img src='assets/img/jetsbalance.png' style='width:220px;padding-left:0.7em'><br>
					</td>
				</tr>
			</table>
		</div>
		<div class='middle' style='width:400px;height:400px'>
			<form id='login-form' action=<?= base_url('Auth/LoginValidation2') ?> method='post'>

				<table style='width:100%;'>
					<tr>
						<td style='background-image: linear-gradient(to right, #139b78, #b9e743 , #139b78);height:3px'>

						</td>
					</tr>
					<tr>

						<td style='background-color:#2e4150;height:100px;width:400px;color:white'>
							<center>
								<h3 style='color:white'> Jets Net </h3>
							</center>
						</td>
					</tr>
					<tr>
						<td style='padding:4em 4em 1em 4em;font-family:tahoma;font-size:12px'>
							<b>Username:</b><br>
							<input type='text' name='username' style='width:100%'>
						</td>
					</tr>
					<tr>
						<td style='padding:0 4em 0 4em;font-family:tahoma;font-size:12px'>
							<b>Password:</b><br>
							<input type='password' name='password' style='width:100%'>
						</td>
					</tr>
					<tr>
						<td style='padding:1em 4em 0 4em;font-family:tahoma;font-size:12px'>


							<!-- <button class="g-recaptcha" 
				data-sitekey="6LdeLvEpAAAAAP3T-0I--p8gcYCFb7JH9pJFVboA" 
				data-callback='onSubmit' 
				data-action='submit'>Submit</button> -->
							<input type='submit'></submit>


						</td>
					</tr>

			</form>

			<table>
		</div>

	</div>



	<!-- Load Bootstrap JS bundle-->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
		crossorigin="anonymous"></script>
	<!-- Load global scripts-->
	<script type="module" src="assets/js/material.js"></script>
	<script src="assets/js/scripts.js"></script>
</body>

</html>











<script src="<?= base_url('assets/'); ?>js/jquery-3.3.1.min.js"></script>
<script type="text/javascript">
	$("body").on('click', '.toggle-password', function () {
		$(this).toggleClass('fa-eye fa-eye-slash');
		var input = $("#pass");
		if (input.attr('type') === 'password') {
			input.attr('type', 'text');
		}
		else {
			input.attr('type', 'password');
		}
	});
</script>

<script>
	function load() {
		var a = document.getElementsByName("username")[0].value;
		var b = document.getElementsByName("password")[0].value;

		if (a !== '' && b !== '') {
			$(".pr").fadeIn("slow");
		}
		//alert("ok");
	}
</script>






<script>
	function onSubmit(token) {
		document.getElementById("login-form").submit();
	}
</script>
