<?php

/**
 * @var string $foto
 * @var string $foto_descricao
 * @var array $rows
 * @var array $justificativa_contratacao
 * @var array $status
 * @var array $estagio
 */

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>CORPORATE RH - LMS - Descritivos de Cargo-Função</title>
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
<style>
	table.descritivos tr td:first-child {
		/*white-space: nowrap;*/
	}

	ul {
		line-height: normal;
	}
</style>
<body style="color: #000;">
<div class="container-fluid">
	<div style="color: #000;">
		<htmlpageheader name="myHeader">
			<table>
				<tr>
					<td>
						<img src="<?= base_url($foto) ?>"
							 style="text-align: left; height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;"
							 alt="">
					</td>
					<td style="vertical-align: top;">
						<p>
							<img src="<?= base_url($foto_descricao) ?>"
								 style="text-align: left; height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;"
								 alt="">
						</p>
					</td>
				</tr>
			</table>
		</htmlpageheader>
		<sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>
		<table class="table table-bordered table-condensed">
			<thead>
			<tr>
				<th colspan="17" class="text-center">
					<h3 style="font-weight: bold;">REQUISIÇÕES DE PESSOAL</h3>
				</th>
			</tr>
			<tr class="text-center">
				<th>ID</th>
				<th>Data abertura</th>
				<th>Data inicio processo</th>
				<th>Data fechamento</th>
				<th>SLA em dias</th>
				<th>Data cancelamento</th>
				<th>Justificativa contratação</th>
				<th>Status</th>
				<th>Estágio</th>
				<th>Selecionador(a)</th>
				<th>N&ordm; vagas</th>
				<th>Cargo/função</th>
				<th>Depto./área/requisitante</th>
				<th>Previsão início</th>
				<th>Município</th>
				<th>N&ordm; vagas fechadas</th>
				<th>N&ordm; vagas abertas</th>
			</tr>
			</thead>
			<tbody>
			<?php foreach ($rows as $row): ?>
				<tr>
					<td class="text-right"><?= $row->id ?></td>
					<td class="text-center"><?= $row->data_abertura_de ?></td>
					<td class="text-center"><?= $row->data_processo_seletivo_de ?></td>
					<td class="text-center"><?= $row->data_fechamento_de ?></td>
					<td class="text-right"><?= $row->sla_em_dias ?></td>
					<td class="text-center"><?= $row->data_cancelamento_de ?></td>
					<td><?= $justificativaContratacao[$row->justificativa_contratacao] ?? null ?></td>
					<td><?= $status[$row->status] ?? null ?></td>
					<td><?= $estagio[$row->estagio] ?? null ?></td>
					<td><?= $row->selecionador ?></td>
					<td class="text-right"><?= $row->numero_vagas ?></td>
					<td><?= $row->cargo_funcao ?></td>
					<td><?= $row->depto_area . ' - ' . $row->requisitante ?></td>
					<td class="text-center"><?= $row->previsao_inicio_de ?></td>
					<td><?= $row->municipio ?></td>
					<td class="text-right"><?= $row->numero_vagas_fechadas ?></td>
					<td class="text-right"><?= $row->numero_vagas_abertas ?></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>

	</div>

	<script src="<?= base_url('assets/bs3/js/bootstrap.min.js') ?>"></script>
	<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
	<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
</body>
</html>
