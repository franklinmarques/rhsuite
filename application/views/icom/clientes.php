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
					<li class="active">Gestão Comercial - Gerenciar Clientes</li>
				</ol>
				<button id="btnAdd" type="button" class="btn btn-info" onclick="addCliente()" autocomplete="off"><i
						class="glyphicon glyphicon-plus"></i> Novo cliente
				</button>
				<a id="pdf" class="btn btn-primary" href="<?= site_url('icom/clientes/relatorio'); ?>"
				   target="_blank"><i class="glyphicon glyphicon-print"></i> Imprimir
				</a>
				<br>
				<table id="table" class="table table-striped table-bordered" style="width: 100%; border-spacing: 0;">
					<thead>
					<tr>
						<th>Nome do cliente</th>
						<th>Nome contato</th>
						<th>Telefone</th>
						<th>E-mail</th>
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
							<h3 class="modal-title">Gerenciar cliente</h3>
						</div>
						<div class="modal-body form">
							<div id="alert"></div>
							<form action="#" id="form" class="form-horizontal">
								<input type="hidden" value="" name="id"/>
								<input type="hidden" value="<?= $empresa; ?>" name="id_empresa"/>
								<div class="form-body">
									<div class="row form-group">
										<label class="control-label col-md-2">Razão social</label>
										<div class="col-md-9">
											<input name="nome" class="form-control" type="text">
											<span class="help-block"></span>
										</div>
									</div>
									<div class="row form-group">
										<label class="control-label col-md-2">Nome fantasia</label>
										<div class="col-md-9">
											<input name="nome_fantasia" class="form-control" type="text">
											<span class="help-block"></span>
										</div>
									</div>
									<div class="row form-group">
										<label class="control-label col-md-2">Observações</label>
										<div class="col-md-9">
											<textarea name="observacoes" class="form-control"></textarea>
											<span class="help-block"></span>
										</div>
									</div>
									<div class="row form-group">
										<label class="control-label col-md-2">CNPJ</label>
										<div class="col-md-3">
											<input name="cnpj" class="form-control cnpj" type="text">
											<span class="help-block"></span>
										</div>
										<label class="control-label col-md-3">Data de vencimento do contrato</label>
										<div class="col-md-2">
											<input name="data_vencimento_contrato" class="form-control text-center date"
												   type="text"
												   placeholder="dd/mm/aaaa">
											<span class="help-block"></span>
										</div>
									</div>
									<div class="row form-group">
										<label class="control-label col-md-2">Condições pagto.</label>
										<div class="col-md-4">
											<input name="condicoes_pagamento" class="form-control" type="text">
											<span class="help-block"></span>
										</div>
										<label class="control-label col-md-2">Centro de custo</label>
										<div class="col-md-3">
											<input name="centro_custo" class="form-control" type="text">
											<span class="help-block"></span>
										</div>
									</div>
									<div class="row form-group">
										<label class="control-label col-md-2">Endereço</label>
										<div class="col-md-9">
											<input name="endereco" class="form-control" type="text">
											<span class="help-block"></span>
										</div>
									</div>
									<div class="row form-group">
										<label class="control-label col-md-2">Cliente</label>
										<div class="col-md-3">
											<?= form_dropdown('tipo', $tipos, '', 'class="form-control"'); ?>
											<span class="help-block"></span>
										</div>
										<label class="control-label col-md-3">Valor contratual mensal</label>
										<div class="col-md-3">
											<div class="input-group">
												<span class="input-group-addon">R$</span>
												<input name="valor_contratual_mensal" class="form-control valor icom"
													   type="text">
											</div>
											<span class="help-block"></span>
										</div>
									</div>
									<div class="row form-group">
										<label class="control-label col-md-3">Valor minutos excedidos</label>
										<div class="col-md-3">
											<div class="input-group">
												<span class="input-group-addon">R$</span>
												<input name="valor_minutos_excedidos" class="form-control valor icom"
													   type="text">
											</div>
											<span class="help-block"></span>
										</div>
										<label class="control-label col-md-3">Quantidade horas contratadas</label>
										<div class="col-md-2">
											<input name="qtde_horas_contratadas"
												   class="form-control text-center hora icom" type="text">
											<span class="help-block"></span>
										</div>
									</div>
									<hr>
									<div class="row">
										<div class="col-md-6">
											<h4>Contato principal</h4>
											<div class="row form-group">
												<label class="control-label col-md-2">Nome</label>
												<div class="col-md-9">
													<input name="contato_principal" class="form-control"
														   type="text">
													<span class="help-block"></span>
												</div>
											</div>
											<div class="row form-group">
												<label class="control-label col-md-2">Telefone</label>
												<div class="col-md-9">
													<input name="telefone_contato_principal" class="form-control"
														   type="text">
													<span class="help-block"></span>
												</div>
											</div>
											<div class="row form-group">
												<label class="control-label col-md-2">E-mail</label>
												<div class="col-md-9">
													<input name="email_contato_principal" class="form-control"
														   type="text">
													<span class="help-block"></span>
												</div>
											</div>
											<div class="row form-group">
												<label class="control-label col-md-2">Cargo</label>
												<div class="col-md-9">
													<input name="cargo_contato_principal" class="form-control"
														   type="text">
													<span class="help-block"></span>
												</div>
											</div>
										</div>
										<div class="col-md-6" style="border-left:1px solid #eee;">
											<h4>Contato secundário (faturamento)</h4>
											<div class="row form-group">
												<label class="control-label col-md-2">Nome</label>
												<div class="col-md-9">
													<input name="contato_secundario" class="form-control"
														   type="text">
													<span class="help-block"></span>
												</div>
											</div>
											<div class="row form-group">
												<label class="control-label col-md-2">Telefone</label>
												<div class="col-md-9">
													<input name="telefone_contato_secundario" class="form-control"
														   type="text">
													<span class="help-block"></span>
												</div>
											</div>
											<div class="row form-group">
												<label class="control-label col-md-2">E-mail</label>
												<div class="col-md-9">
													<input name="email_contato_secundario" class="form-control"
														   type="text">
													<span class="help-block"></span>
												</div>
											</div>
											<div class="row form-group">
												<label class="control-label col-md-2">Cargo</label>
												<div class="col-md-9">
													<input name="cargo_contato_secundario" class="form-control"
														   type="text">
													<span class="help-block"></span>
												</div>
											</div>
										</div>
									</div>
									<fieldset>
										<legend><h4>Produtos</h4></legend>
										<div class="row form-group produto">
											<input type="hidden" name="id_cliente_produto[]" value="">
											<div class="col-md-4">
												<label class="control-label">Tipo de produto <span
														class="text-danger">*</span></label>
												<?= form_dropdown('id_produto[]', ['' => 'selecione...'] + $produtos, '', 'class="form-control"'); ?>
												<span class="help-block"></span>
											</div>
											<div class="col-md-3">
												<label class="control-label">Valor pagamento/hora (intérprete) <span
														class="text-danger">*</span></label>
												<div class="input-group">
													<span class="input-group-addon">R$</span>
													<input name="valor_pagamento[]" type="text"
														   class="form-control valor">
												</div>
											</div>
											<div class="col-md-3">
												<label class="control-label">Valor faturamento/hora (empresa) </label>
												<div class="input-group">
													<span class="input-group-addon">R$</span>
													<input name="valor_faturamento[]" type="text"
														   class="form-control valor">
												</div>
											</div>
											<div class="col-sm-1 remover_produto" style="display: none;">
												<label class="control-label">&nbsp;</label>
												<button type="button" style="border-radius: 14px;"
														class="btn btn-warning btn-sm"
														onclick="removeProduto(this);">Remover
												</button>
											</div>
										</div>
										<div class="row" id="adicionar_produto">
											<div class="col-sm-2">
												<button type="button" style="border-radius: 14px;"
														class="btn btn-info btn-sm" onclick="addProduto();">
													<i class="glyphicon glyphicon-plus"></i> Adicionar produto
												</button>
											</div>
											<br>
											<br>
										</div>
									</fieldset>
								</div>
							</form>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-success" id="btnSave2" onclick="save()">Salvar</button>
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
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
		document.title = 'CORPORATE RH - LMS - Gestão Comercial: Gerenciar Clientes';
	});
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

