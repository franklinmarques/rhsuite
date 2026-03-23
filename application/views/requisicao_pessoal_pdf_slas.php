<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>CORPORATE RH - LMS - Relatório SLAs de Recrutamento e Seleção</title>
	<link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">

	<!--HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries-->
	<!--WARNING: Respond.js doesn't work if you view the page via file://-->
	<!--[if lt IE 9]>
	<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
	<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->
	<style>
		.btn-success {
			background-color: #5cb85c;
			border-color: #4cae4c;
			color: #fff;
		}

		.btn-primary {
			background-color: #337ab7 !important;
			border-color: #2e6da4 !important;
			color: #fff;
		}

		.btn-info {
			color: #fff;
			background-color: #5bc0de;
			border-color: #46b8da;
		}

		.btn-warning {
			color: #fff;
			background-color: #f0ad4e;
			border-color: #eea236;
		}

		.btn-danger {
			color: #fff;
			background-color: #d9534f;
			border-color: #d43f3a;
		}

		.text-nowrap {
			white-space: nowrap;
		}

		tr.group, tr.group:hover {
			background-color: #ddd !important;
		}
	</style>
</head>
<body style="color: #000;">
<div class="container-fluid">
	<htmlpageheader name="myHeader">
		<div style="color: #000;">
			<table>
				<tr>
					<td>
						<img src="<?= base_url($foto) ?>" align="left"
							 style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
					</td>
					<td style="vertical-align: top;">
						<p>
							<img src="<?= base_url($foto_descricao) ?>" align="left"
								 style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
						</p>
					</td>
				</tr>
			</table>
			<table class="table cabecalho table-condensed" style="width: 100%;">
				<thead>
				<tr style='border-top: 5px solid #ddd;'>
					<th colspan="2">
						<h4 class="text-center" style="margin-top: 10px; text-align: center;">RELATÓRIO SLAs DE
							RECRUTAMENTO E SELEÇÃO</h4>
					</th>
				</tr>
				</thead>
			</table>

			<table class="table table-condensed cabecalho" style="width: 100%;">
				<tbody>
				<tr>
					<td><strong>Status das requisições:</strong> <?= $grupo_status[$status] ?? 'Todas' ?></td>
				</tr>
				<tr>
					<td><strong>Data de início:</strong> <?= $data_inicio ?></td>
				</tr>
				<tr>
					<td><strong>Data de término:</strong> <?= $data_termino ?></td>
				</tr>
				<tr>
					<td><strong>Selecionador(a):</strong> <?= $selecionador ?: 'Todos' ?></td>
				</tr>
				<tr>
					<td><strong>Departamento:</strong> <?= $deptos[$depto] ?? 'Todos' ?></td>
				</tr>
				<tr>
					<td><strong>Área:</strong> <?= $areas[$area] ?? 'Todas' ?></td>
				</tr>
				</tbody>
			</table>
	</htmlpageheader>
	<sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>


	<table class="table slas table-bordered" style="width: 100%;">
		<thead>
		<tr class="active">
			<th colspan="2">Medias >></th>
<!--			<th class="text-center">--><?php //= $medias->dias_processo_seletivo ?><!--</th>-->
			<th class="text-center"><?= $medias->dias_inicio_triagem ?></th>
			<th class="text-center"><?= $medias->dias_entrevistas_candidatos ?></th>
			<th class="text-center"><?= $medias->dias_envio_parecer_gestor ?></th>
			<th class="text-center"><?= $medias->dias_entrevista_gestor ?></th>
<!--			<th class="text-center">--><?php //= $medias->dias_parecer_final_gestor ?><!--</th>-->
			<th class="text-center"><?= $medias->dias_aprovacao_candidato ?></th>
			<th class="text-center"><?= $medias->dias_envio_docs_exame_medico ?></th>
<!--			<th class="text-center">--><?php //= $medias->dias_contratacao_admisssao ?><!--</th>-->
		</tr>
		<tr class="active">
			<th class="text-right">Req.</th>
			<th class="text-center">Abertura RP</th>
<!--			<th class="text-center">Alinhamento perfil</th>-->
			<th class="text-center">Início triagem</th>
			<th class="text-center">Entrevistas R&S</th>
			<th class="text-center">Envio parecer gestor</th>
			<th class="text-center">Entrevista gestor</th>
<!--			<th class="text-center">Parecer final gestor</th>-->
			<th class="text-center">Aprovação</th>
			<th class="text-center">Envio docs. + exame admissão</th>
<!--			<th class="text-center">Contratação</th>-->
		</tr>
		</thead>
		<tbody>
		<?php if ($rows): ?>
			<?php foreach ($rows as $row): ?>
				<tr>
					<td class="text-right"><?= $row->id ?></td>
					<td class="text-center"><?= $row->data_abertura_de ?></td>
<!--					<td class="text-center">--><?php //= $row->dias_processo_seletivo ?><!--</td>-->
					<td class="text-center"><?= $row->dias_inicio_triagem ?></td>
					<td class="text-center"><?= $row->dias_entrevistas_candidatos ?></td>
					<td class="text-center"><?= $row->dias_envio_parecer_gestor ?></td>
					<td class="text-center"><?= $row->dias_entrevista_gestor ?></td>
<!--					<td class="text-center">--><?php //= $row->dias_parecer_final_gestor ?><!--</td>-->
					<td class="text-center"><?= $row->dias_aprovacao_candidato ?></td>
					<td class="text-center"><?= $row->dias_envio_docs_exame_medico ?></td>
<!--					<td class="text-center">--><?php //= $row->dias_contratacao_admisssao ?><!--</td>-->
				</tr>
			<?php endforeach; ?>
		<?php else: ?>
			<tr>
				<td colspan="11" class="text-center">Nenhum registro encontrado</td>
			</tr>
		<?php endif; ?>
		</tbody>
	</table>

</div>
</body>
</html>
