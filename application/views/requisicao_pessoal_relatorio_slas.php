<?php require_once 'header.php'; ?>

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
<!--main content start-->
<section id="main-content">
	<section class="wrapper">
		<div style="color: #000;">
			<table class="table table-condensed consolidado">
				<thead>
				<tr style='border-top: 5px solid #ddd;'>
					<th colspan="3">
						<div class="row">
							<div class="col-sm-12">
								<img src="<?= base_url($foto) ?>" align="left"
									 style="height: auto; width: auto; max-height: 92px; max-width: 254px; vertical-align: middle; padding: 0 10px 5px 5px;">
								<p class="text-left">
									<img src="<?= base_url($foto_descricao) ?>" align="left"
										 style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
								</p>
								<div class="text-right">
									<button class="btn btn-default" onclick="history.back()"><i
											class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
									</button>
									<a class="btn btn-info" target="_blank"
									   href="<?= base_url('requisicao_pessoal/pdf_slas') . '?' . $query_string ?>"><i
											class="fa fa-print"></i> Imprimir
									</a>
								</div>
							</div>
						</div>
					</th>
				</tr>
				</thead>
				<tbody>
				<tr style='border-top: 5px solid #ddd;'>
					<td colspan="3">
						<h2 class="text-center" style="margin-top: 10px;">RELATÓRIO SLAs DE RECRUTAMENTO E SELEÇÃO</h2>
					</td>
				</tr>
				</tbody>
			</table>
			<hr>
			<div class="row">
				<div class="col-sm-8">
					<label for="status">Status das requisições</label>
					<?= form_dropdown('status', $grupo_status, $status, 'id="status" class="form-control"') ?>
				</div>
				<div class="col-sm-2">
					<label for="data_inicio">Data de início</label>
					<input type="text" class="form-control text-center date" name="data_inicio" id="data_inicio"
						   value="<?= $data_inicio ?>" placeholder="dd/mm/aaaa">
				</div>
				<div class="col-sm-2">
					<label for="data_termino">Data de término</label>
					<input type="text" class="form-control text-center date" name="data_termino" id="data_termino"
						   value="<?= $data_termino ?>" placeholder="dd/mm/aaaa">
				</div>
			</div>
			<div class="row">
				<div class="col-sm-4">
					<label for="selecionador">Selecionador(a)</label>
					<?= form_dropdown('selecionador', $selecionadores, $selecionador, 'id="selecionador" class="form-control"') ?>
				</div>
				<div class="col-sm-4">
					<label for="depto">Departamento</label>
					<?= form_dropdown('depto', $deptos, $depto, 'id="depto" class="form-control"') ?>
				</div>
				<div class="col-sm-4">
					<label for="area">Área</label>
					<?= form_dropdown('area', $areas, $area, 'id="area" class="form-control"') ?>
				</div>
			</div>
			<br>
			<br>
			feat: adicionar filtro para papéis em usuários
			fix: corrigir inclusão de pré-inscrição no menu
			<table class="table table-condensed table-bordered">
				<thead>
				<tr class="active">
					<th colspan="2">Medias >></th>
<!--					<th class="text-center">--><?php //= $medias->dias_processo_seletivo ?><!--</th>-->
					<th class="text-center"><?= $medias->dias_inicio_triagem ?></th>
					<th class="text-center"><?= $medias->dias_entrevistas_candidatos ?></th>
					<th class="text-center"><?= $medias->dias_envio_parecer_gestor ?></th>
					<th class="text-center"><?= $medias->dias_entrevista_gestor ?></th>
<!--					<th class="text-center">--><?php //= $medias->dias_parecer_final_gestor ?><!--</th>-->
					<th class="text-center"><?= $medias->dias_aprovacao_candidato ?></th>
					<th class="text-center"><?= $medias->dias_envio_docs_exame_medico ?></th>
<!--					<th class="text-center">--><?php //= $medias->dias_contratacao_admisssao ?><!--</th>-->
				</tr>
				<tr class="active">
					<th class="text-right">Req.</th>
					<th class="text-center">Abertura RP</th>
<!--					<th class="text-center">Alinhamento perfil</th>-->
					<th class="text-center">Início triagem</th>
					<th class="text-center">Entrevistas R&S</th>
					<th class="text-center">Envio parecer gestor</th>
					<th class="text-center">Entrevista gestor</th>
<!--					<th class="text-center">Parecer final gestor</th>-->
					<th class="text-center">Aprovação</th>
					<th class="text-center">Envio docs. + exame admissão</th>
<!--					<th class="text-center">Contratação</th>-->
				</tr>
				</thead>
				<tbody>
				<?php if ($rows): ?>
					<?php foreach ($rows as $row): ?>
						<tr>
							<td class="text-right"><?= $row->id ?></td>
							<td class="text-center"><?= $row->data_abertura_de ?></td>
<!--							<td class="text-center">--><?php //= $row->dias_processo_seletivo ?><!--</td>-->
							<td class="text-center"><?= $row->dias_inicio_triagem ?></td>
							<td class="text-center"><?= $row->dias_entrevistas_candidatos ?></td>
							<td class="text-center"><?= $row->dias_envio_parecer_gestor ?></td>
							<td class="text-center"><?= $row->dias_entrevista_gestor ?></td>
<!--							<td class="text-center">--><?php //= $row->dias_parecer_final_gestor ?><!--</td>-->
							<td class="text-center"><?= $row->dias_aprovacao_candidato ?></td>
							<td class="text-center"><?= $row->dias_envio_docs_exame_medico ?></td>
<!--							<td class="text-center">--><?php //= $row->dias_contratacao_admisssao ?><!--</td>-->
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
	</section>
</section>
<!--main content end-->

<!-- Js -->
<?php require_once 'end_js.php'; ?>

<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>
<script>

	$(document).ready(function () {
		document.title = 'CORPORATE RH - LMS - Relatório SLAs de Recrutamento e Seleção';
	});

	$('.date').mask('00/00/0000');

	$('.form-control').on('change', function () {
		let search = '';
		let q = [];
		const status = $('#status').val();
		const data_inicio = $('#data_inicio').val();
		const data_termino = $('#data_termino').val();
		const selecionador = $('#selecionador').val();
		const depto = $('#depto').val();
		const area = $('#area').val();
		if (status.length > 0) {
			q.push("status=" + status);
		}
		if (data_inicio.length > 0) {
			q.push("data_inicio=" + data_inicio);
		}
		if (data_termino.length > 0) {
			q.push("data_termino=" + data_termino);
		}
		if (selecionador.length > 0) {
			q.push("selecionador=" + selecionador);
		}
		if (depto.length > 0) {
			q.push("departamento=" + depto);
		}
		if (area.length > 0) {
			q.push("area=" + area);
		}
		if (q.length > 0) {
			search = '?' + q.join('&');
		}
		window.open('<?= site_url('requisicao_pessoal/relatorio_slas') ?>' + search, '_self');
	})

</script>

<?php require_once 'end_html.php'; ?>