<script>

	let save_method;
	let table;

	$('.cnpj').mask('00.000.000/0000-00');
	$('.date').mask('00/00/0000');
	$('.hora').mask('##0,00', {'reverse': true});
	$('.valor').mask('##.###.##0,00', {'reverse': true});

	$(document).ready(function () {

		table = $('#table').DataTable({
			'processing': true,
			'serverSide': true,
			'order': [],
			'iDisplayLength': 100,
			'ajax': {
				'url': '<?= site_url('icom/clientes/listar') ?>',
				'type': 'POST',
				'data': function (d) {
					d.busca = $('#estrutura').serialize();
					return d;
				}
			},
			'columnDefs': [
				{
					'width': '30%',
					'targets': [0, 1, 3]
				},
				{
					'className': 'text-nowrap',
					'targets': [2]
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

	$('#form [name="tipo"]').on('change', function () {
		$('.icom').prop('disabled', this.value !== 'I' && this.value !== 'M');
	});


	function addCliente() {
		save_method = 'add';
		$('#form')[0].reset();
		$('#form [name="id"]').val('');
		removeProduto();
		$('#form [name="tipo"]').trigger('change');
		$('.produto:last input.valor').mask('#.###.##0,00', {reverse: true});
		$('#modal_form').modal('show');
		$('.modal-title').text('Adicionar cliente');
		$('.combo_nivel1').hide();
	}


	function editCliente(id) {
		$.ajax({
			'url': '<?= site_url('icom/clientes/editar') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {'id': id},
			'beforeSend': function () {
				save_method = 'update';
				$('#form')[0].reset();
				$('.form-group').removeClass('has-error');
				$('.help-block').empty();
				removeProduto();
			},
			'success': function (json) {
				if (json.erro) {
					alert(json.erro);
					return false;
				}

				$.each(json.clientes, function (key, value) {
					$('#form [name="' + key + '"]').val(value);
				});

				$.each(json.produtos, function (i, produto) {
					if (i > 0) {
						addProduto();
					}
					$.each(produto, function (key, value) {
						$('#form [name="' + key + '[]"]:last').val(value);
					});
				});

				$('#form [name="tipo"]').trigger('change');
				$('#modal_form').modal('show');
				$('.modal-title').text('Editar cliente');
			}
		});
	}


	function addProduto() {
		var produto = $('.produto:last').html();

		$('<div class="row form-group produto">' + produto + '</div>').insertAfter('.produto:last');
		$('#form [name="id_cliente_produto[]"]:last, #form [name="id_produto[]"]:last').val('');
		$('.produto:last input.valor').mask('#.###.##0,00', {reverse: true});
		$('.remover_produto:last').show();
	}


	function removeProduto(event = null) {
		if (event) {
			var qtde_inicial_produtos = $('.produto').length;

			$(event).parents('.produto').remove();
		} else {
			$('.produto:not(:first)').remove();
		}
	}


	function reloadTable() {
		table.ajax.reload(null, false);
	}


	function save() {
		$.ajax({
			'url': '<?= site_url('icom/clientes/salvar') ?>',
			'type': 'POST',
			'data': $('#form').serialize(),
			'dataType': 'json',
			'beforeSend': function () {
				$('#btnSave, #btnSave2').text('Salvando...').attr('disabled', true);
			},
			'success': function (json) {
				if (json.status) {
					$('#modal_form').modal('hide');
					reloadTable();
				} else if (json.erro) {
					alert(json.erro);
				}
			},
			'complete': function () {
				$('#btnSave, #btnSave2').text('Salvar').attr('disabled', false);
			}
		});
	}


	function deleteCliente(id) {
		if (confirm('Deseja remover?')) {
			$.ajax({
				'url': '<?= site_url('icom/clientes/excluir') ?>',
				'type': 'POST',
				'dataType': 'json',
				'data': {'id': id},
				'success': function (json) {
					if (json.status) {
						reloadTable();
					} else if (json.erro) {
						alert(json.erro);
					}
				}
			});
		}
	}

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
