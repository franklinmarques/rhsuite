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

<br>
<div class="row">
	<div class="col-md-12">
		<div class="row">
			<div class="col-md-7">
				<button class="btn btn-info" onclick="addPeriodo1()"><i class="glyphicon glyphicon-plus"></i>
					Adicionar avaliados x avaliadores
				</button>
				<?php if ($id_usuario): ?>
					<button class="btn btn-primary" onclick="verModelos1()"><i class="glyphicon glyphicon-list-alt"></i>
						Modelos de avaliação
					</button>
				<?php endif; ?>
				<button class="btn btn-info" data-toggle="modal" data-target="#modal_periodo_obs1"><i
						class="glyphicon glyphicon-pencil"></i> Obs.
				</button>
			</div>
			<div class="col-md-5">
                <textarea id="observacoes_avaliacao_exp2_1" rows="1" class="form-control" placeholder="Observações"
						  readonly autocomplete="off"><?= $observacoes_avaliacao_exp; ?></textarea>
			</div>
		</div>
		<br/>
		<br/>
		<table id="table_periodo1" class="table table-striped table-bordered"
			   style="width: 100%; border-spacing: 0;">
			<thead>
			<tr>
				<th rowspan="2">Modelo de avaliação</th>
				<th rowspan="2">Data programada</th>
				<th colspan="2">Avaliador(a)</th>
				<th rowspan="2">Data de realização</th>
				<th rowspan="2">Ações</th>
			</tr>
			<tr>
				<th>Nome</th>
				<th>Ação</th>
			</tr>
			</thead>
			<tbody>
			</tbody>
		</table>
	</div>
</div>
<!-- page end-->

