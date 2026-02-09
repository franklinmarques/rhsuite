<?php

require_once APPPATH . 'views/header.php';

/**
 * @var object $row
 * @var array $deptos
 * @var array $area_cliente
 * @var array $setor_unidade
 * @var array $contratos
 * @var array $depto
 * @var array $area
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
					<li class="active">Gerenciar contratos</li>
				</ol>
				<button class="btn btn-info" onclick="addContrato()"><i class="glyphicon glyphicon-plus"></i>
					Adicionar contrato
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
										<?= form_dropdown('busca[id_depto]', $deptos, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
									</div>
									<div class="col-md-3">
										<label class="control-label">Filtrar por área/cliente</label>
										<?= form_dropdown('busca[id_area]', $area_cliente, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
									</div>
									<div class="col-md-3">
										<label class="control-label">Filtrar por setor/unidade</label>
										<?= form_dropdown('busca[id_setor]', $setor_unidade, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
									</div>
									<div class="col-md-2">
										<label class="control-label">Filtrar por contrato</label>
										<?= form_dropdown('busca[contrato]', $contratos, '', 'class="form-control input-sm filtro"'); ?>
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
						<th>Cliente</th>
						<th>Departamento/Área</th>
						<th>Contrato</th>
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
						<h3 class="modal-title">Editar contrato</h3>
					</div>
					<div class="modal-body form">
						<form action="#" id="form" class="form-horizontal">
							<input type="hidden" value="" name="id"/>
							<div class="form-body">
								<div class="row form-group">
									<label for="nome" class="control-label col-md-3">Cliente</label>
									<div class="col-md-8">
										<input name="nome" id="nome"
											   placeholder="Nome do cliente (tamanho máx. de 100 caracteres)"
											   class="form-control" type="text" size="100">
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-3">Departamento</label>
									<div class="col-md-8">
										<?= form_dropdown('id_depto', $depto, '', 'id="depto" class="estrutura form-control"'); ?>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-3">Área</label>
									<div class="col-md-8">
										<?= form_dropdown('id_area', $area, '', 'id="area" class="estrutura form-control"'); ?>
									</div>
								</div>
								<div class="row form-group">
									<label for="contrato" class="control-label col-md-3">Contrato</label>
									<div class="col-md-8">
										<input name="contrato" placeholder="Nome do contrato" id="contrato"
											   class="form-control" type="text" size="100">
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-3">Gestor(a)</label>
									<div class="col-md-8">
										<?= form_dropdown('id_usuario', $usuarios, '', 'id="id_usuario" class="form-control"'); ?>
									</div>
								</div>
								<div class="row form-group">
									<label for="data_assinatura" class="control-label col-md-3">Data assinatura</label>
									<div class="col-md-3">
										<input type="text" class="date form-control text-center"
											   name="data_assinatura" id="data_assinatura" value=""
											   placeholder="dd/mm/yyyy">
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

		<!-- Bootstrap modal -->
		<div class="modal fade" id="modal_unidades" role="dialog">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
								aria-hidden="true">&times;</span></button>
						<h3 class="modal-title">Gerenciar unidades/setores</h3>
					</div>
					<div class="modal-body form">
						<div class="row">
							<div class="col-md-2 text-right"><strong>Contrato:</strong></div>
							<div class="col-md-9">
								<span id="unidade_contrato"></span>
							</div>
						</div>
						<div class="row">
							<div class="col-md-2 text-right"><strong>Cliente:</strong></div>
							<div class="col-md-9">
								<span id="unidade_cliente"></span>
							</div>
						</div>
						<div class="row">
							<div class="col-md-2 text-right"><strong>Departamento:</strong></div>
							<div class="col-md-9">
								<span id="unidade_depto"></span>
							</div>
						</div>
						<div class="row">
							<div class="col-md-2 text-right"><strong>Área:</strong></div>
							<div class="col-md-9">
								<span id="unidade_area"></span>
							</div>
						</div>
						<hr style="margin-top: 10px; margin-bottom: 0;">
						<form action="#" id="form_unidades" class="form-horizontal">
							<input type="hidden" value="" name="id_contrato"/>
							<div class="form-body">
								<div class="row form-group">
									<?= form_multiselect('id_setor[]', [], [], 'size="10" id="unidades" class="demo2"') ?>
								</div>
							</div>
						</form>
					</div>
					<div class="modal-footer">
						<button type="button" id="btnSaveUnidades" onclick="saveUnidades()"
								class="btn btn-success">Salvar
						</button>
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div><!-- /.modal -->


		<!-- Bootstrap modal -->
		<div class="modal fade" id="modal_servicos" role="dialog">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
								aria-hidden="true">&times;</span></button>
						<h3 class="modal-title">Gerenciar serviços</h3>
					</div>
					<div class="modal-body form">
						<div class="row">
							<div class="col-sm-9">
								<div class="row">
									<div class="col-md-3 text-right"><strong>Contrato:</strong></div>
									<div class="col-md-9">
										<span id="servicos_contrato"></span>
									</div>
								</div>
								<div class="row">
									<div class="col-md-3 text-right"><strong>Cliente:</strong></div>
									<div class="col-md-9">
										<span id="servicos_cliente"></span>
									</div>
								</div>
								<div class="row">
									<div class="col-md-3 text-right"><strong>Departamento:</strong></div>
									<div class="col-md-9">
										<span id="servicos_depto"></span>
									</div>
								</div>
								<div class="row">
									<div class="col-md-3 text-right"><strong>Área:</strong></div>
									<div class="col-md-9">
										<span id="servicos_area"></span>
									</div>
								</div>
							</div>
							<div class="col-sm-3">
								<button type="button" id="btnSaveServicos" onclick="saveServicos()"
										class="btn btn-success">Salvar
								</button>
								<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
							</div>
						</div>
						<hr>
						<form action="#" id="form_servicos_compartilhados" class="form_servicos form-horizontal"
							  autocomplete="off">
							<input type="hidden" name="id_contrato" value="">
							<div class="row form-group">
								<label class="control-label col-md-3"><strong>Mês/ano reajuste
										existentes</strong></label>
								<div class="col-md-2">
									<?= form_dropdown('id_reajuste', ['' => 'selecione...'], '', 'id="id_reajuste" class="form-control"'); ?>
								</div>
								<label for="data_reajuste" class="control-label col-md-3"><strong>Mês/ano novo
										reajuste</strong></label>
								<div class="col-md-2">
									<input name="data_reajuste" id="data_reajuste" placeholder="mm/aaaa"
										   class="form-control text-center mes_ano" type="text">
								</div>
							</div>
							<hr>
							<div class="row form-group">
								<div class="col-md-8 col-md-offset-1">
									<h4>Serviços compartilhados</h4>
								</div>
								<div class="col-md-2">
									<h4>Valor (R$)</h4>
								</div>
							</div>
							<div class="row form-group">
								<input type="hidden" name="id[]" value="">
								<div class="col-md-8 col-md-offset-1">
									<label for="descricao_compartilhada_1">Serviço 1</label>
									<input name="descricao[]" id="descricao_compartilhada_1"
										   class="form-control input-sm" type="text">
								</div>
								<div class="col-md-2">
									<label for="valor_compartilhado_1">Valor</label>
									<input name="valor[]" id="valor_compartilhado_1"
										   class="valor form-control input-sm text-right" type="text">
								</div>
							</div>
							<div class="row form-group">
								<input type="hidden" name="id[]" value="">
								<div class="col-md-8 col-md-offset-1">
									<label for="descricao_compartilhada_2">Serviço 2</label>
									<input name="descricao[]" id="descricao_compartilhada_2"
										   class="form-control input-sm" type="text">
								</div>
								<div class="col-md-2">
									<label for="valor_compartilhado_2">Valor</label>
									<input name="valor[]" id="valor_compartilhado_2"
										   class="valor form-control input-sm text-right" type="text">
								</div>
							</div>
							<div class="row form-group">
								<input type="hidden" name="id[]" value="">
								<div class="col-md-8 col-md-offset-1">
									<label for="descricao_compartilhada_3">Serviço 3</label>
									<input name="descricao[]" id="descricao_compartilhada_3"
										   class="form-control input-sm" type="text">
								</div>
								<div class="col-md-2">
									<label for="valor_compartilhado_3">Valor</label>
									<input name="valor[]" id="valor_compartilhado_3"
										   class="valor form-control input-sm text-right" type="text">
								</div>
							</div>
							<div class="row form-group">
								<input type="hidden" name="id[]" value="">
								<div class="col-md-8 col-md-offset-1">
									<label for="descricao_compartilhada_4">Serviço 4</label>
									<input name="descricao[]" id="descricao_compartilhada_4"
										   class="form-control input-sm" type="text">
								</div>
								<div class="col-md-2">
									<label for="valor_compartilhado_4">Valor</label>
									<input name="valor[]" id="valor_compartilhado_4"
										   class="valor form-control input-sm text-right" type="text">
								</div>
							</div>
						</form>
						<hr>
						<form action="#" id="form_servicos_nao_compartilhados" class="form_servicos form-horizontal"
							  autocomplete="off">
							<div class="row form-group">
								<div class="col-md-8 col-md-offset-1">
									<h4>Serviços não compartilhados</h4>
								</div>
								<div class="col-md-2">
									<h4>Valor (R$)</h4>
								</div>
							</div>
							<div class="row form-group">
								<input type="hidden" name="id[]" value="">
								<div class="col-md-8 col-md-offset-1">
									<label for="descricao_nao_compartilhada_1">Serviço 1</label>
									<input name="descricao[]" id="descricao_nao_compartilhada_1"
										   class="form-control input-sm" type="text">
								</div>
								<div class="col-md-2">
									<label for="valor_nao_compartilhado_1">Valor</label>
									<input name="valor[]" id="valor_nao_compartilhado_1"
										   class="valor form-control input-sm text-right" type="text">
								</div>
							</div>
							<div class="row form-group">
								<input type="hidden" name="id[]" value="">
								<div class="col-md-8 col-md-offset-1">
									<label for="descricao_nao_compartilhada_2">Serviço 2</label>
									<input name="descricao[]" id="descricao_nao_compartilhada_2"
										   class="form-control input-sm" type="text">
								</div>
								<div class="col-md-2">
									<label for="valor_nao_compartilhado_2">Valor</label>
									<input name="valor[]" id="valor_nao_compartilhado_2"
										   class="valor form-control input-sm text-right" type="text">
								</div>
							</div>
							<div class="row form-group">
								<input type="hidden" name="id[]" value="">
								<div class="col-md-8 col-md-offset-1">
									<label for="descricao_nao_compartilhada_3">Serviço 3</label>
									<input name="descricao[]" id="descricao_nao_compartilhada_3"
										   class="form-control input-sm" type="text">
								</div>
								<div class="col-md-2">
									<label for="valor_nao_compartilhado_3">Valor</label>
									<input name="valor[]" id="valor_nao_compartilhado_3"
										   class="valor form-control input-sm text-right" type="text">
								</div>
							</div>
							<div class="row form-group">
								<input type="hidden" name="id[]" value="">
								<div class="col-md-8 col-md-offset-1">
									<label for="descricao_nao_compartilhada_4">Serviço 4</label>
									<input name="descricao[]" id="descricao_nao_compartilhada_4"
										   class="form-control input-sm" type="text">
								</div>
								<div class="col-md-2">
									<label for="valor_nao_compartilhado_4">Valor</label>
									<input name="valor[]" id="valor_nao_compartilhado_4"
										   class="valor form-control input-sm text-right" type="text">
								</div>
							</div>
						</form>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div><!-- /.modal -->

		<!-- Bootstrap modal -->
		<div class="modal fade" id="modal_reajuste" role="dialog">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
								aria-hidden="true">&times;</span></button>
						<h3 class="modal-title">Gerenciar reajuste</h3>
					</div>
					<div class="modal-body form">
						<div class="row">
							<div class="col-md-3 text-right"><strong>Contrato:</strong></div>
							<div class="col-md-8">
								<span id="reajuste_contrato"></span>
							</div>
						</div>
						<div class="row">
							<div class="col-md-3 text-right"><strong>Cliente:</strong></div>
							<div class="col-md-8">
								<span id="reajuste_cliente"></span>
							</div>
						</div>
						<div class="row">
							<div class="col-md-3 text-right"><strong>Departamento:</strong></div>
							<div class="col-md-8">
								<span id="reajuste_depto"></span>
							</div>
						</div>
						<div class="row">
							<div class="col-md-3 text-right"><strong>Área:</strong></div>
							<div class="col-md-8">
								<span id="reajuste_area"></span>
							</div>
						</div>
						<hr>
						<div class="row">
							<div class="col col-sm-10 col-sm-offset-1">
								<span class="text-danger" style="font-weight: bold;">Obs: Para EMTU - Passe escolar utilizar direto o valor unitário de cada carteira a ser faturada dividido por 100.<br>Exemplo: R$4,70 >> 0,047</span>
							</div>
						</div>
						<form action="#" id="form_reajuste" class="form-horizontal">
							<input type="hidden" id="id_contrato_reajuste" name="id_contrato" value="">
							<div class="form-body">
								<div class="row form-group">
									<input type="hidden" name="id[]" value="">
									<label class="control-label col-md-2"><strong>1º Índice</strong></label>
									<label for="data_reajuste_1" class="control-label col-md-1">Data</label>
									<div class="col-md-3">
										<input name="data_reajuste[]" id="data_reajuste_1" placeholder="dd/mm/aaaa"
											   class="data_reajuste form-control text-center" type="text">
									</div>
									<label for="valor_indice_1" class="control-label col-md-1">Valor</label>
									<div class="col-md-4">
										<div class="input-group">
											<input name="valor_indice[]" id="valor_indice_1"
												   class="form-control text-right valor" type="text" min="0"
												   max="9999999999.99999999" step="0.00000001">
											<span class="input-group-addon" id="basic-addon1">%</span>
										</div>
									</div>
								</div>
								<hr style="margin-top: 0; margin-bottom: 10px;">
								<div class="row form-group">
									<input type="hidden" name="id[]" value="">
									<label class="control-label col-md-2"><strong>2º Índice</strong></label>
									<label for="data_reajuste_2" class="control-label col-md-1">Data</label>
									<div class="col-md-3">
										<input name="data_reajuste[]" id="data_reajuste_2" placeholder="dd/mm/aaaa"
											   class="data_reajuste form-control text-center" type="text">
									</div>
									<label for="valor_indice_2" class="control-label col-md-1">Valor</label>
									<div class="col-md-4">
										<div class="input-group">
											<input name="valor_indice[]" id="valor_indice_2"
												   class="form-control text-right valor" type="text" min="0"
												   max="9999999999.99999999" step="0.00000001">
											<span class="input-group-addon" id="basic-addon2">%</span>
										</div>
									</div>
								</div>

								<hr style="margin-top: 0; margin-bottom: 10px;">
								<div class="row form-group">
									<input type="hidden" name="id[]" value="">
									<label class="control-label col-md-2"><strong>3º Índice</strong></label>
									<label for="data_reajuste_3" class="control-label col-md-1">Data</label>
									<div class="col-md-3">
										<input name="data_reajuste[]" id="data_reajuste_3" placeholder="dd/mm/aaaa"
											   class="data_reajuste form-control text-center" type="text">
									</div>
									<label for="valor_indice_3" class="control-label col-md-1">Valor</label>
									<div class="col-md-4">
										<div class="input-group">
											<input name="valor_indice[]" id="valor_indice_3"
												   class="form-control text-right valor" type="text" min="0"
												   max="9999999999.99999999" step="0.00000001">
											<span class="input-group-addon" id="basic-addon3">%</span>
										</div>
									</div>
								</div>

								<hr style="margin-top: 0; margin-bottom: 10px;">
								<div class="row form-group">
									<input type="hidden" name="id[]" value="">
									<label class="control-label col-md-2"><strong>4º Índice</strong></label>
									<label for="data_reajuste_4" class="control-label col-md-1">Data</label>
									<div class="col-md-3">
										<input name="data_reajuste[]" id="data_reajuste_4" placeholder="dd/mm/aaaa"
											   class="data_reajuste form-control text-center" type="text">
									</div>
									<label for="valor_indice_4" class="control-label col-md-1">Valor</label>
									<div class="col-md-4">
										<div class="input-group">
											<input name="valor_indice[]" id="valor_indice_4"
												   class="form-control text-right valor" type="text" min="0"
												   max="9999999999.99999999" step="0.00000001">
											<span class="input-group-addon" id="basic-addon4">%</span>
										</div>
									</div>
								</div>

								<hr style="margin-top: 0; margin-bottom: 10px;">
								<div class="row form-group">
									<input type="hidden" name="id[]" value="">
									<label class="control-label col-md-2"><strong>5º Índice</strong></label>
									<label for="data_reajuste_5" class="control-label col-md-1">Data</label>
									<div class="col-md-3">
										<input name="data_reajuste[]" id="data_reajuste_5" placeholder="dd/mm/aaaa"
											   class="data_reajuste form-control text-center" type="text">
									</div>
									<label for="valor_indice_5" class="control-label col-md-1">Valor</label>
									<div class="col-md-4">
										<div class="input-group">
											<input name="valor_indice[]" id="valor_indice_5"
												   class="form-control text-right valor" type="text" min="0"
												   max="9999999999.99999999" step="0.00000001">
											<span class="input-group-addon" id="basic-addon5">%</span>
										</div>
									</div>
								</div>

							</div>
						</form>
					</div>
					<div class="modal-footer">
						<button type="button" id="btnSaveReajuste" onclick="saveReajustes()"
								class="btn btn-success">Salvar
						</button>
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
<link href="<?= base_url('assets/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') ?>"
	  rel="stylesheet">
<link href="<?= base_url('assets/bootstrap-duallistbox/bootstrap-duallistbox.css') ?>" rel="stylesheet">

<!-- Js -->
<script>
	$(document).ready(function () {
		document.title = 'CORPORATE RH - LMS - Gerenciar funcionários';
	});</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

<script>

	let save_method;
	let table;
	let avaliadores;

	$('#data_assinatura, .data_reajuste').mask('00/00/0000');
	$('.mes_ano').mask('00/0000');
	$('.valor').mask('##.###.##0,00', {reverse: true});

	$(document).ready(function () {

		table = $('#table').DataTable({
			"processing": true,
			"serverSide": true,
			"language": {
				"url": "<?= base_url('assets/datatables/lang_pt-br.json'); ?>"
			},
			"ajax": {
				"url": "<?= site_url('st/contratos/ajax_list/') ?>",
				"type": "POST",
				data: function (d) {
					d.busca = $('#busca').serialize();
					return d;
				}
			},
			"columnDefs": [
				{
					width: '40%',
					targets: [0, 1]
				},
				{
					width: '20%',
					targets: [2]
				},
				{
					className: "text-nowrap",
					"targets": [-1],
					"orderable": false,
					"searchable": false
				}
			]
		});

		demo2 = $('#unidades').bootstrapDualListbox({
			nonSelectedListLabel: 'Unidades disponíveis',
			selectedListLabel: 'Unidades selecionadas',
			preserveSelectionOnMove: 'moved',
			moveOnSelect: false,
			helperSelectNamePostfix: false,
			filterPlaceHolder: 'Filtrar',
			selectorMinimalHeight: 132,
			infoText: false
		});

		atualizarFiltro();
	});

	$('#limpa_filtro').on('click', function () {
		const busca = unescape($('#busca').serialize());
		console.log(busca);
		console.log(decodeURI($('#busca').serialize()));
		$.each(busca.split('&'), function (index, elem) {
			const vals = elem.split('=');
			$("[name='" + vals[0] + "']").val($("[name='" + vals[0] + "'] option:first").val());
		});
		atualizarFiltro();
	});

	$('.estrutura').on('change', function () {
		atualizarEstrutura();
	});

	$('#id_reajuste').on('change', function () {
		atualizarServicos(this.value);
	});


	function atualizarFiltro() {
		$.ajax({
			url: "<?= site_url('st/contratos/atualizar_filtro/') ?>",
			type: "POST",
			dataType: "JSON",
			data: $('#busca').serialize(),
			success: function (data) {
				$('#busca [name="busca[id_depto]"]').html($(data.depto).html());
				$('#busca [name="busca[id_area]"]').html($(data.area).html());
				$('#busca [name="busca[id_setor]').html($(data.setor).html());
				reloadTable();
			},
			error: function () {
				alert('Error get data from ajax');
			}
		});
	}


	function atualizarEstrutura() {
		$.ajax({
			url: "<?= site_url('st/contratos/ajax_estrutura/') ?>",
			type: "POST",
			dataType: "json",
			data: {
				id_depto: $('#depto').val(),
				id_area: $('#area').val(),
				id_setor: $('#setor').val()
			},
			success: function (data) {
				$('#depto').html($(data.depto).html());
				$('#area').html($(data.area).html());
				$('#setor').html($(data.setor).html());
			},
			error: function () {
				alert('Error get data from ajax');
			}
		});
	}


	function atualizarServicos(data_reajuste) {
		$.ajax({
			url: "<?= site_url('st/contratos/ajax_servicos/') ?>",
			type: "POST",
			dataType: "JSON",
			data: {
				id: $('.form_servicos [name="id_contrato"]').val(),
				data_reajuste: data_reajuste
			},
			success: function (json) {
				$('#servicos_contrato').text(json.contrato.contrato);
				$('#servicos_cliente').text(json.contrato.nome);
				$('#servicos_depto').text(json.contrato.depto);
				$('#servicos_area').text(json.contrato.area);

				$('.form_servicos [name="id_contrato"]').val(json.contrato.id);

				$.each(json.compartilhados, function (i, v) {
					$('#form_servicos_compartilhados [name="id[]"]:eq(' + i + ')').val(v.id);
					$('#form_servicos_compartilhados [name="descricao[]"]:eq(' + i + ')').val(v.descricao);
					$('#form_servicos_compartilhados [name="valor[]"]:eq(' + i + ')').val(v.valor);
				});
				$.each(json.nao_compartilhados, function (i, v) {
					$('#form_servicos_nao_compartilhados [name="id[]"]:eq(' + i + ')').val(v.id);
					$('#form_servicos_nao_compartilhados [name="descricao[]"]:eq(' + i + ')').val(v.descricao);
					$('#form_servicos_nao_compartilhados [name="valor[]"]:eq(' + i + ')').val(v.valor);
				});
			},
			error: function () {
				alert('Error get data from ajax');
			}
		});
	}


	function addContrato() {
		save_method = 'add';
		$('#form')[0].reset();
		$('[name="tipo"] option').prop('disabled', false);
		atualizarEstrutura();
		$('.form-group').removeClass('has-error');
		$('.help-block').empty();
		$('#modal_form').modal('show');
		$('.modal-title').text('Adicionar novo contrato');
		$('.combo_nivel1').hide();
	}


	function editContrato(id) {
		$('#form')[0].reset();
		$('#form input[type="hidden"]').val('');
		$('.form-group').removeClass('has-error');
		$('.help-block').empty();

		$.ajax({
			url: "<?= site_url('st/contratos/ajax_edit/') ?>",
			type: "POST",
			dataType: "JSON",
			data: {id: id},
			success: function (data) {
				$('#form [name="id"]').val(data.id);
				$('#form [name="id_usuario"]').val(data.id_usuario);
				$('#form [name="nome"]').val(data.nome);

				$('#depto').html($(data.depto).html());
				$('#area').html($(data.area).html());
				$('#form [name="id_depto"]').html($(data.deptos).html());
				$('#form [name="id_area"]').html($(data.areas).html());
				$('#form [name="contrato"]').val(data.contrato);
				$('#form [name="data_assinatura"]').val(data.data_assinatura);

				$('#modal_form').modal('show');

			},
			error: function () {
				alert('Error get data from ajax');
			}
		});
	}


	function editUnidades(id) {
		$('#form_unidades')[0].reset();
		$('#form_unidades input[type="hidden"]').val('');
		$('#form_unidades .form-group').removeClass('has-error');
		$('#form_unidades .help-block').empty();


		$.ajax({
			url: "<?= site_url('st/contratos/ajax_unidades/') ?>",
			type: "POST",
			dataType: "JSON",
			data: {id: id},
			success: function (data) {
				$('#unidade_contrato').text(data.cliente.contrato);
				$('#unidade_cliente').text(data.cliente.nome);
				$('#unidade_depto').text(data.cliente.depto);
				$('#unidade_area').text(data.cliente.area);

				$('#form_unidades [name="id_contrato"]').val(data.id_contrato);
				$('#form_unidades #unidades').html(data.setores);
				$('#modal_unidades').modal('show');

				demo2.bootstrapDualListbox('refresh', true);
			},
			error: function () {
				alert('Error get data from ajax');
			}
		});
	}


	function editServicos(id) {
		$('.form_servicos')[0].reset();
		$('.form_servicos')[1].reset();
		$('.form_servicos input[type="hidden"]').val('');
		$('.form_servicos .form-group').removeClass('has-error');
		$('.form_servicos .help-block').empty();

		$.ajax({
			url: "<?= site_url('st/contratos/ajax_servicos/') ?>",
			type: "POST",
			dataType: "JSON",
			data: {id: id},
			success: function (data) {
				$('#servicos_contrato').text(data.contrato.contrato);
				$('#servicos_cliente').text(data.contrato.nome);
				$('#servicos_depto').text(data.contrato.depto);
				$('#servicos_area').text(data.contrato.area);

				$('#id_reajuste').html($(data.reajuste).html());
				$('.form_servicos [name="id_contrato"]').val(data.contrato.id);

				$.each(data.compartilhados, function (i, v) {
					$('#form_servicos_compartilhados [name="id[]"]:eq(' + i + ')').val(v.id);
					$('#form_servicos_compartilhados [name="descricao[]"]:eq(' + i + ')').val(v.descricao);
					$('#form_servicos_compartilhados [name="valor[]"]:eq(' + i + ')').val(v.valor);
				});
				$.each(data.nao_compartilhados, function (i, v) {
					$('#form_servicos_nao_compartilhados [name="id[]"]:eq(' + i + ')').val(v.id);
					$('#form_servicos_nao_compartilhados [name="descricao[]"]:eq(' + i + ')').val(v.descricao);
					$('#form_servicos_nao_compartilhados [name="valor[]"]:eq(' + i + ')').val(v.valor);
				});
				$('#modal_servicos').modal('show');
			},
			error: function () {
				alert('Error get data from ajax');
			}
		});
	}


	function editReajuste(id) {
		$('#form_reajuste')[0].reset();
		$('#form_reajuste input[type="hidden"]').val('');

		$.ajax({
			url: "<?= site_url('st/contratos/ajax_reajuste/') ?>",
			type: "POST",
			dataType: "JSON",
			data: {id: id},
			success: function (data) {
				$('#reajuste_contrato').text(data.cliente.contrato);
				$('#reajuste_cliente').text(data.cliente.nome);
				$('#reajuste_depto').text(data.cliente.depto);
				$('#reajuste_area').text(data.cliente.area);

				$('#id_contrato_reajuste').val(data.cliente.id);
				$.each(data.values, function (i, v) {
					$('#form_reajuste [name="id[]"]:eq(' + i + ')').val(v.id);
					$('#form_reajuste [name="data_reajuste[]"]:eq(' + i + ')').val(v.data_reajuste);
					$('#form_reajuste [name="valor_indice[]"]:eq(' + i + ')').val(v.valor_indice);
				});

				$('#modal_reajuste').modal('show');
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
			url = "<?= site_url('st/contratos/ajax_add') ?>";
		} else {
			url = "<?= site_url('st/contratos/ajax_update') ?>";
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


	function saveUnidades() {
		$('#btnSaveUnidades').text('Salvando...');
		$('#btnSaveUnidades').attr('disabled', true);
		demo2.bootstrapDualListbox('refresh', true);

		$.ajax({
			url: "<?= site_url('st/contratos/save_unidades') ?>",
			type: "POST",
			data: $('#form_unidades').serialize(),
			dataType: "JSON",
			success: function (data) {
				if (data.status) {
					$('#modal_unidades').modal('hide');
				}

				$('#btnSaveUnidades').text('Salvar');
				$('#btnSaveUnidades').attr('disabled', false);
			},
			error: function () {
				alert('Error adding / update data');
				$('#btnSaveUnidades').text('Salvar');
				$('#btnSaveUnidades').attr('disabled', false);
			}
		});
	}


	function saveServicos() {
		$('#btnSaveServicos').text('Salvando...');
		$('#btnSaveServicos').attr('disabled', true);

		$.ajax({
			url: "<?= site_url('st/contratos/save_servicos') ?>",
			type: "POST",
			data: $('.form_servicos').serialize(),
			dataType: "JSON",
			success: function (data) {
				if (data.status) {
					$('#modal_servicos').modal('hide');
				}

				$('#btnSaveServicos').text('Salvar');
				$('#btnSaveServicos').attr('disabled', false);
			},
			error: function () {
				alert('Error adding / update data');
				$('#btnSaveServicos').text('Salvar');
				$('#btnSaveServicos').attr('disabled', false);
			}
		});
	}


	function saveReajustes() {
		$('#btnSaveReajuste').text('Salvando...');
		$('#btnSaveReajuste').attr('disabled', true);

		$.ajax({
			url: "<?= site_url('st/contratos/save_reajuste') ?>",
			type: "POST",
			data: $('#form_reajuste').serialize(),
			dataType: "JSON",
			success: function (data) {
				if (data.status) {
					$('#modal_reajuste').modal('hide');
				}

				$('#btnSaveReajuste').text('Salvar');
				$('#btnSaveReajuste').attr('disabled', false);
			},
			error: function () {
				alert('Error adding / update data');
				$('#btnSaveReajuste').text('Salvar');
				$('#btnSaveReajuste').attr('disabled', false);
			}
		});
	}


	function deleteContrato(id) {
		if (confirm('Deseja remover?')) {
			$.ajax({
				url: "<?= site_url('st/contratos/ajax_delete') ?>",
				type: "POST",
				dataType: "JSON",
				data: {id: id},
				success: function () {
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
