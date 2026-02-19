<?php

require_once 'header.php';

/**
 * @var int $idEmpresa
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
					<li class="active">Modelos de Centros de Custo</li>
				</ol>
				<button class="btn btn-info" onclick="addCentroCusto()"><i class="glyphicon glyphicon-plus"></i>
					Adicionar centro de custo
				</button>
				<!--<button class="btn btn-info" data-toggle="modal" data-target="#modal_import"><i
						class="glyphicon glyphicon-import"></i>
					Importar centro de custo
				</button>-->
				<br/>
				<br/>
				<table id="table" class="table table-sm table-striped" style="width: 100%; border-spacing: 0;">
					<thead>
					<tr>
						<th>Código</th>
						<th>Descrição</th>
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
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
								aria-hidden="true">&times;</span></button>
						<h3 class="modal-title">Formulário de centro de custo</h3>
					</div>
					<div class="modal-body form">
						<form action="#" id="form" class="form-horizontal">
							<input type="hidden" value="<?= $idEmpresa; ?>" name="id_empresa"/>
							<input type="hidden" value="" name="codigo_anterior"/>
							<div class="form-body">
								<div class="row form-group">
									<label class="control-label col-md-3" for="codigo">Código <span class="text-danger">*</span></label>
									<div class="col-md-3">
										<input name="codigo" id="codigo" class="form-control" type="text">
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-3" for="descricao">Descrição <span
											class="text-danger">*</span></label>
									<div class="col-md-9">
										<input name="descricao" id="descricao" class="form-control" type="text">
										<span class="help-block"></span>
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
		<!-- End Bootstrap modal -->

		<div class="modal fade" id="modal_import" role="dialog">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
								aria-hidden="true">&times;</span></button>
						<h3 class="modal-title">Importação de centros de custo</h3>
					</div>
					<div class="modal-body form">
						<form action="#" id="form_import" class="form-horizontal">
							<div class="form-body">
								<div class="row form-group">
									<div class="col-md-12">
										<label for="arquivo">Arquivo .csv <span class="text-danger">*</span></label>
										<div class="fileinput fileinput-new input-group" data-provides="fileinput">
											<div class="form-control" data-trigger="fileinput">
												<i class="glyphicon glyphicon-file fileinput-exists"></i>
												<span class="fileinput-filename"></span>
											</div>
											<div class="input-group-addon btn btn-default btn-file">
												<span class="fileinput-new">Selecionar arquivo</span>
												<span class="fileinput-exists">Alterar</span>
												<input type="file" name="arquivo" accept=".csv"/>
											</div>
											<a href="#" class="input-group-addon btn btn-default fileinput-exists"
											   data-dismiss="fileinput">Remover</a>
										</div>
									</div>
								</div>
							</div>
						</form>
					</div>
					<div class="modal-footer">
						<button type="button" id="btnImport" onclick="importar()" class="btn btn-success">Importar
						</button>
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div>

	</section>
</section>
<!--main content end-->

<?php require_once 'end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/js/bootstrap-fileinput/bootstrap-fileinput.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">
rel="stylesheet">

<!-- Js -->
<script>
	$(document).ready(function () {
		document.title = 'CORPORATE RH - LMS - Centros de Custo';
	});
</script>
<script src="<?= base_url('assets/js/bootstrap-fileinput/bootstrap-fileinput.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>

<script>

	let save_method; //for save method string
	let table;

	$(document).ready(function () {

		//datatables
		table = $('#table').DataTable({
			"info": false,
			"processing": true, //Feature control the processing indicator.
			"serverSide": true, //Feature control DataTables' server-side processing mode.
			"order": [], //Initial no order.
			"language": {
				"url": "<?= base_url('assets/datatables/lang_pt-br.json'); ?>"
			},
			// Load data for the table's content from an Ajax source
			"ajax": {
				"url": "<?= site_url('centros_custo/ajax_list/') ?>",
				"type": "POST"
			},

			//Set column definition initialisation properties.
			"columnDefs": [
				{
					width: 'auto',
					targets: [0]
				},
				{
					width: '100%',
					targets: [1],
				},
				{
					className: "text-nowrap",
					"targets": [-1], //last column
					"orderable": false, //set not orderable
					"searchable": false //set not orderable
				}
			]

		});

	});


	function addCentroCusto() {
		save_method = 'add';
		$('#form')[0].reset(); // reset form on modals
		$('[name="codigo_anterior"]').val('');
		$('.form-group').removeClass('has-error'); // clear error class
		$('.help-block').empty(); // clear error string
		$('#modal_form').modal('show'); // show bootstrap modal
		$('.modal-title').text('Adicionar centro de custo'); // Set Title to Bootstrap modal title
		$('.combo_nivel1').hide();
	}


	function editCentroCusto(id) {
		save_method = 'update';
		$('#form')[0].reset(); // reset form on modals
		$('.form-group').removeClass('has-error'); // clear error class
		$('.help-block').empty(); // clear error string

		//Ajax Load data from ajax
		$.ajax({
			url: "<?= site_url('centros_custo/ajax_edit') ?>/" + id,
			type: "GET",
			dataType: "JSON",
			success: function (data) {
				$('[name="codigo"], [name="codigo_anterior"]').val(data.codigo);
				$('[name="descricao"]').val(data.descricao);
				$('#modal_form').modal('show');
				$('.modal-title').text('Editar centro de custo'); // Set title to Bootstrap modal title

			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});

	}


	function reloadTable() {
		table.ajax.reload(null, false); //reload datatable ajax
	}


	function save() {
		$('#btnSave').text('Salvando...'); //change button text
		$('#btnSave').attr('disabled', true); //set button disable
		let url;

		if (save_method === 'add') {
			url = "<?= site_url('centros_custo/ajax_add') ?>";
		} else {
			url = "<?= site_url('centros_custo/ajax_update') ?>";
		}

		// ajax adding data to database
		$.ajax({
			url: url,
			type: "POST",
			data: $('#form').serialize(),
			dataType: "JSON",
			beforeSend: function () {
				$('#btnSave').text('Salvando...').attr('disabled', true);
			},
			success: function (data) {
				if (data.status) {
					$('#modal_form').modal('hide');
					reloadTable();
				} else if (data.error) {
					alert(data.error);
				}
			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error adding / update data');
			},
			complete: function () {
				$('#btnSave').text('Salvar').attr('disabled', false);
			}
		});
	}


	function importar() {
		$.ajax({
			url: "<?= site_url('centros_custo/ajax_import') ?>",
			type: "POST",
			data: $('#form_import').serialize(),
			dataType: "JSON",
			beforeSend: function () {
				$('#btnImport').text('Importando').attr('disabled', true);
			},
			success: function (data) {
				if (data.status) {
					$('#modal_form').modal('hide');
					reloadTable();
				} else if (data.error) {
					alert(data.error);
				}
			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error adding / update data');
			},
			complete: function () {
				$('#btnImport').text('Importar').attr('disabled', false);
			}
		});
	}


	function deleteCentroCusto(id) {
		if (confirm('Deseja remover?')) {
			// ajax delete data to database
			$.ajax({
				url: "<?= site_url('centros_custo/ajax_delete') ?>/" + id,
				type: "POST",
				dataType: "JSON",
				success: function (data) {
					//if success reload ajax table
					$('#modal_form').modal('hide');
					reloadTable();
				},
				error: function (jqXHR, textStatus, errorThrown) {
					alert('Error deleting data');
				}
			});

		}
	}

</script>

<?php require_once 'end_html.php'; ?>
