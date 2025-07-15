<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta content="width=device-width, initial-scale=1" name="viewport" />
	<title>{{website_setting()->title}}</title>
	<!-- google font -->
	<link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet"
		type="text/css" />
	<!-- icons -->
	<link href="css/font-awesome.min.css" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="{{url('')}}/assets/bundles/iconic/css/material-design-iconic-font.min.css">
	<!-- bootstrap -->
	<link href="{{url('')}}/assets/bundles/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
	<!-- style -->
	<link rel="stylesheet" href="{{url('')}}/assets/css/extra_pages.css">
	<!-- favicon -->
	<link rel="shortcut icon" href="{{url('')}}/assets/img/favicon.ico" />
</head>

<body>
	<div class="limiter">
		<div class="container-login100 page-background">
			<div class="wrap-login100">
                <form method="POST" action="{{ route('login') }}" class="login100-form validate-form">
                @csrf
					<span class="login100-form-logo" style="background-color:#007d9e !important">
                        <!-- <img src="{{url(website_setting()->assets.'/assets/login')}}/images/United_medicity.png" alt="Med Corp Hospital" style="height: 70px; width: auto; margin-top: 5px;"> -->
						<img alt="" src="{{url('')}}/assets/img/hospital.png">
					</span>
					<span class="login100-form-title p-b-34 p-t-27">
						Log in
					</span>
                    <x-auth-session-status class="mb-4" :status="session('status')" style="color:red;" />
                    <x-auth-validation-errors class="mb-4" :errors="$errors" />
					<div class="wrap-input100 validate-input" data-validate="Enter username">
                        <x-input id="txtUserName" class="input100"  type="text" name="email" placeholder="User Name" :value="old('email')" required autofocus />
						<!-- <input class="input100" type="text" name="username" placeholder="Username"> -->
						<span class="focus-input100" data-placeholder="&#xf207;"></span>
					</div>
					<div class="wrap-input100 validate-input" data-validate="Enter password">
                    <x-input id="txtPassword" class="input100" type="password" name="password" placeholder="Password" required autocomplete="current-password" />
						<!-- <input class="input100" type="password" name="pass" placeholder="Password"> -->
						<span class="focus-input100" data-placeholder="&#xf191;"></span>
					</div>
					<!-- <div class="contact100-form-checkbox">
						<input class="input-checkbox100" id="ckb1" type="checkbox" name="remember-me">
						<label class="label-checkbox100" for="ckb1">
							Remember me
						</label>
					</div> -->
					<div class="container-login100-form-btn">
						<button class="login100-form-btn">
							Login
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!-- start js include path -->
	<script src="{{url('')}}/assets/bundles/jquery/jquery.min.js"></script>
	<!-- bootstrap -->
	<script src="{{url('')}}/assets/bundles/bootstrap/js/bootstrap.min.js"></script>
	<script src="{{url('')}}/assets/data/login-data.js"></script>
	<!-- end js include path -->
</body>

</html>