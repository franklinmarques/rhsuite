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
	<table class="table table-condensed avaliado">
		<tr>
			<th colspan="3">
				<h1 class="text-center">Status das Avaliações de Experiência</h1>
			</th>
		</tr>
	</table>

	<br/>

	<table class="table table-bordered table-condensed avaliacao" style="width: 100%; margin-bottom: 0;">
		<thead>
		<tr>
			<th>Colaborador(a) Avaliado(a)</th>
			<th>Avaliador</th>
			<th>Data final período</th>
			<th>Data de realização</th>
			<th>Status</th>
			<th>Observações</th>
		</tr>
		</thead>
		<tbody>
		<?php foreach ($rows as $row): ?>
			<tr>
				<td><?= $row->nome ?></td>
				<td><?= $row->avaliador ?></td>
				<td class="text-center"><?= $row->data_final_periodo_de ?></td>
				<td class="text-center"><?= $row->data_realizacao_de ?></td>
				<td class="text-center"><?= $row->status_avaliado ?></td>
				<td><?= $row->observacoes ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
</div>
</body>
</html>
