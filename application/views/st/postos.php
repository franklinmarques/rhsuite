<?php

require_once APPPATH . 'views/header.php';

/**
 * @var array $depto
 * @var array $area
 * @var array $setor
 * @var array $cargo
 * @var array $funcao
 * @var array $contrato
 * @var array $usuarios
 */
?>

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
</style>
<!--main content start-->
<section id="main-content">
	<section class="wrapper">

		<!-- page start-->
		<div class="row">
			<div class="col-md-12">
				<div id="alert"></div>
				<ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
					<li><a href="<?= site_url('st/apontamento') ?>">Apontamentos diários</a></li>
					<li class="active">Gerenciar postos</li>
				</ol>
				<button class="btn btn-info" onclick="addPosto()"><i class="glyphicon glyphicon-plus"></i> Adicionar
					posto
				</button>
				<button class="btn btn-default" onclick="history.back()"><i
						class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
				</button>
				<br/>
				<br/>
				<div class="row">
					<div class="col-md-12">
						<div class="well well-sm">
							<form action="#" id="busca" class="form-horizontal" autocomplete="off">
								<div class="row">
									<div class="col-md-3">
										<label class="control-label">Filtrar por departamento</label>
										<?= form_dropdown('depto', $depto, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
									</div>
									<div class="col-md-3">
										<label class="control-label">Filtrar por área/cliente</label>
										<?= form_dropdown('area', $area, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
									</div>
									<div class="col-md-3">
										<label class="control-label">Filtrar por setor/unidade</label>
										<?= form_dropdown('setor', $setor, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
									</div>
									<div class="col-md-3">
										<label class="control-label">Filtrar por cargo</label>
										<?= form_dropdown('cargo', $cargo, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
									</div>
								</div>
								<div class="row">
									<div class="col-md-3">
										<label class="control-label">Filtrar por função</label>
										<?= form_dropdown('funcao', $funcao, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
									</div>
									<div class="col-md-3">
										<label class="control-label">Filtrar por contrato</label>
										<?= form_dropdown('contrato', $contrato, '', 'class="form-control input-sm filtro"'); ?>
									</div>
									<div class="col-md-2">
										<label for="busca_mes" class="control-label">Filtrar por mês</label>
										<select name="busca_mes" id="busca_mes" class="form-control input-sm">
											<option value="" selected="">Todos</option>
											<option value="01">Janeiro</option>
											<option value="02">Fevereiro</option>
											<option value="03">Março</option>
											<option value="04">Abril</option>
											<option value="05">Maio</option>
											<option value="06">Junho</option>
											<option value="07">Julho</option>
											<option value="08">Agosto</option>
											<option value="09">Setembro</option>
											<option value="10">Outubro</option>
											<option value="11">Novembro</option>
											<option value="12">Dezembro</option>
										</select>
									</div>
									<div class="col-md-2">
										<label for="busca_ano" class="control-label">Filtrar por ano</label>
										<input name="busca_ano" id="busca_ano" placeholder="aaaa"
											   class="form-control input-sm" maxlength="4" type="number">
									</div>
									<div class="col-md-1">
										<label>&nbsp;</label><br>
										<div class="btn-group" role="group" aria-label="...">
											<button type="button" id="limpa_filtro" class="btn btn-sm btn-default">
												Limpar
											</button>
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
				<table id="table" class="table table-striped table-condensed" style="width: 100%; border-spacing: 0;">
					<thead>
					<tr>
						<th>Colaborador</th>
						<th>Mês/ano</th>
						<th>Valor posto</th>
						<th>Qtde. dias</th>
						<th>Qtde. horas</th>
						<th>Valor dia</th>
						<th>Valor hora</th>
						<th>Ações</th>
					</tr>
					</thead>
					<tbody>
					</tbody>
				</table>
			</div>
		</div>
		<!-- page end-->

		<!-- Bootstrap modal -->
		<div class="modal fade" id="modal_form" role="dialog">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
								aria-hidden="true">&times;</span></button>
						<h3 class="modal-title">Editar posto</h3>
					</div>
					<div class="modal-body form">
						<form action="#" id="form" class="form-horizontal">
							<input type="hidden" value="" name="id"/>
							<div class="form-body">
								<div class="row form-group">
									<label class="control-label col-md-2">Colaborador</label>
									<div class="col-md-9">
										<?= form_dropdown('id_usuario', $usuarios, '', 'class="form-control"'); ?>
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label for="mes" class="control-label col-md-2">Mês/ano</label>
									<div class="col-md-3">
										<select name="mes" id="mes" class="form-control">
											<option value="01">Janeiro</option>
											<option value="02">Fevereiro</option>
											<option value="03">Março</option>
											<option value="04">Abril</option>
											<option value="05">Maio</option>
											<option value="06">Junho</option>
											<option value="07">Julho</option>
											<option value="08">Agosto</option>
											<option value="09">Setembro</option>
											<option value="10">Outubro</option>
											<option value="11">Novembro</option>
											<option value="12">Dezembro</option>
										</select>
									</div>
									<div class="col-md-2">
										<label for="ano"></label>
										<input name="ano" id="ano" placeholder="aaaa" class="form-control text-right"
											   maxlength="4" type="number">
										<span class="help-block"></span>
									</div>
									<div class="col-md-2">
										<button type="button" id="copiar_posto" class="btn btn-info"
												onclick="getPostoAnterior();">Copiar valores do posto anterior
										</button>
									</div>
								</div>
								<hr>
								<div class="row form-group">
									<label for="matricula" class="control-label col-md-2">Matrícula</label>
									<div class="col-md-3">
										<input name="matricula" id="matricula" type="text" class="form-control">
									</div>
									<label for="login" class="control-label col-md-1">Login</label>
									<div class="col-md-3">
										<input name="login" id="login" type="text" class="form-control">
									</div>
								</div>
								<div class="row form-group">
									<label for="valor_posto" class="control-label col-md-2">Valor posto</label>
									<div class="col-md-3">
										<div class="input-group">
											<span class="input-group-addon" id="basic-addon1">R$</span>
											<input name="valor_posto" id="valor_posto" type="number" step="0.01"
												   class="valor form-control text-right"
												   aria-describedby="basic-addon1">
										</div>
									</div>
									<div class="col-md-2">
										<button type="button" id="calcular_valor" class="btn btn-default">Calcular
											valores
										</button>
									</div>

								</div>
								<div class="row form-group">
									<label for="total_dias_mensais" class="control-label col-md-2">Qtde. dias</label>
									<div class="col-md-6 form-inline">
										<input name="total_dias_mensais" id="total_dias_mensais" type="number" step="1"
											   class="valor form-control text-right" style="width: 100px;">
										&emsp;Valor
										<div class="input-group">
											<span class="input-group-addon" id="basic-addon1">R$</span>
											<input name="valor_dia" id="valor_dia" type="number" step="0.01"
												   class="form-control text-right" aria-describedby="basic-addon1"
												   style="width: 120px;">
										</div>
									</div>
									<label for="horario_entrada" class="control-label col-md-2">Horário entrada</label>
									<div class="col-md-2">
										<input name="horario_entrada" id="horario_entrada" type="text"
											   class="hora form-control text-center">
									</div>
								</div>
								<div class="row form-group">
									<label for="total_horas_diarias" class="control-label col-md-2">Qtde. horas</label>
									<div class="col-md-6 form-inline">
										<input name="total_horas_diarias" id="total_horas_diarias" type="number"
											   step="1" class="valor form-control text-right" style="width: 100px;">
										&emsp;Valor
										<div class="input-group">
											<span class="input-group-addon" id="basic-addon1">R$</span>
											<input name="valor_hora" type="number" step="0.01" style="width: 120px;"
												   class="form-control text-right" aria-describedby="basic-addon1">
										</div>
									</div>
									<label for="horario_saida" class="control-label col-md-2">Horário saída</label>
									<div class="col-md-2">
										<input name="horario_saida" id="horario_saida" type="text"
											   class="hora form-control text-center">
									</div>
								</div>
							</div>
						</form>
					</div>
					<div class="modal-footer">
						<button type="button" id="btnSave" onclick="save()" class="btn btn-success">Salvar</button>
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div><!-- /.modal -->

	</section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') ?>">

<!-- Js -->
<script>
	$(document).ready(function () {
		document.title = 'CORPORATE RH - LMS - Gerenciar funcionários';
	});
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js'); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

<script>

	let save_method;
	let table;
	let avaliadores;

	$('#data_inicio, #data_termino').mask('00/00/0000');
	$('.hora').mask('00:00');

	$(document).ready(function () {
		table = $('#table').DataTable({
			"processing": true,
			"serverSide": true,
			"language": {
				"url": "<?= base_url('assets/datatables/lang_pt-br.json'); ?>"
			},
			"ajax": {
				"url": "<?= site_url('st/postos/ajax_list/') ?>",
				"type": "POST",
				data: function (d) {
					d.busca = $('#busca').serialize();
					return d;
				}
			},
			"columnDefs": [
				{
					width: '80%',
					targets: [0]
				},
				{
					className: "text-center text-nowrap",
					targets: [1, 2, 3, 4, 5, 6]
				},
				{
					className: "text-center text-nowrap",
					"targets": [-1],
					"orderable": false,
					"searchable": false
				}
			]
		});

		atualizarFiltro();
	});

	$('#limpa_filtro').on('click', function () {
		const busca = $('#busca').serialize();
		$.each(busca.split('&'), function (index, elem) {
			const vals = elem.split('=');
			if (vals[0] === 'mes' || vals[0] === 'ano') {
				$("[name='" + vals[0] + "']").val(vals[1]);
			} else {
				$("[name='" + vals[0] + "']").val($("[name='" + vals[0] + "'] option:first").val());
			}
		});
		atualizarFiltro();
	});

	$('[name="id_usuario"]').on('change', function () {
		$('#copiar_posto').prop('disabled', this.value.length === 0);
	});

	$('#calcular_valor').on('click', function () {
		calcularValores();
	});

	$('.valor').on('change', function () {
		calcularValores();
	});


	function atualizarFiltro() {
		$.ajax({
			url: "<?= site_url('st/postos/atualizar_filtro/') ?>",
			type: "POST",
			dataType: "JSON",
			data: $('#busca').serialize(),
			success: function (data) {
				$('[name="area"]').html($(data.area).html());
				$('[name="setor"]').html($(data.setor).html());
				$('[name="cargo"]').html($(data.cargo).html());
				$('[name="funcao"]').html($(data.funcao).html());
				$('[name="id_usuario"]').html($(data.id_usuario).html());
				reloadTable();
			},
			error: function () {
				alert('Error get data from ajax');
			}
		});
	}


	function calcularValores() {
		const valor = $('[name="valor_posto"]').val();
		const dias = $('[name="total_dias_mensais"]').val();
		const horas = $('[name="total_horas_diarias"]').val();

		let valor_dia = 0;
		let valor_hora = 0;

		if (valor.length > 0) {
			if (dias.length > 0) {
				valor_dia = (valor / dias);
			}
			if (horas.length > 0) {
				valor_hora = (valor / horas);
			}
		}

		$('[name="valor_dia"]').val(valor_dia.toFixed(2));
		$('[name="valor_hora"]').val(valor_hora.toFixed(2));
	}


	function addPosto() {
		save_method = 'add';
		$('#form')[0].reset();
		$('[name="tipo"] option').prop('disabled', false);
		$('.form-group').removeClass('has-error');
		$('.help-block').empty();
		$('[name="mes"]').val('<?= date('m') ?>');
		$('[name="ano"]').val('<?= date('Y') ?>');
		$('#copiar_posto').prop('disabled', true);
		$('#modal_form').modal('show');
		$('.modal-title').text('Adicionar novo posto');
		$('.combo_nivel1').hide();
	}


	function getPostoAnterior() {
		$.ajax({
			url: "<?= site_url('st/postos/ajax_posto/') ?>",
			type: "POST",
			dataType: "JSON",
			data: {id_usuario: $('[name="id_usuario"]').val()},
			success: function (data) {
				$('[name="matricula"]').val(data.matricula);
				$('[name="login"]').val(data.login);
				$('[name="horario_entrada"]').val(data.horario_entrada);
				$('[name="horario_saida"]').val(data.horario_saida);
				$('[name="total_dias_mensais"]').val(data.total_dias_mensais);
				$('[name="total_horas_diarias"]').val(data.total_horas_diarias);
				$('[name="valor_posto"]').val(data.valor_posto);
				$('[name="valor_dia"]').val(data.valor_dia);
				$('[name="valor_hora"]').val(data.valor_hora);
			},
			error: function () {
				alert('Error get data from ajax');
			}
		});
	}


	function editPosto(id) {
		save_method = 'update';
		$('#form')[0].reset();
		$('#form input[type="hidden"]').val('');
		$('.form-group').removeClass('has-error');
		$('.help-block').empty();

		$.ajax({
			url: "<?= site_url('st/postos/ajax_edit/') ?>",
			type: "POST",
			dataType: "JSON",
			data: {id: id},
			success: function (data) {
				$('[name="id"]').val(data.id);
				$('[name="id_usuario"]').val(data.id_usuario);
				$('[name="mes"]').val(data.mes);
				$('[name="ano"]').val(data.ano);
				$('[name="matricula"]').val(data.matricula);
				$('[name="login"]').val(data.login);
				$('[name="horario_entrada"]').val(data.horario_entrada);
				$('[name="horario_saida"]').val(data.horario_saida);
				$('[name="total_dias_mensais"]').val(data.total_dias_mensais);
				$('[name="total_horas_diarias"]').val(data.total_horas_diarias);
				$('[name="valor_posto"]').val(data.valor_posto);
				$('[name="valor_dia"]').val(data.valor_dia);
				$('[name="valor_hora"]').val(data.valor_hora);

				$('#copiar_posto').prop('disabled', false);
				$('#modal_form').modal('show');

			},
			error: function () {
				alert('Error get data from ajax');
			}
		});
	}


	function reloadTable() {
		table.ajax.reload(null, false);
	}


	function save() {
		$('#btnSave').text('Salvando...');
		$('#btnSave').attr('disabled', true);
		let url;
		if (save_method === 'add') {
			url = "<?= site_url('st/postos/ajax_add') ?>";
		} else {
			url = "<?= site_url('st/postos/ajax_update') ?>";
		}

		$.ajax({
			url: url,
			type: "POST",
			data: $('#form').serialize(),
			dataType: "JSON",
			success: function (data) {
				if (data.status) {
					$('#modal_form').modal('hide');
					reloadTable();
				}

				$('#btnSave').text('Salvar');
				$('#btnSave').attr('disabled', false);
			},
			error: function () {
				alert('Error adding / update data');
				$('#btnSave').text('Salvar');
				$('#btnSave').attr('disabled', false);
			}
		});
	}


	function deletePosto(id) {
		if (confirm('Deseja remover?')) {
			$.ajax({
				url: "<?= site_url('st/postos/ajax_delete') ?>/" + id,
				type: "POST",
				dataType: "JSON",
				data: {id: id},
				success: function () {
					$('#modal_form').modal('hide');
					reloadTable();
				},
				error: function () {
					alert('Error deleting data');
				}
			});
		}
	}

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
