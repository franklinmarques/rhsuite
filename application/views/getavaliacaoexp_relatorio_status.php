<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>CORPORATE RH - LMS - Relatório PDI</title>
	<link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
	<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
	<link href="<?= base_url('assets/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') ?>"
		  rel="stylesheet">

	<!--HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries-->
	<!--WARNING: Respond.js doesn't work if you view the page via file://-->
	<!--[if lt IE 9]>
	<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
	<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->
</head>
<body style="color: #000;">
<div class="container-fluid">
	<table>
		<tr>
			<td>
				<img src="<?= base_url('imagens/usuarios/' . $empresa->foto) ?>" align="left"
					 style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
			</td>
			<td style="vertical-align: top;">
				<p>
					<img src="<?= base_url('imagens/usuarios/' . $empresa->foto_descricao) ?>" align="left"
						 style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
				</p>
			</td>
		</tr>
	</table>
	<table class="table table-condensed avaliado text-center" style="width: 100%">
		<tr style='border-bottom: 5px solid #ddd;'>
			<th>
				<h1>Status das Avaliações de Experiência</h1>
			</th>
		</tr>
	</table>

	<br/>

	<table class="table table-bordered table-condensed avaliacao" style="width: 100%; margin-bottom: 0;">
		<thead>
		<tr class='active'>
			<th rowspan="2" style="width: 10%;">Colaborador(a) Avaliado(a)</th>
			<th colspan="4" style="text-align: center;">Avaliador 1</th>
			<th colspan="4" style="text-align: center;">Avaliador 2</th>
		</tr>
		<tr class='active'>
			<th style="width: 10%;">Nome</th>
			<th style="width: auto;">Data programada</th>
			<th style="width: auto;">Data de realização</th>
			<th style="width: auto;">Status</th>
			<th style="width: 10%;">Nome</th>
			<th style="width: auto;">Data programada</th>
			<th style="width: auto;">Data de realização</th>
			<th style="width: auto;">Status</th>
		</tr>
		</thead>
		<tbody>
		<?php foreach ($rows as $row): ?>
			<tr>
				<td><?= $row->nome ?></td>
				<td><?= $row->avaliador ?></td>
				<td class="text-center"><?= $row->data_programada_de ?></td>
				<td class="text-center"><?= $row->data_realizacao_de ?></td>
				<td class="text-center"><?= $row->status_avaliado ?></td>
				<td><?= $row->avaliador_2 ?></td>
				<td class="text-center"><?= $row->data_programada_de_2 ?></td>
				<td class="text-center"><?= $row->data_realizacao_de_2 ?></td>
				<td class="text-center"><?= $row->status_avaliado_2 ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
</div>
</body>
</html>