<!-- Bootstrap modal -->
<div class="modal fade" id="modal_periodo1" role="dialog">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
				</button>
				<h3 class="modal-title">Formulário de Período de Experiência 1</h3>
			</div>
			<div class="modal-body form">
				<div class="row">
					<div class="col-md-12">
						<div class="well well-sm">
							<div class="row">
								<div class="col-md-4">
									<label class="control-label">Filtrar por departamento</label>
									<?= form_dropdown('depto', $depto, '', 'class="form-control filtro input-sm"'); ?>
								</div>
								<div class="col-md-4">
									<label class="control-label">Filtrar por área</label>
									<?= form_dropdown('area', $area, '', 'class="form-control filtro input-sm"'); ?>
								</div>
								<div class="col-md-4">
									<label class="control-label">Filtrar por setor</label>
									<?= form_dropdown('setor', $setor, '', 'class="form-control filtro input-sm"'); ?>
								</div>
								<div class="col-md-4">
									<label class="control-label">Filtrar por cargo</label>
									<?= form_dropdown('cargo', $cargo, '', 'class="form-control filtro input-sm"'); ?>
								</div>
								<div class="col-md-4">
									<label class="control-label">Filtrar por função</label>
									<?= form_dropdown('funcao', $funcao, '', 'class="form-control filtro input-sm"'); ?>
								</div>
								<div class="col-md-4">
									<label>&nbsp;</label><br>
									<div class="btn-group" role="group" aria-label="...">
										<button type="button" id="limpa_filtro" class="btn btn-sm btn-default">Limpar
											filtros
										</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<form action="#" id="form_periodo1" class="form-horizontal">
					<div class="form-body">
						<?php if ($tipo == '1'): ?>
							<div class="row form-group">
								<div class="col-xs-9 alert alert-info" style="padding: 7px 12px;">
									<div class="row">
										<div class="col col-xs-6 text-center" id="data_inicio1">Data de
											início: <?= $data_inicio; ?></div>
										<div class="col col-xs-6 text-center" id="data_termino1">Data de
											término: <?= $data_termino; ?></div>
									</div>
								</div>
								<div class="col col-xs-3" style="padding-right: 0;">
									<p class="text-right">
										<button type="button" id="btnSave1" onclick="save1()" class="btn btn-success">
											Salvar
										</button>
										<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
										</button>
									</p>
								</div>
							</div>
						<?php else: ?>
							<div class="row form-group">
								<div class="col col-xs-3 col-xs-offset-9" style="padding-right: 0;">
									<p class="text-right">
										<button type="button" id="btnSavePeriodo1" onclick="savePeriodo1()"
												class="btn btn-success">Salvar
										</button>
										<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
										</button>
									</p>
								</div>
							</div>
						<?php endif; ?>

						<?php if ($tipo == '2'): ?>
							<div class="row form-group">
								<label class="control-label col-md-2">Data de início de atividades</label>
								<div class="col-md-2">
									<input name="data_atividades" id="data_atividades1" placeholder="dd/mm/aaaa"
										   class="data form-control text-center" type="text">
									<span class="help-block"></span>
								</div>
								<label class="control-label col-md-2">Data de término 1</label>
								<div class="col-md-2">
									<input name="data_final_periodo[]" id="data_final_periodo_1" readonly
										   placeholder="dd/mm/aaaa" class="data form-control text-center" type="text">
									<span class="help-block"></span>
								</div>
								<label class="control-label col-md-2">Data de término 2</label>
								<div class="col-md-2">
									<input name="data_final_periodo[]" id="data_final_periodo_2" readonly
										   placeholder="dd/mm/aaaa" class="data form-control text-center" type="text">
									<span class="help-block"></span>
								</div>
							</div>
						<?php endif; ?>
						<?php if ($id_avaliado): ?>
							<input type="hidden" value="" name="id"/>
							<input type="hidden" value="<?= $id_avaliado; ?>" name="id_avaliado"/>
							<input type="hidden" value="" name="id_avaliacao"/>
							<div class="row form-group">
								<label class="control-label col-md-2">Modelo de avaliação </label>
								<div class="col-md-6">
									<?= form_dropdown('id_modelo', $id_modelo, '', 'class="form-control"') ?>
								</div>
								<label class="control-label col-md-2">Intervalo 1ª avaliação</label>
								<div class="col-md-2">
									<input name="intervalo_avaliacao[]" id="intervalo_avaliacao_1"
										   class="form-control" type="number">
									<span class="help-block"></span>
								</div>
							</div>
						<?php else: ?>
							<input type="hidden" value="" name="id"/>
							<input type="hidden" value="<?= $id_modelo; ?>" name="id_modelo"/>
							<input type="hidden" value="<?= $id_avaliacao; ?>" name="id_avaliacao"/>
							<div class="row form-group">
								<label class="control-label col-md-2">Colaborador avaliado</label>
								<div class="col-md-6">
									<?= form_dropdown('id_avaliado', $colaboradores, '', 'id="id_avaliado1" class="form-control"') ?>
								</div>
								<label class="control-label col-md-2">Intervalo 1ª avaliação</label>
								<div class="col-md-2">
									<input name="intervalo_avaliacao[]" id="intervalo_avaliacao_1"
										   class="form-control" type="number">
									<span class="help-block"></span>
								</div>
							</div>
						<?php endif; ?>
						<?php if ($tipo == '2'): ?>
							<div class="row form-group">
								<label class="control-label col-md-2">Supervisor(a)</label>
								<div class="col-md-6">
									<?= form_dropdown('id_supervisor', $colaboradores, '', 'id="id_supervisor1" class="form-control"') ?>
								</div>
								<label class="control-label col-md-2">Intervalo 2ª avaliação</label>
								<div class="col-md-2">
									<input name="intervalo_avaliacao[]" id="intervalo_avaliacao_2"
										   class="form-control" type="number">
									<span class="help-block"></span>
								</div>
							</div>
						<?php endif; ?>
						<div class="row form-group avaliador">
							<input type="hidden" value="" name="id_avaliador[]"/>
							<label class="control-label col-md-2">Avaliador(a) 1</label>
							<div class="col-md-6">
								<?= form_dropdown('avaliador[]', $colaboradores, '', 'class="form-control"') ?>
							</div>
							<label class="control-label col-md-2">Data 1&ordf; avaliação</label>
							<div class="col-md-2">
								<input name="data_avaliacao[]" placeholder="dd/mm/aaaa" readonly
									   class="data form-control data_avaliacao text-center" type="text">
								<span class="help-block"></span>
							</div>
						</div>
						<div class="row form-group avaliador">
							<input type="hidden" value="" name="id_avaliador[]"/>
							<label class="control-label col-md-2">Avaliador(a) 2</label>
							<div class="col-md-6">
								<?= form_dropdown('avaliador[]', $colaboradores, '', 'class="form-control"') ?>
							</div>
							<label class="control-label col-md-2">Data 2&ordf; avaliação</label>
							<div class="col-md-2">
								<input name="data_avaliacao[]" placeholder="dd/mm/aaaa" readonly
									   class="data form-control data_avaliacao text-center" type="text">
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

