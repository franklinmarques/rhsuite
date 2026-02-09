<?php require_once APPPATH . 'views/header.php'; ?>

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
					<li class="active">Gestão Comercial - Gerenciar Produtos</li>
				</ol>
				<form action="#" id="estrutura" class="form-horizontal" autocomplete="off">
					<div class="row">
						<div class="col-md-4">
							<label>Filtrar por departamento</label>
							<?= form_dropdown('id_depto', $deptos, $depto_atual, 'onchange="filtrarEstrutura()" class="form-control input-sm"'); ?>
						</div>
						<div class="col-md-4">
							<label>Filtrar por área</label>
							<?= form_dropdown('id_area', $areas, $area_atual, 'onchange="filtrarEstrutura();" class="form-control input-sm"'); ?>
						</div>
						<div class="col-md-4">
							<label>Filtrar por setor</label>
							<?= form_dropdown('id_setor', $setores, $setor_atual, 'onchange="reloadTable();"class="form-control input-sm"'); ?>
						</div>
					</div>
				</form>
				<hr>
				<button id="btnAdd" type="button" class="btn btn-info" onclick="addProduto()" autocomplete="off"><i
						class="glyphicon glyphicon-plus"></i> Novo produto
				</button>
				<br>
				<table id="table" class="table table-striped table-bordered" style="width: 100%; border-spacing: 0;">
					<thead>
					<tr>
						<th>Identificação do produto</th>
						<th>Departamento</th>
						<th>Área</th>
						<th>Setor</th>
						<th>Preço</th>
						<th nowrap>Tipo de cobrança</th>
						<th nowrap>Tipo de produto</th>
						<th>Ações</th>
					</tr>
					</thead>
					<tbody>
					</tbody>
				</table>
			</div>
			<!-- page end-->

			<!-- Bootstrap modal -->
			<div class="modal fade" id="modal_form" role="dialog">
				<div class="modal-dialog modal-lg">
					<div class="modal-content">
						<div class="modal-header">
							<div style="float:right;">
								<button type="button" class="btn btn-success" id="btnSave" onclick="save()">Salvar
								</button>
								<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
							</div>
							<h3 class="modal-title">Gerenciar produto</h3>
						</div>
						<div class="modal-body form">
							<div id="alert"></div>
							<form action="#" id="form" class="form-horizontal">
								<input type="hidden" value="" name="id"/>
								<input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
								<div class="form-body">
									<div class="row form-group">
										<label class="control-label col-md-2">Código produto</label>
										<div class="col-md-4">
											<input name="codigo" class="form-control" type="text">
											<span class="help-block"></span>
										</div>
									</div>
									<div class="row form-group">
										<label class="control-label col-md-2">Nome produto</label>
										<div class="col-md-9">
											<input name="nome" class="form-control" type="text">
											<span class="help-block"></span>
										</div>
									</div>
									<div class="row form-group">
										<label class="control-label col-md-2">Tipo produto</label>
										<div class="col-md-2">
											<?= form_dropdown('tipo', $tipos, '', 'class="form-control"'); ?>
											<span class="help-block"></span>
										</div>
										<label class="control-label col-md-2">Tipo de cobrança</label>
										<div class="col-md-3">
											<?= form_dropdown('tipo_cobranca', $tiposCobranca, '', 'class="form-control"'); ?>
											<span class="help-block"></span>
										</div>
										<div class="col-md-3">
											<div class="checkbox">
												<label>
													<input type="checkbox" name="dupla" value="1"> Dupla
												</label>
											</div>
											<span class="help-block"></span>
										</div>

									</div>
									<div class="row form-group">
										<label class="control-label col-md-2">Preço de venda</label>
										<div class="col-md-3">
											<div class="input-group">
												<span class="input-group-addon" id="basic-addon1">R$</span>
												<input name="preco" type="text" class="form-control valor"
													   aria-describedby="basic-addon1">
											</div>
											<span class="help-block"></span>
										</div>
										<label class="control-label col-md-2">Custo produto</label>
										<div class="col-md-3">
											<div class="input-group">
												<span class="input-group-addon" id="basic-addon2">R$</span>
												<input name="custo" type="text" class="form-control valor"
													   aria-describedby="basic-addon2">
											</div>
											<span class="help-block"></span>
										</div>
									</div>
									<div class="row form-group">
										<label class="control-label col-md-2">Departamento</label>
										<div class="col-md-4">
											<?= form_dropdown('id_depto', $deptos, '', 'id="id_depto" class="form-control estrutura" onchange="montarEstrutura();"'); ?>
											<span class="help-block"></span>
										</div>
										<label class="control-label col-md-1">Área</label>
										<div class="col-md-4">
											<?= form_dropdown('id_area', $areas, '', 'id="id_area" class="form-control estrutura" onchange="montarEstrutura();"'); ?>
											<span class="help-block"></span>
										</div>
									</div>
									<div class="row form-group">
										<label class="control-label col-md-2">Setor</label>
										<div class="col-md-4">
											<?= form_dropdown('id_setor', $setores, '', 'id="id_setor" class="form-control estrutura"'); ?>
											<span class="help-block"></span>
										</div>
										<label class="control-label col-md-2">Centro de custo</label>
										<div class="col-md-3">
											<input name="centro_custo" class="form-control" type="text">
											<span class="help-block"></span>
										</div>
									</div>
									<div class="row form-group">
										<label class="control-label col-md-2">Complementos do produto</label>
										<div class="col-md-9">
											<textarea name="complementos" class="form-control"></textarea>
											<span class="help-block"></span>
										</div>
									</div>
								</div>
							</form>
						</div>
					</div><!-- /.modal-content -->
				</div><!-- /.modal-dialog -->
			</div><!-- /.modal -->
			<!-- End Bootstrap modal -->

	</section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">

