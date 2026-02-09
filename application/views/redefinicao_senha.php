<!DOCTYPE html>
<html lang="pt-BR">
<head>
	<meta charset="utf-8">

	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="">
	<meta name="author" content="ThemeBucket">
	<link rel="shortcut icon" href="<?= base_url("assets/images/favipn.ico") ?>">

	<title>Rhsuite - Ferramentas Para RH</title>

	<!--Core CSS -->
	<link rel="stylesheet" href="<?= base_url('assets/bs3/css/bootstrap.min.css') ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-reset.css') ?>">
	<link rel="stylesheet" href="<?= base_url('assets/font-awesome/css/font-awesome.css') ?>">

	<!-- Custom styles for this template -->
	<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/style-responsive.css') ?>">

	<!--Core js-->
	<script src="<?= base_url('assets/js/jquery.js') ?>"></script>
	<script src="<?= base_url('assets/bs3/js/bootstrap.min.js') ?>"></script>
	<!-- Just for debugging purposes. Don't actually copy this line! -->
	<!--[if lt IE 9]>
    <script src="<?= base_url('assets/js/ie8-responsive-file-warning.js') ?>"></script>
    <![endif]-->
	<!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
	<!--[if lt IE 9]>
	<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
	<script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
	<![endif]-->

	<?php if (!empty($imagem_fundo)): ?>
		<style>
			.login-page {
				background-image: url(<?= '../imagens/usuarios/' . $imagem_fundo ?>);
			}
		</style>
	<?php endif; ?>

	<style>
		.background-video {
			position: fixed;
			right: 0;
			bottom: 0;
			min-width: 100%;
			min-height: 100%;
			width: auto;
			height: auto;
			z-index: -1000;
			background: url(<?= '../imagens/usuarios/' . $imagem_fundo ?>) no-repeat;
			background-size: cover;
		}

		.login-page form a.btn {
			padding: 9px 6px !important;
			height: auto !important;
			font-size: 16px;
		}
	</style>
</head>

<body class="login-page">

<video autoplay loop poster="<?= base_url('imagens/usuarios/' . $imagem_fundo) ?>" class="background-video">
	<source src="<?= base_url('videos/usuarios/' . $video_fundo) ?>" type="video/mp4">
</video>

<div id="cookie" class="text-danger text-center" style="background-color: #ffe; display: none;">
	Este site usa cookies! Habilite o uso de cookies em seu navegador para o correto funcionamento do site.
</div>
<div class="container">
	<?php
	if ($logoempresa) {
		$logo = base_url('imagens/usuarios/' . $logo);
		$hr = '<hr style="margin-top:10px; margin-bottom:10px;"/>';
	} else {
		$logo = base_url('assets/img/logorhsuite3.png');
		$cabecalho = '';
		$hr = '';
	}
	?>
	<div style="width: 100%; max-width: 400px; margin: 0 auto;">
		<div class="text-center">
			<img src="<?= $logo ?>" style="width: auto; max-height: 100px; margin-bottom: 3%;">
			<h4 style="color: #111343; text-shadow: 1px 1px 1px rgba(255,255,255,0.5);">
				<strong><?= $cabecalho ?></strong></h4>
		</div>
	</div>
	<div class="login-wrapper">
		<!-- BEGIN alert -->
		<div id="alert" style="margin: 10px auto;"><?= $erro ?></div>
		<!-- END alert -->

		<!-- BEGIN Login Form -->
		<form action="<?= base_url('redefinicao_senha/confirmar') ?>" data-aviso="alert" id="form-login"
			  class="ajax-simple" autocomplete="off">
			<input type="hidden" name="token" value="<?= $token ?>">
			<div class="panel panel-info">
				<div class="panel-heading">
					<h4> Redefina a sua senha</h4>
				</div>
				<div class="panel-body">
					<div class="form-group">
						<div class="input-group">
							<span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
							<input type="text" name="email" placeholder="E-mail" class="form-control"
								   value="<?= $email ?>" readonly/>
						</div>
					</div>
					<div class="form-group">
						<div class="input-group">
							<span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
							<input type="password" name="nova_senha" placeholder="Nova senha" class="form-control"
								   autocomplete="new-password" autofocus/>
						</div>
					</div>
					<div class="form-group">
						<div class="input-group">
							<span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
							<input type="password" name="confirmacao_nova_senha" placeholder="Confirmar nova senha"
								   class="form-control" autocomplete="new-password"/>
						</div>
					</div>
					<div class="form-group">
						<div class="controls">
							<a href="<?= site_url('login') ?>" class="btn btn-primary form-control">Entrar com uma conta
								diferente</a>
						</div>
						<div class="controls">
							<?php if ($erro): ?>
								<button type="button" disabled class="btn btn-primary form-control">Confirmar</button>
							<?php else: ?>
								<button type="submit" id="btnLogin" class="btn btn-primary form-control">Confirmar
								</button>
							<?php endif; ?>
						</div>
					</div>
					<!-- END Login Form -->
				</div>
			</div>
		</form>

		<!-- END Main Content -->

	</div>

</div>
<footer class="footer">
	<p style="text-align: center; color: rgb(21,24,96); text-shadow: -1px -1px 0 rgba(255,255,255,0.51);">Copyright
		&copy;
		<?= date('Y') . ' ' . $nome_empresa . ' - ' . (strlen($cabecalho) > 0 ? $cabecalho : 'Automação de RH') ?><br>
		<a href="mailto:<?= $email_empresa ?>" style="color: #151860;"><?= $email_empresa ?></a>
	</p>
</footer>

<!-- Placed js at the end of the document so the pages load faster -->

<!--Core js-->
<script src="<?= base_url('assets/js/ajax/ajax.simple.js') ?>"></script>

<script>

	const tmpcookie = new Date();
	chkcookie = (tmpcookie.getTime() + '');
	document.cookie = "chkcookie=" + chkcookie + "; path=/";

	if (document.cookie.indexOf(chkcookie, 0) < 0) {
		$('#cookie').show();
	} else {
		$('#cookie').hide();
	}

</script>

</body>
</html>