<div class="modal fade" id="modal_periodo_obs1" role="dialog">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>
				</button>
				<h3 class="modal-title">Editar observações 1</h3>
			</div>
			<div class="modal-body form">
				<div class="row">
					<div class="form-group">
						<div class="col-sm-10 col-sm-offset-1">
                            <textarea id="observacoes_avaliacao_exp1" rows="3"
									  class="form-control"><?= $observacoes_avaliacao_exp; ?></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" id="btnSavePeriodoObs1" onclick="savePeriodoObs1()" class="btn btn-success">
					Salvar
				</button>
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
			</div>
		</div><!-- /.modal-content -->
	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!-- End Bootstrap modal -->

<script>

	let table_periodo1;
	let save_method_periodo1; //for save method string
	let avaliado1, supervisor1, avaliador1_1, avaliador1_2;

	$('.data').mask('00/00/0000');

	var id_avaliado1 = <?= ($id_avaliado ? 'true' : 'false') ?>;

	//datatables
	table_periodo1 = $('#table_periodo1').DataTable({
		"processing": true, //Feature control the processing indicator.
		"serverSide": true, //Feature control DataTables' server-side processing mode.
		"language": {
			"url": "<?= base_url('assets/datatables/lang_pt-br.json'); ?>"
		},
		// Load data for the table's content from an Ajax source
		"ajax": {
			"url": "<?= site_url('avaliacaoexp/ajax_avaliado_simplificado/' . $id_usuario) ?>",
			"type": "POST"
		},
		//Set column definition initialisation properties.
		"columnDefs": [
			{
				width: '50%',
				targets: [0, 2]
			},
			{
				className: "text-nowrap",
				"targets": [-1], //last column
				"orderable": false, //set not orderable
				"searchable": false //set not orderable
			}
		],
		rowsGroup: [-1, 0]
	});

	$('#form_periodo1 #data_atividades1').on('change', function () {
		const str = this.value.split('/');
		const dateStr = this.value.replace(/(\d{2})\/(\d{2})\/(\d{4})/, '$2/$1/$3');
		const date = new Date(dateStr);

		if ((isNaN(date.getDate()) || parseInt(str[0]) !== date.getDate())) {
			$('#form_periodo1 .data_avaliacao').val('');
			return false;
		}

		const date1 = new Date(dateStr);
		date1.setDate(date.getDate() + 44);
		$('#form_periodo1 #data_final_periodo_1').val(('0' + date1.getDate()).slice(-2) + '/' + ('0' + (date1.getMonth() + 1)).slice(-2) + '/' + date1.getFullYear());
		preencherIntervalo1($('#intervalo_avaliacao_1').val());

		const date2 = new Date(dateStr);
		date2.setDate(date.getDate() + 89);
		$('#form_periodo1 #data_final_periodo_2').val(('0' + date2.getDate()).slice(-2) + '/' + ('0' + (date2.getMonth() + 1)).slice(-2) + '/' + date2.getFullYear());
		preencherIntervalo2($('#intervalo_avaliacao_2').val());
	});

	$('#intervalo_avaliacao_1').on('change', function () {
		preencherIntervalo1(this.value);
	});

	$('#intervalo_avaliacao_2').on('change', function () {
		preencherIntervalo2(this.value);
	});

	function preencherIntervalo1(val) {
		const str = $('#data_atividades1').val().split('/');
		const dateStr = $('#data_atividades1').val().replace(/(\d{2})\/(\d{2})\/(\d{4})/, '$2/$1/$3');
		const date = new Date(dateStr);
		if ((isNaN(date.getDate()) || parseInt(str[0]) !== date.getDate())) {
			$('#form_periodo1 .data_avaliacao:eq(0)').val('');
			return false;
		}
		let intervaloAvaliacao = parseInt(val);
		if (isNaN(intervaloAvaliacao)) {
			intervaloAvaliacao = 0;
		}
		date.setDate(date.getDate() + intervaloAvaliacao);
		$('#form_periodo1 .data_avaliacao:eq(0)').val(('0' + date.getDate()).slice(-2) + '/' + ('0' + (date.getMonth() + 1)).slice(-2) + '/' + date.getFullYear());

	}

	function preencherIntervalo2(val) {
		const str = $('#data_atividades1').val().split('/');
		const dateStr = $('#data_atividades1').val().replace(/(\d{2})\/(\d{2})\/(\d{4})/, '$2/$1/$3');
		const date = new Date(dateStr);
		if ((isNaN(date.getDate()) || parseInt(str[0]) !== date.getDate())) {
			$('#form_periodo1 .data_avaliacao:eq(1)').val('');
			return false;
		}
		let intervaloAvaliacao = parseInt(val);
		if (isNaN(intervaloAvaliacao)) {
			intervaloAvaliacao = 0;
		}
		date.setDate(date.getDate() + intervaloAvaliacao);
		$('#form_periodo1 .data_avaliacao:eq(1)').val(('0' + date.getDate()).slice(-2) + '/' + ('0' + (date.getMonth() + 1)).slice(-2) + '/' + date.getFullYear());
	}

	$('#form_periodo1 #id_avaliado1').on('change', function () {
		avaliado1 = $(this).val();
	});

	$('#form_periodo1 #id_supervisor1').on('change', function () {
		supervisor1 = $(this).val();
	});

	$('#form_periodo1 .avaliador:eq(0) select[name="avaliador[]"]').on('change', function () {
		avaliador1_1 = $(this).val();
	});

	$('#form_periodo1 .avaliador:eq(1) select[name="avaliador[]"]').on('change', function () {
		avaliador1_2 = $(this).val();
	});

	$('#modal_periodo1 .filtro').on('change', function () {
		montarEstruturaPeriodo1();
	});

	$('#modal_periodo1 #limpa_filtro1').on('click', function () {
		$('#modal_periodo1 .filtro').val('');
		montarEstruturaPeriodo1();
	});


	function montarEstruturaPeriodo1() {
		const data = $('#modal_periodo1 .filtro').serialize();
		$.ajax({
			'url': '<?= site_url('avaliacaoexp_avaliados/montar_estrutura') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': data,
			'beforeSend': function () {
				$('#modal_periodo1 .filtro').prop('disabled', true);
			},
			'success': function (json) {
				$.each(json, function (key, value) {
					$('#modal_periodo1 .filtro[name="' + key + '"]').html(value);
				});
				$('#modal_periodo1 .filtro').prop('disabled', false);
				filtraParticipantes1();
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
				$('#modal_periodo1 .filtro').prop('disabled', false);
			}
		});
	}


	function filtraParticipantes1() {
		$.ajax({
			url: "<?= site_url('avaliacaoexp_avaliados/ajax_avaliadores') ?>",
			type: "POST",
			dataType: "JSON",
			data: $('#modal_periodo1 .filtro').serialize(),
			success: function (json) {
				$('#form_periodo1 #id_avaliado1').html(json.avaliado);
				if ($('#form_periodo1 #id_avaliado1 option[value="' + avaliado1 + '"]').length > 0) {
					$('#form_periodo1 #id_avaliado1').val(avaliado1);
				} else {
					$('#form_periodo1 #id_avaliado1').val('');
				}
				if (save_method_periodo1 === 'update') {
					$('#form_periodo1 [name="avaliado"] option').prop('disabled', true);
					$('#form_periodo1 [name="avaliado"] option:selected').prop('disabled', false);
				} else {
					$('#form_periodo1 [name="avaliado"] option').prop('disabled', false);
				}

				$('#form_periodo1 #id_supervisor1').html(json.supervisor);
				if ($('#form_periodo1 #id_supervisor1 option[value="' + supervisor1 + '"]').length > 0) {
					$('#form_periodo1 #id_supervisor1').val(supervisor1);
				} else {
					$('#form_periodo1 #id_supervisor1').val('');
				}

				$('#form_periodo1 .avaliador').find('select[name="avaliador[]"]').html(json.avaliador);
				if ($('#form_periodo1 .avaliador:eq(0) select[name="avaliador[]"] option[value="' + avaliador1_1 + '"]').length > 0) {
					$('#form_periodo1 .avaliador:eq(0) select[name="avaliador[]"]').val(avaliador1_1);
				} else {
					$('#form_periodo1 .avaliador:eq(0) select[name="avaliador[]"]').val('');
				}
				if ($('#form_periodo1 .avaliador:eq(1) select[name="avaliador[]"] option[value="' + avaliador1_2 + '"]').length > 0) {
					$('#form_periodo1 .avaliador:eq(1) select[name="avaliador[]"]').val(avaliador1_2);
				} else {
					$('#form_periodo1 .avaliador:eq(1) select[name="avaliador[]"]').val('');
				}
			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			},
			'complete': function () {
				$('#modal_periodo1 .filtro').prop('disabled', false);
			}
		});
	}


	function addPeriodo1() {
		save_method_periodo1 = 'add';
		avaliado1 = '';
		supervisor1 = '';
		avaliador1_1 = '';
		avaliador1_2 = '';
		$('#form_periodo1')[0].reset(); // reset form on modals
		if (id_avaliado1 === true) {
			$('#form_periodo1 input[type="hidden"]:not([name="id_avaliado"])').val(''); // reset hidden input form on modals
		} else {
			$('#form_periodo1 input[type="hidden"]:not([name="id_modelo"], [name="id_avaliacao"])').val(''); // reset hidden input form on modals
		}
		$('.form-group').removeClass('has-error'); // clear error class
		$('.help-block').empty(); // clear error string
		$('#modal_periodo1').modal('show');
		$('.modal-title').text('Adicionar avaliado e avaliadores 1'); // Set title to Bootstrap modal title
		$('.combo_nivel1').hide();
	}


	function editAvaliado1(id) {
		save_method_periodo1 = 'update';
		$('#form_periodo1')[0].reset(); // reset form on modals
		$('#form_periodo1 input[type="hidden"]:not([name="id_avaliacao"])').val(''); // reset hidden input form on modals
		$('.form-group').removeClass('has-error'); // clear error class
		$('.help-block').empty(); // clear error string

		//Ajax Load data from ajax
		$.ajax({
			url: "<?= site_url('avaliacaoexp_avaliados/ajax_edit') ?>/" + id,
			type: "GET",
			dataType: "JSON",
			success: function (data) {
				$('#form_periodo1 [name="id"]').val(data.id);
				$('#form_periodo1 [name="id_modelo"]').val(data.id_modelo);
				$('#form_periodo1 [name="id_avaliado"]').val(data.id_avaliado);
				$('#form_periodo1 [name="id_supervisor"]').val(data.id_supervisor);
				$('#form_periodo1 [name="data_atividades"]').val(data.data_atividades);
				$('#form_periodo1 [name="intervalo_entre_avaliacoes"]').val(data.intervalo_entre_avaliacoes);
				$('#form_periodo1 [name="id_avaliacao"]').val(data.id_avaliacao);

				$(data.avaliadores).each(function (index, field) {
					$('#form_periodo1 .avaliador:eq(' + index + ') input[name="id_avaliador[]"]').val(field.id);
					$('#form_periodo1 .avaliador:eq(' + index + ') select[name="avaliador[]"]').val(field.id_avaliador);
					$('#form_periodo1 .avaliador:eq(' + index + ') input[name="data_avaliacao[]"]').val(field.data_avaliacao);
					$('#form_periodo1 #data_final_periodo_' + (index + 1)).val(field.data_final_periodo);
					$('#form_periodo1 #intervalo_avaliacao_' + (index + 1)).val(field.intervalo_avaliacao);
				});
				$('.filtro').val('');
				avaliado1 = $('#form_periodo1 #id_avaliado1').val();
				supervisor1 = $('#form_periodo1 #id_supervisor1').val();
				avaliador1_1 = $('#form_periodo1 .avaliador:eq(0) select[name="avaliador[]"]').val();
				avaliador1_2 = $('#form_periodo1 .avaliador:eq(1) select[name="avaliador[]"]').val();

				$('#modal_periodo1').modal('show');
				$('.modal-title').text('Editar  avaliado e avaliadores 1'); // Set title to Bootstrap modal title
			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});
	}


	function savePeriodo1() {
		$('#btnSavePeriodo1').text('Salvando...'); //change button text
		$('#btnSavePeriodo1').attr('disabled', true); //set button disable
		let url;
		if (save_method_periodo1 === 'add') {
			url = "<?= site_url('avaliacaoexp_avaliados/ajax_add') ?>";
		} else {
			url = "<?= site_url('avaliacaoexp_avaliados/ajax_update') ?>";
		}

		// ajax adding data to database
		$.ajax({
			url: url,
			type: "POST",
			data: $('#form_periodo1').serialize(),
			dataType: "JSON",
			success: function (data) {
				if (data.status) //if success close modal and reload ajax table
				{
					$('#modal_periodo1').modal('hide');
					reloadTablePeriodo1();
					// notificar(data.avaliacao);
				}

				$('#btnSavePeriodo1').text('Salvar'); //change button text
				$('#btnSavePeriodo1').attr('disabled', false); //set button enable
			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Error adding / update data');
				$('#btnSavePeriodo1').text('Salvar'); //change button text
				$('#btnSavePeriodo1').attr('disabled', false); //set button enable
			}
		});
	}


	function deleteAvaliado1(id) {
		if (confirm('Deseja remover?')) {
			// ajax delete data to database
			$.ajax({
				url: "<?= site_url('avaliacaoexp_avaliados/ajax_delete') ?>/" + id,
				type: "POST",
				dataType: "JSON",
				success: function (data) {
					//if success reload ajax table
					reloadTablePeriodo1();
					// notificar1(data.avaliacao);
				},
				error: function (jqXHR, textStatus, errorThrown) {
					alert('Error deleting data');
				}
			});
		}
	}


	function reloadTablePeriodo1() {
		table_periodo1.ajax.reload(null, false);
	}


	function notificarAvaliador1(id = null) {
		$.ajax({
			url: "<?= site_url('avaliacaoexp_avaliados/notificar_avaliador') ?>",
			type: "POST",
			data: {id: id},
			dataType: "JSON",
			success: function (data) {
				if (data.status) {
					alert('Notificação enviada com sucesso');
				}
			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Erro ao notificar colaboradores');
			}
		});
	}


	function savePeriodoObs1(id = null) {
		$('#btnSavePeriodoObs1').text('Salvando...').attr('disabled', true); //change button text
		$.ajax({
			url: "<?= site_url('funcionario/salvar_observacoes_avaliacao_exp') ?>",
			type: "POST",
			data: {
				id: <?= $id_usuario ?>,
				observacoes_avaliacao_exp: $('#observacoes_avaliacao_exp').val()
			},
			dataType: "json",
			success: function (json) {
				$('#btnSavePeriodoObs1').text('Salvar').attr('disabled', false); //change button text
				if (json.status) {
					$('#observacoes_avaliacao_exp2_1').val($('#observacoes_avaliacao_exp1').val());
					$('#modal_periodo_obs1').modal('hide');
				}
			},
			error: function (jqXHR, textStatus, errorThrown) {
				alert('Erro ao notificar colaboradores');
				$('#btnSavePeriodoObs1').text('Salvar').attr('disabled', false); //change button text
			}
		});
	}


	function verModelos1() {
		location.href = "<?= site_url('avaliacaoexp_modelos/gerenciar/3'); ?>";
	}

</script>