<!-- Js -->
<script>
	$(document).ready(function () {
		document.title = 'CORPORATE RH - LMS - Gestão Comercial: Gerenciar Produtos';
	});
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

<script>

	let save_method;
	let table;

	$('.valor').mask('#.###.##0,00', {reverse: true});

	$(document).ready(function () {

		table = $('#table').DataTable({
			'processing': true,
			'serverSide': true,
			'order': [],
			'language': {
				'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
			},
			'ajax': {
				'url': '<?= site_url('icom/produtos/listar/') ?>',
				'type': 'POST',
				'data': function (d) {
					d.busca = $('#estrutura').serialize();
					return d;
				}
			},
			'columnDefs': [
				{
					'width': '25%',
					'targets': [0, 1, 2, 3]
				},
				{
					'className': 'text-center',
					'targets': [5, 6]
				},
				{
					'className': 'text-nowrap',
					'targets': [-1],
					'orderable': false,
					'searchable': false
				}
			]
		});

	});


	function filtrarEstrutura() {
		var data = $('#estrutura').serialize();
		$.ajax({
			'url': '<?= site_url('icom/produtos/filtrar_estrutura') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': data,
			'beforeSend': function () {
				$('#estrutura select').prop('disabled', true);
			},
			'success': function (json) {
				if (json.erro) {
					alert(json.erro);
				} else {
					$('#estrutura [name="id_area"]').html(json.areas);
					$('#estrutura [name="id_setor"]').html(json.setores);

					$('#estrutura select').prop('disabled', false);
					reloadTable();
				}
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			},
			'complete': function () {
				$('#estrutura select').prop('disabled', false);
			}
		});
	}


	function addProduto() {
		save_method = 'add';
		$('#form')[0].reset();
		$('#form [name="id"]').val('');
		$('#id_depto option[value=""]').text('selecione...');
		$('#id_area, #id_setor').html('<option value="">selecione...</option>');
		$('.estrutura').val('');
		$('#modal_form').modal('show');
		$('.modal-title').text('Adicionar produto');
		$('.combo_nivel1').hide();
	}


	function editProduto(id) {
		$.ajax({
			'url': '<?= site_url('icom/produtos/editar') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {'id': id},
			'beforeSend': function () {
				save_method = 'update';
				$('#form')[0].reset();
				$('.form-group').removeClass('has-error');
				$('.help-block').empty();
			},
			'success': function (json) {
				if (json.erro) {
					alert(json.erro);
					return false;
				}
				$('#id_depto').html($(json.deptos).html());
				$('#id_area').html($(json.areas).html());
				$('#id_setor').html($(json.setores).html());

				$.each(json, function (key, value) {
					if ($('#form [name="' + key + '"]').prop('type') === 'checkbox') {
						$('#form [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
					} else {
						$('#form [name="' + key + '"]').val(value);
					}
				});

				$('#modal_form').modal('show');
				$('.modal-title').text('Editar produto');
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});
	}


	function montarEstrutura() {
		$.ajax({
			'url': '<?= site_url('icom/produtos/montar_estrutura') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': $('.estrutura').serialize(),
			'beforeSend': function () {
				$('.estrutura, #btnSave').prop('disabled', true);
			},
			'success': function (json) {
				if (json.erro) {
					alert(json.erro);
				} else {
					$('#id_area').html(json.areas);
					$('#id_setor').html(json.setores);
				}
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			},
			'complete': function () {
				$('.estrutura, #btnSave').prop('disabled', false);
			}
		});
	}


	function reloadTable() {
		table.ajax.reload(null, false);
	}


	function save() {
		$.ajax({
			'url': '<?= site_url('icom/produtos/salvar') ?>',
			'type': 'POST',
			'data': $('#form').serialize(),
			'dataType': 'json',
			'beforeSend': function () {
				$('#btnSave').text('Salvando...').attr('disabled', true);
			},
			'success': function (json) {
				if (json.status) {
					$('#modal_form').modal('hide');
					reloadTable();
				} else if (json.erro) {
					alert(json.erro);
				}
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error adding / update data');
			},
			'complete': function () {
				$('#btnSave').text('Salvar').attr('disabled', false);
			}
		});
	}


	function deleteProduto(id) {
		if (confirm('Deseja remover?')) {
			$.ajax({
				'url': '<?= site_url('icom/produtos/excluir') ?>',
				'type': 'POST',
				'dataType': 'json',
				'data': {'id': id},
				'success': function (json) {
					if (json.status) {
						reloadTable();
					} else if (json.erro) {
						alert(json.erro);
					}
				},
				'error': function (jqXHR, textStatus, errorThrown) {
					alert('Error deleting data');
				}
			});
		}
	}

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
