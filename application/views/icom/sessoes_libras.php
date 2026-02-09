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

	#table_periodo > thead > tr > th {
		padding-right: 5px;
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
					<li class="active">Gestão Comercial - Gerenciar Sessões de Libras</li>
				</ol>
				<form action="#" id="busca" class="form-horizontal" autocomplete="off">
					<div class="row">
						<div class="col-md-2">
							<label>Mês</label>
							<?= form_dropdown('mes', $meses, date('m'), 'onchange="reloadTable();" class="form-control input-sm"'); ?>
						</div>
						<div class="col-md-1">
							<label>Ano</label>
							<input name="ano" type="text" class="form-control text-center input-sm ano"
								   onchange="reloadTable();" value="<?= date('Y'); ?>" placeholder="aaaa">
						</div>
						<div class="col-md-1">
							<label>Dia</label>
							<?= form_dropdown('dia', $dias, '', 'onchange="reloadTable();" class="form-control input-sm"'); ?>
						</div>
						<div class="col-md-4">
							<label>Produto</label>
							<?= form_dropdown('produto', $filtro_produtos, '', 'onchange="reloadTable();" class="form-control input-sm"'); ?>
						</div>
						<div class="col-md-4">
							<label>Profissional</label>
							<?= form_dropdown('profissional', $filtro_profissionais, '', 'onchange="filtrarProfissional(this);" class="form-control input-sm"'); ?>
						</div>
					</div>
					<div class="row">
						<div class="col-md-2">
							<label>Tipo cliente</label>
							<?= form_dropdown('tipo_cliente', $tipo_cliente, '', 'onchange="reloadTable();" class="form-control input-sm"'); ?>
						</div>
						<div class="col-md-7">
							<label>Clientes</label>
							<?= form_multiselect('cliente[]', $filtro_clientes, [], 'onchange="filtrarCliente(this);" class="form-control input-sm"'); ?>
						</div>
						<div class="col-md-3">
							<br>
							<div class="checkbox">
								<label>
									<input type="checkbox" name="somente_clientes_com_evento"
										   onchange="filtrarCliente(this);"> Somente seleções com evento
								</label>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-5">
							<br>
							<button id="btnFaturamento" class="btn btn-primary btn-sm" type="button"
									onclick="emitirSolicitacaoFaturamento();" disabled>Emitir
								Sol. Faturamento
							</button>
							<button id="btnFautramentoConsolidado" class="btn btn-primary btn-sm" type="button"
									onclick="emitirConsolidadoFaturamento();">Rel. Consolidado Faturamento
							</button>
						</div>
						<div class="col-md-5">
							<br>
							<button id="btnPagamento" class="btn btn-primary btn-sm" type="button"
									onclick="emitirSolicitacaoPagamento();" disabled>Emitir Sol.
								Pagamento
							</button>
							<button id="btnPagamentoConsolidado" class="btn btn-primary btn-sm" type="button"
									onclick="emitirConsolidadoPagamento();">Rel. Consolidado Pagamento
							</button>
						</div>
					</div>
					<br>
				</form>
				<table id="table_periodo" class="table table-hover table-condensed table-bordered" cellspacing="0"
					   width="100%">
					<thead>
					<tr>
						<th rowspan="2" class="warning">Período</th>
						<td colspan="31" class="text-center date-width" id="nome_mes_ano">
							<strong>Total de eventos no mês de <?= $mes_ano; ?></strong>
						</td>
					</tr>
					<tr>
						<?php for ($i = 1; $i <= 31; $i++): ?>
							<?php if (date('N', mktime(0, 0, 0, date('m'), $i, date('Y'))) < 6): ?>
								<th class="date-width"><?= str_pad($i, 2, '0', STR_PAD_LEFT) ?></th>
							<?php else: ?>
								<th class="date-width"><?= str_pad($i, 2, '0', STR_PAD_LEFT) ?></th>
							<?php endif; ?>
						<?php endfor; ?>
					</tr>
					</thead>
					<tbody>
					</tbody>
				</table>
				<hr>
				<button id="btnAdd" type="button" class="btn btn-info" onclick="addSessao();" autocomplete="off"><i
						class="glyphicon glyphicon-plus"></i> Novo evento
				</button>
				<br>
				<table id="table" class="table table-striped table-bordered" style="width: 100%; border-spacing: 0;">
					<thead>
					<tr>
						<th>Data</th>
						<th>Produto</th>
						<th>Cliente</th>
						<th>Horário início</th>
						<th>Qtde. horas<br><span id="total_horas"></span></th>
						<th>Título</th>
						<th>Profissional</th>
						<th class="text-center" nowrap>Faturamento (R$)<br><span id="total_faturamento"></span></th>
						<th class="text-center" nowrap>Pagamento (R$)<br><span id="total_pagamento"></span></th>
						<th>Ações</th>
						<th style="display:none;">Coluna para agrupamento de duplas</th>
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
						<div style="float:right;">
							<button type="button" class="btn btn-success" id="btnSave" onclick="save();">Salvar</button>
							<button type="button" class="btn btn-success" id="btnDuplicar" onclick="duplicar();">
								Duplicar
							</button>
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
						</div>
						<h3 class="modal-title">Gerenciar produto</h3>
					</div>
					<div class="modal-body form">
						<div id="alert"></div>


						<form action="#" id="form" class="form-horizontal">
							<input type="hidden" value="" name="id"/>
							<input type="hidden" value="" name="dupla"/>
							<div class="form-body">
								<div class="row form-group">
									<label class="control-label col-md-2">Status <span
											class="text-danger">*</span></label>
									<div class="col-md-3">
										<?= form_dropdown('status', $status, '', 'id="status" class="form-control"'); ?>
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Data cancelamento</label>
									<div class="col-md-2">
										<input type="text" name="data_cancelamento"
											   class="form-control status_cancelamento text-center date"
											   placeholder="dd/mm/aaaa">
										<span class="help-block"></span>
									</div>
									<label class="control-label col-md-3">Horário cancelamento</label>
									<div class="col-md-2">
										<input type="text" name="horario_cancelamento"
											   class="form-control status_cancelamento text-center time"
											   placeholder="hh:mm">
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Cliente <span
											class="text-danger"></span></label>
									<div class="col-md-9">
										<select name="id_cliente" class="form-control" onchange="filtrarContratos();">
											<?php foreach ($clientes as $k => $cliente): ?>
												<?= '<option value="' . $k . '">' . $cliente . '</option>'; ?>
											<?php endforeach; ?>
										</select>
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Produto <span
											class="text-danger"></span></label>
									<div class="col-md-9">
										<select name="id_produto" class="form-control"
												onchange="calcularValorProduto();">
											<?php foreach ($produtos as $k2 => $produto): ?>
												<?= '<option value="' . $k2 . '">' . $produto . '</option>'; ?>
											<?php endforeach; ?>
										</select>
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Contrato</label>
									<div class="col-md-3">
										<?= form_dropdown('codigo_contrato', $contratos, '', 'class="form-control"'); ?>
										<span class="help-block"></span>
									</div>
									<label class="control-label col-md-2">Data evento <span
											class="text-danger">*</span></label>
									<div class="col-md-2">
										<input name="data_evento" class="form-control text-center date"
											   type="text" placeholder="dd/mm/aaaa">
										<span class="help-block"></span>
									</div>
									<div class="col-md-3">
										<div class="checkbox">
											<label>
												<input type="checkbox" id="evento_recursivo" name="evento_recursivo"
													   value="1"> Evento recursivo
											</label>
										</div>
									</div>
								</div>
								<div class="row form-group add_evento_recursivo">
									<label class="control-label col-md-2">Datas de eventos recursivos</label>
									<div class="col-md-9">
										<div class="well well-sm evento_recursivo">
											<div class="well well-sm" style="border: 1px solid #bbb;">
												<div class="row form-group">
													<label class="control-label col-md-3">Repetir a cada</label>
													<div class="col-md-2">
														<select id="qtde_evento" name="qtde_recursoes"
																class="form-control">
															<option value="">--</option>
															<option value="1">1</option>
															<option value="2">2</option>
															<option value="3">3</option>
															<option value="4">4</option>
															<option value="5">5</option>
															<option value="6">6</option>
															<option value="7">7</option>
															<option value="8">8</option>
															<option value="9">9</option>
															<option value="10">10</option>
															<option value="15">15</option>
															<option value="20">20</option>
															<option value="30">30</option>
															<option value="45">45</option>
															<option value="60">60</option>
														</select>
													</div>
													<div class="col-md-3">
														<?= form_dropdown('tipo_recursao', $tipo_recursao, '', 'id="tipo_evento" class="form-control"'); ?>
													</div>
													<label class="control-label col-md-1">Até</label>
													<div class="col-md-3">
														<input name="data_termino_recursao"
															   class="form-control text-center date"
															   type="text" placeholder="dd/mm/aaaa">
														<span class="help-block"></span>
													</div>
												</div>
											</div>

											<div class="well well-sm" style="border: 1px solid #bbb;">
												<div class="row form-group">
													<label class="control-label col-md-4">Repetir nos dias da
														semana</label>
													<div class="col-md-8 dias_semana_evento">
														<label class="checkbox-inline">
															<input type="checkbox" name="semanas_recursao[1]" value="1">
															Dom
														</label>
														<label class="checkbox-inline">
															<input type="checkbox" name="semanas_recursao[2]" value="2">
															Seg
														</label>
														<label class="checkbox-inline">
															<input type="checkbox" name="semanas_recursao[3]" value="3">
															Ter
														</label>
														<label class="checkbox-inline">
															<input type="checkbox" name="semanas_recursao[4]" value="4">
															Qua
														</label>
														<label class="checkbox-inline">
															<input type="checkbox" name="semanas_recursao[5]" value="5">
															Qui
														</label>
														<label class="checkbox-inline">
															<input type="checkbox" name="semanas_recursao[6]" value="6">
															Sex
														</label>
														<label class="checkbox-inline">
															<input type="checkbox" name="semanas_recursao[7]" value="7">
															Sáb
														</label>
													</div>
												</div>
												<div class="row form-group">
													<label class="control-label col-md-3">No período de</label>
													<div class="col-md-3">
														<input name="data_inicio_recursao_periodo"
															   class="form-control text-center date"
															   type="text" placeholder="dd/mm/aaaa">
														<span class="help-block"></span>
													</div>
													<label class="control-label col-md-1">até</label>
													<div class="col-md-3">
														<input name="data_termino_recursao_periodo"
															   class="form-control text-center date"
															   type="text" placeholder="dd/mm/aaaa">
														<span class="help-block"></span>
													</div>
												</div>
												<!--<div class="row form-group">
													<label class="control-label col-md-4">Primeiro dia de cada
														mês</label>
													<div class="col-md-8 dia_meses_evento">
														<label class="radio-inline">
															<input type="radio" name="semanas_recursao[8]" value=""
																   checked="">
															Mesmo dia da data inicial
														</label>
														<label class="radio-inline">
															<input type="radio" name="semanas_recursao[8]" value="8">
															Mesma semana da data inicial
														</label>
													</div>
												</div>-->


											</div>
										</div>
									</div>
								</div>
								<h5 class="text-danger text-center"><strong>A qtde. de horas do evento deve ser
										adequada em função da quantidade de intérpretes conforme orientado no
										manual.</strong></h5>
								<div class="row form-group">
									<label class="control-label col-md-2">Horário início <span
											class="text-danger">*</span></label>
									<div class="col-md-2">
										<input name="horario_inicio" class="form-control text-center hora"
											   type="text" placeholder="hh:mm">
										<span class="help-block"></span>
									</div>
									<label class="control-label col-md-2">Horário término <span
											class="text-danger">*</span></label>
									<div class="col-md-2">
										<input name="horario_termino" class="form-control text-center hora"
											   type="text" placeholder="hh:mm">
										<span class="help-block"></span>
									</div>
									<label class="control-label col-md-1 text-nowrap">Qtde. horas</label>
									<div class="col-md-2">
										<input name="qtde_horas" class="form-control qtde" type="text"
											   onchange="calcularValorProduto();">
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">

									<label class="control-label col-md-2">Desconto</label>
									<div class="col-md-3">
										<div class="input-group">
											<span class="input-group-addon" id="basic-addon1">R$</span>
											<input name="valor_desconto" type="text" class="form-control valor"
												   aria-describedby="basic-addon1"
												   onchange="calcularValorProduto();">
										</div>
										<span class="help-block"></span>
									</div>
									<label class="control-label col-md-2">Valor a ser faturado</label>
									<div class="col-md-3">
										<div class="input-group">
											<span class="input-group-addon" id="basic-addon1">R$</span>
											<input name="valor_faturamento" type="text"
												   class="form-control valor"
												   aria-describedby="basic-addon1">
										</div>
										<span class="help-block"></span>
									</div>
									<div class="col-md-1">
										<button id="btnCalcularValorProduto" type="button" class="btn btn-info"
												onclick="calcularValorProduto();"> Calcular
										</button>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Custo operacional</label>
									<div class="col-md-3">
										<div class="input-group">
											<span class="input-group-addon" id="basic-addon1">R$</span>
											<input name="custo_operacional" type="text"
												   class="form-control valor"
												   aria-describedby="basic-addon1">
										</div>
										<span class="help-block"></span>
									</div>
									<label class="control-label col-md-1">Impostos</label>
									<div class="col-md-3">
										<div class="input-group">
											<span class="input-group-addon" id="basic-addon1">R$</span>
											<input name="custo_impostos" type="text" class="form-control valor"
												   aria-describedby="basic-addon1">
										</div>
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Título do evento</label>
									<div class="col-md-9">
										<input name="titulo_evento" class="form-control" value="">
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Local do evento</label>
									<div class="col-md-9">
										<textarea name="local_evento" class="form-control"></textarea>
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Requisitante</label>
									<div class="col-md-9">
										<input type="text" name="requisitante_evento" class="form-control"></input>
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Observações sobre o evento</label>
									<div class="col-md-9">
										<textarea name="observacoes" class="form-control"></textarea>
										<span class="help-block"></span>
									</div>
								</div>
								<fieldset>
									<legend><h4>Profissionais alocados</h4></legend>
									<div class="row form-group profissional">
										<input type="hidden" name="id_sessao[]" value="">
										<div class="col-md-3">
											<label class="control-label">Depto. prestador de serviço <span
													class="text-danger">*</span></label>
											<?= form_dropdown('id_depto_prestador_servico[]', $deptos, '', 'class="form-control" onchange="filtrarProfissionais(this);"'); ?>
											<span class="help-block"></span>
										</div>
										<div class="col-md-3">
											<label class="control-label">Nome <span class="text-danger">*</span></label>
											<?= form_dropdown('id_profissional_alocado[]', ['' => 'selecione...'], '', 'class="form-control"'); ?>
										</div>
										<div class="col-md-2">
											<label class="control-label text-nowrap">Valor a ser faturado <span
													class="text-danger">*</span></label>
											<div class="input-group">
												<span class="input-group-addon">R$</span>
												<input name="valor_faturamento_profissional[]" type="text"
													   class="form-control valor valor_faturamento_profissional">
											</div>
										</div>
										<div class="col-md-2">
											<label class="control-label">Valor a ser pago <span
													class="text-danger">*</span></label>
											<div class="input-group">
												<span class="input-group-addon">R$</span>
												<input name="valor_pagamento_profissional[]" type="text"
													   class="form-control valor">
											</div>
										</div>
										<div class="col-sm-1 notificar_profissional">
											<label class="control-label">&nbsp;</label>
											<button type="button" style="border-radius: 14px;"
													class="btn btn-warning btn-sm"
													onclick="notifyProfissional(this);">Notificar
											</button>
										</div>
										<div class="col-sm-1 remover_profissional" style="display: none;">
											<label class="control-label">&nbsp;</label>
											<button type="button" style="border-radius: 14px;"
													class="btn btn-danger btn-sm"
													onclick="removeProfissional(this);">Remover
											</button>
										</div>
									</div>
									<div class="row" id="adicionar_profissional">
										<div class="col-sm-2 col-sm-offset-1">
											<button type="button" style="border-radius: 14px;"
													class="btn btn-info btn-sm" onclick="addProfissional(true);">
												<i class="glyphicon glyphicon-plus"></i> Adicionar profissional
											</button>
										</div>
										<br>
										<br>
									</div>
								</fieldset>
								<div class="row form-group update_evento_recursivo">
									<hr>
									<div class="col-md-8 col-md-offset-4">
										<!--<div class="checkbox">
											<label>
												<input type="checkbox" name="eventos_recursivos_anteriores" value="1">
												<strong>Aplicar as mudanças também aos eventos recursivos anteriores a
													este evento</strong>
											</label>
										</div>-->
										<div class="checkbox">
											<label>
												<input type="checkbox" name="eventos_recursivos_posteriores" value="1">
												<strong>Aplicar as mudanças também aos eventos recursivos posteriores a
													este evento</strong>
											</label>
										</div>
									</div>
								</div>
							</div>
						</form>


					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-success" id="btnSave2" onclick="save();">Salvar</button>
						<button type="button" class="btn btn-success" id="btnDuplicar2" onclick="duplicar();">Duplicar
						</button>
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div><!-- /.modal -->
		<!-- End Bootstrap modal -->


		<div class="modal" id="modal_delete" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<div class="modal-dialog modal-sm" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
								aria-hidden="true">&times;</span></button>
						<h3 class="modal-title" id="myModalLabel">Exclusão de evento</h3>
					</div>
					<div class="modal-body">
						<form id="form_delete" autocomplete="off">
							<input type="hidden" name="id" value="">
							<div class="form-group">
								<label>Senha exclusão</label>
								<input name="senha_exclusao" class="form-control" type="password">
								<span class="help-block"></span>
							</div>
							<p>Selecione o tipo de exclusão para este profissional</p>
							<div class="radio">
								<label>
									<input type="radio" name="recursao" value="1" checked> Somente este evento
								</label>
							</div>
							<div class="radio">
								<label>
									<input type="radio" name="recursao" value="2"> Todos os eventos até <span
										class="data_evento"></span>
								</label>
							</div>
							<div class="radio">
								<label>
									<input type="radio" name="recursao" value="3"> Todos os eventos a partir de
									<span class="data_evento"></span>
								</label>
							</div>
							<div class="radio">
								<label>
									<input type="radio" name="recursao" value="4"> Todos os eventos recursivos
									<div class="form-inline"> De
										<input name="data_inicio" type="text"
											   class="form-control input-sm text-center date data_exclusao"
											   placeholder="dd/mm/aaaa" style="width: 100px;"> a
										<input name="data_termino" type="text"
											   class="form-control input-sm text-center date data_exclusao"
											   placeholder="dd/mm/aaaa" style="width: 100px;">
									</div>
								</label>
							</div>
						</form>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-danger" onclick="deleteSessao();">Excluir</button>
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
					</div>
				</div>
			</div>
		</div>

	</section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">

<!-- Js -->
<script>
	$(document).ready(function () {
		document.title = 'CORPORATE RH - LMS - Gestão Comercial: Gerenciar Sessões de Libras';
	});
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js'); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<script src="<?= base_url('assets/js/moment.js'); ?>"></script>

<script>

	let save_method;
	let table;
	let table_periodo;

	$('.date').mask('00/00/0000');
	$('.time').mask('00:00');
	$('.ano').mask('0000');
	$('.qtde').mask('#0,0000', {reverse: true});
	$('.valor').mask('#.###.##0,00', {reverse: true});
	$('.hora').on('change', function () {
		calcularQtdeHoras();
	}).mask('00:00');


	$(document).ready(function () {

		table = $('#table').DataTable({
			'processing': true,
			'serverSide': true,
			'order': [],
			'iDisplayLength': -1,
			'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
			'ajax': {
				'url': '<?= site_url('icom/sessoes_libras/listar') ?>',
				'type': 'POST',
				'data': function (d) {
					d.busca = $('#busca').serialize();
					return d;
				},
				'dataSrc': function (json) {
					$('#total_horas').html('[' + json.totalHoras + ']');
					$('#total_faturamento').html('[' + json.totalFaturamento + ']');
					$('#total_pagamento').html('[' + json.totalPagamento + ']');
					// $('#btnPagamento').prop('disabled', json.data.length === 0 && );

					return json.data;
				}
			},
			'columnDefs': [
				{
					'width': '30%',
					'targets': [1]
				},
				{
					'className': 'text-center',
					'targets': [0, 3, 4]
				},
				{
					'createdCell': function (td, cellData, rowData, row, col) {
						if (rowData[13]) {
							$(td).css({'color': '#fff', 'background-color': '#47a447'});
						} else if (rowData[11]) {
							$(td).css({'color': '#000', 'background-color': '#f9f507'});
						}
					},
					'width': '30%',
					'targets': [2]
				},
				{
					'createdCell': function (td, cellData, rowData, row, col) {
						if (rowData[14]) {
							$(td).css({'color': '#fff', 'background-color': '#47a447'});
						} else if (rowData[12]) {
							$(td).css({'color': '#000', 'background-color': '#f9f507'});
						}
					},
					'width': '30%',
					'targets': [6]
				},
				{
					'className': 'text-right',
					'targets': [7, 8]
				},
				{
					'visible': false,
					'targets': [10]
				},
				{
					'className': 'text-nowrap',
					'targets': [-2],
					'orderable': false,
					'searchable': false
				}
			],
			// 'rowsGroup': [0, 1, 8, 2, 5, 3, 4]
			// 'rowsGroup': [0, 1, 5, 10, 2, 6, 3, 4]
			'rowsGroup': [0, 1, 10, 2, 3, 4]
		});

	});

	table_periodo = $('#table_periodo').DataTable({
		'processing': true,
		'serverSide': true,
		'lengthChange': false,
		'iDisplayLength': -1,
		'ordering': false,
		'searching': false,
		'info': false,
		'paging': false,
		'ajax': {
			'url': '<?= site_url('icom/sessoes_libras/listar_periodos') ?>',
			'type': 'POST',
			'data': function (d) {
				d.busca = $('#busca').serialize();
				return d;
			},
			'dataSrc': function (json) {
				$('#busca [name="dia"]').html($(json.days).html());
				$('#busca [name="cliente[]"]').html($(json.clientes).html());
				$('#busca [name="profissional"]').html($(json.profissionais).html());

				let dataEvento = moment(json.lastDayOfMonth, 'YYYY-MM-DD', 'pt-br');

				$('#nome_mes_ano').html('<strong>Total de eventos no mês de ' +
					dataEvento.format('MMMM YYYY').replace(' ', ' de ') + '</strong>');

				let dataAtual = moment().format('YYYY-MM-DD');
				let totalDias = dataEvento.date();
				dataEvento.date(1);

				for (i = 1; i <= 31; i++) {
					if (totalDias < i) {
						table_periodo.column(i).visible(false);
					} else {
						table_periodo.column(i).visible(true);

						let coluna = $(table_periodo.columns(i).header());
						coluna.removeClass('text-danger').css('background-color', '')
							.attr('title', dataEvento.format('dddd, DD # MMMM # YYYY').replace(/#/g, 'de'));

						if (dataEvento.day() === 6 || dataEvento.day() === 0) {
							coluna.addClass('text-danger').css('background-color', '#dbdbdb');
						}

						if (dataEvento.isSame(dataAtual)) {
							coluna.css('background-color', '#0f0');
						}

						dataEvento.add(1, 'days');
					}
				}

				return json.data;
			}
		},
		'columnDefs': [
			{
				'width': '100%',
				'targets': [0]
			},
			{
				'createdCell': function (td, cellData, rowData, row, col) {
					if (rowData[col]) {
						$(td).css({'color': '#fff', 'background-color': '#47a447'});
					} else if ($(table_periodo.column(col).header()).hasClass('text-danger')) {
						$(td).css('background-color', '#e9e9e9');
					}
				},
				'className': 'text-center',
				'targets': 'date-width'
			}
		]
	});

	$('#status').on('change', function () {
		$('.status_cancelamento').prop('disabled', this.value !== '2' && this.value !== '3');
	});

	$('#evento_recursivo').on('change', function () {
		if (save_method == 'update') {
			$('.update_evento_recursivo input[type="checkbox"]').prop('disabled', this.checked === false);
		}
		$('.evento_recursivo input[type="text"], .evento_recursivo select').prop('disabled', this.checked === false);
		$('.dias_semana_evento input[type="checkbox"]').prop('disabled', this.checked === false);
		// $('.dias_semana_evento input[type="checkbox"]').prop('disabled', this.checked === false || $('#tipo_evento').val() !== '2');
		// $('.dia_meses_evento input[type="radio"]').prop('disabled', this.checked === false || $('#tipo_evento').val() !== '3');
	});

	$('#tipo_evento').on('change', function () {
		// $('.dias_semana_evento input[type="checkbox"]').prop('disabled', this.value !== '2');
	});

	$('#tipo_evento').on('change', function () {
		// $('.dia_meses_evento input[type="radio"]').prop('disabled', this.value !== '3');
	});

	$('.dias_semana_evento input[type="checkbox"]').on('change', function () {
		if (this.checked) {
			$('#tipo_evento').val('2');
		}
	});

	$('#form_delete [name="recursao"]').on('change', function () {
		$('.data_exclusao').prop('disabled', this.value !== '4');
	});


	function filtrarCliente(elem) {
		$('#btnFaturamento').prop('disabled', elem.value.length === 0);
		reloadTable();
	}


	function filtrarProfissional(elem) {
		$('#btnPagamento').prop('disabled', elem.value.length === 0);
		reloadTable();
	}


	function addProfissional(calculo_valor_faturamento = false) {
		if ($('#form [name="dupla"]').val() == 1 && $('.profissional').length > 1) {
			return false;
		}

		let profissional = $('.profissional:last').html();
		let qtde_inicial_profissionais = $('.profissional').length;

		$('<div class="row form-group profissional">' + profissional + '</div>').insertAfter('.profissional:last');
		$('#form [name="id_sessao[]"]:last').val('');
		$('#form [name="id_profissional_alocado[]"]:last').html('<option value="">selecione...</option>');
		$('.profissional:last input.valor').mask('#.###.##0,00', {reverse: true});
		$('.remover_profissional:last').show();

		if (calculo_valor_faturamento) {
			calcularValorFaturamento(qtde_inicial_profissionais);
		}
	}


	function notifyProfissional(event) {
		let id_usuario = $(event).parents('.profissional').find('[name="id_profissional_alocado[]"]').val();
		if (id_usuario.length === 0) {
			alert('Profissional não selecionado.');
			return false;
		}
		$.ajax({
			'url': '<?= site_url('icom/sessoes_libras/notificar_profissional') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {
				'id': $('#form [name="id"]').val(),
				'id_usuario': id_usuario
			},
			'beforeSend': function () {
				$(event).prop('disabled', true);
			},
			'success': function (json) {
				if (json.erro) {
					alert(json.erro);
				} else {
					alert('Notificação enviada com sucesso!')
				}
			},
			'complete': function () {
				$(event).prop('disabled', false);
			}
		});
	}


	function removeProfissional(event = null) {
		if (event) {
			let qtde_inicial_profissionais = $('.profissional').length;

			$(event).parents('.profissional').remove();
			calcularValorFaturamento(qtde_inicial_profissionais);
		} else {
			$('.profissional:not(:first)').remove();
		}
	}


	function resetProfissional(id = 0) {
		$('#form [name="id_profissional_alocado[]"]:eq(' + id + ')').html('<option value="">selecione...</option>');
	}


	function calcularValorFaturamento(qtde_anterior_profissionais = 1) {
		let valor_faturamento = parseFloat($('#form [name="valor_faturamento"]').val().replace('.', '').replace(',', '.'));
		let qtde_atual_profissionais = $('.profissional').length;

		valor_faturamento = valor_faturamento * qtde_anterior_profissionais / qtde_atual_profissionais;
		if (isNaN(valor_faturamento) === false) {
			$('#form .valor_faturamento_profissional').val(valor_faturamento.toLocaleString('pt-BR', {
				'minimumFractionDigits': 2,
				'maximumFractionDigits': 2
			}));
		}
	}


	function addSessao() {
		save_method = 'add';
		$('#form')[0].reset();
		$('#form [name="id"]').val('');
		$('#status, #evento_recursivo').trigger('change');
		$('#btnDuplicar, #btnDuplicar2, #form .notificar_profissional, .update_evento_recursivo').hide();
		$('#form [name="valor_desconto"], #form [name="custo_operacional"], #form [name="custo_impostos"]').val('0,00');
		removeProfissional();
		resetProfissional();
		$('#form [name="id_sessao[]"]').val('');
		$('#adicionar_profissional').show();
		// $('#adicionar_profissional, .add_evento_recursivo').show();
		$('#form [name="id_depto_prestador_servico[]"]:last').val(9).trigger('change');
		$('#modal_form').modal('show');
		$('.modal-title').text('Adicionar sessão de atividades');
		$('.combo_nivel1').hide();
	}


	function editSessao(id) {
		$.ajax({
			'url': '<?= site_url('icom/sessoes_libras/editar') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {'id': id},
			'beforeSend': function () {
				save_method = 'update';
				$('#form')[0].reset();
				$('.form-group').removeClass('has-error');
				$('.help-block').empty();
				$('#status, #evento_recursivo').trigger('change');
				$('#btnDuplicar, #btnDuplicar2, #form .notificar_profissional, .update_evento_recursivo').show();
				// $('.add_evento_recursivo').hide();
			},
			'success': function (json) {
				if (json.erro) {
					alert(json.erro);
					return false;
				}

				if (json.data.id_recursao) {
					$('#evento_recursivo').prop('checked', true).trigger('change');
				}

				$.each(json.data, function (key, value) {
					$('#form [name="' + key + '"]').val(value);
				});

				$('#form [name="semanas_recursao[' + json.data.semanas_recursao + ']"]').prop('checked', true);

				$('#form [name="codigo_contrato"]').html($(json.datacontratos).html());

				removeProfissional();
				resetProfissional();

				$.each(json.profissionais, function (key, value) {
					if (value) {
						if (key > 0) {
							addProfissional();
						}
						$('#form [name="id_sessao[]"]:eq(' + key + ')').val(value.id);
						$('#form [name="id_depto_prestador_servico[]"]:eq(' + key + ')').val(value.id_depto_prestador_servico);
						$('#form [name="id_profissional_alocado[]"]:eq(' + key + ')').html($(value.id_profissional_alocado).html());
						if (value.valor_faturamento_profissional !== null) {
							$('#form [name="valor_faturamento_profissional[]"]:eq(' + key + ')').val(parseFloat(value.valor_faturamento_profissional).toLocaleString('pt-BR', {'minimumFractionDigits': 2}));
						}
						if (value.valor_pagamento_profissional !== null) {
							$('#form [name="valor_pagamento_profissional[]"]:eq(' + key + ')').val(parseFloat(value.valor_pagamento_profissional).toLocaleString('pt-BR', {'minimumFractionDigits': 2}));
						}
					}
				});

				// var valor_faturamento_profissional = parseFloat(json.data.valor_faturamento.replace('.', '').replace(',', '.')) / json.profissionais.length;
				// $('#form .valor_faturamento_profissional').val(valor_faturamento_profissional.toLocaleString('pt-BR', {'minimumFractionDigits': 2}));

				$('#modal_form').modal('show');
				$('.modal-title').text('Editar sessão de atividades');
			}
		});
	}


	function filtrarContratos() {
		$.ajax({
			'url': '<?= site_url('icom/sessoes_libras/filtrar_contratos') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {
				'id_cliente': $('#form [name="id_cliente"]').val(),
				'id_produto': $('#form [name="id_produto"]').val(),
				'codigo_contrato': $('#form [name="codigo_contrato"]').val()
			},
			'beforeSend': function () {
				$('#form [name="id_produto"], #form [name="codigo_contrato"]').attr('disabled', true);
			},
			'success': function (json) {
				if (json.erro) {
					alert(json.erro);
				} else {
					$('#form [name="id_produto"]').html($(json.produtos).html());
					$('#form [name="codigo_contrato"]').html($(json.contratos).html());
				}
			},
			'complete': function () {
				$('#form [name="id_produto"], #form [name="codigo_contrato"]').attr('disabled', false);
			}
		});
	}


	function filtrarProfissionais(elem) {
		let id = 0;
		$('#form [name="id_depto_prestador_servico[]"]').each(function (i, elem2) {
			if (elem2 === elem) {
				id = i;
			}
		});

		$.ajax({
			'url': '<?= site_url('icom/sessoes_libras/filtrar_profissionais') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {
				'id_depto': $('#form [name="id_depto_prestador_servico[]"]:eq(' + id + ')').val(),
				'id_usuario': $('#form [name="id_profissional_alocado[]"]:eq(' + id + ')').val()
			},
			'beforeSend': function () {
				$('#form [name="id_depto_prestador_servico[]"]:eq(' + id + '), #form [name="id_profissional_alocado[]"]:eq(' + id + ')').attr('disabled', true);
			},
			'success': function (json) {
				if (json.erro) {
					alert(json.erro);
				} else {
					resetProfissional(id);
					$('#form [name="id_profissional_alocado[]"]:eq(' + id + ')').html($(json.usuarios).html());
				}
			},
			'complete': function () {
				$('#form [name="id_depto_prestador_servico[]"]:eq(' + id + '), #form [name="id_profissional_alocado[]"]:eq(' + id + ')').attr('disabled', false);
			}
		});
	}


	function calcularQtdeHoras() {
		const horario_inicio = moment.duration($('#form [name="horario_inicio"]').val(), 'HH:mm').asSeconds();
		const horario_termino = moment.duration($('#form [name="horario_termino"]').val(), 'HH:mm').asSeconds();
		const produto = $('#form [name="id_produto"]').val();
		if (horario_inicio > 0 && horario_termino > 0) {
			const total_horas = parseFloat(((horario_termino - horario_inicio) / 3600).toFixed(4));
			if (total_horas > 0) {
				$('#form [name="qtde_horas"]').val(total_horas.toString().replace('.', ','));
			} else {
				$('#form [name="qtde_horas"]').val('');
			}
		} else {
			$('#form [name="qtde_horas"]').val('');
		}
		calcularValorProduto();
	}


	function calcularValorProduto() {
		$.ajax({
			'url': '<?= site_url('icom/sessoes_libras/calcular_valor_produto') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {
				'id_cliente': $('#form [name="id_cliente"]').val(),
				'id_produto': $('#form [name="id_produto"]').val()
			},
			'beforeSend': function () {
				$('#btnCalcularValorProduto, #form .hora, #form [name="valor_desconto"], #form [name="valor_faturamento"]').attr('disabled', true);
				$('#btnCalcularValorProduto').text('Calculando...');
			},
			'success': function (json) {
				if (json.faturamento) {
					$('#form [name="dupla"]').val(json.dupla);
					if (json.dupla === '1') {
						addProfissional();
						// $('#form [name="id_depto_prestador_servico[]"]:last').val(9).trigger('change');
						$('#form [name="id_depto_prestador_servico[]"]:last').val($('#form [name="id_depto_prestador_servico[]"]').eq('-2').val()).trigger('change');
					}
					const qtde_horas = parseFloat($('#form [name="qtde_horas"]').val().replace('.', '').replace(',', '.'));
					const desconto = parseFloat($('#form [name="valor_desconto"]').val().replace('.', '').replace(',', '.'));
					let valor_faturamento = 0;
					let valor_pagamento_profissional = 0;
					if (qtde_horas > 0) {
						valor_faturamento = json.faturamento * qtde_horas;
						valor_pagamento_profissional = json.pagamento * qtde_horas;
						// valor_pagamento_profissional = (json.pagamento ? json.pagamento : json.faturamento) * qtde_horas;
					}
					if (desconto > 0) {
						valor_faturamento -= desconto;
					}

					valor_faturamento = parseFloat(valor_faturamento.toFixed(2));

					$('#form [name="valor_faturamento"]').val(valor_faturamento.toLocaleString('pt-BR', {'minimumFractionDigits': 2}));
					const valor_faturamento_profissional = parseFloat((valor_faturamento / $('#form .valor_faturamento_profissional').length).toFixed(2));

					$('#form .valor_faturamento_profissional').val(valor_faturamento_profissional.toLocaleString('pt-BR', {'minimumFractionDigits': 2}));
					$('#form [name="valor_pagamento_profissional[]"]').val(valor_pagamento_profissional.toLocaleString('pt-BR', {'minimumFractionDigits': 2}));
				} else {
					$('#form [name="valor_faturamento"], #form .valor_faturamento_profissional, #form [name="valor_pagamento_profissional[]"]').val('');
				}
			},
			'complete': function () {
				$('#btnCalcularValorProduto, #form .hora, #form [name="valor_desconto"], #form [name="valor_faturamento"]').attr('disabled', false);
				$('#btnCalcularValorProduto').text('Calcular');
			}
		});
	}


	function reloadTable() {
		table.ajax.reload(null, false);
		table_periodo.ajax.reload(null, false);
	}


	function save() {
		let url = '<?= site_url('icom/sessoes_libras/ajax_add') ?>'
		if (save_method === 'update') {
			url = '<?= site_url('icom/sessoes_libras/ajax_update') ?>'
		}
		$.ajax({
			'url': url,
			'type': 'POST',
			'data': $('#form').serialize(),
			'dataType': 'json',
			'beforeSend': function () {
				$('#btnSave, #btnSave2, #btnDuplicar, #btnDuplicar2').attr('disabled', true);
				$('#btnSave, #btnSave2').text('Salvando...');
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
				$('#btnSave, #btnSave2, #btnDuplicar, #btnDuplicar2').attr('disabled', false);
			}
		});
	}


	function duplicar() {
		$.ajax({
			'url': '<?= site_url('icom/sessoes_libras/duplicar') ?>',
			'type': 'POST',
			'data': $('#form').serialize(),
			'dataType': 'json',
			'beforeSend': function () {
				$('#btnSave, #btnSave2, #btnDuplicar, #btnDuplicar2').attr('disabled', true);
				$('#btnDuplicar, #btnDuplicar2').text('Duplicando...');
			},
			'success': function (json) {
				if (json.status) {
					$('#form [name="id"]').val(json.id);
					reloadTable();
				} else if (json.erro) {
					alert(json.erro);
				}
			},
			'complete': function () {
				$('#btnDuplicar, #btnDuplicar2').text('Duplicar').attr('disabled', false);
				$('#btnSave, #btnSave2, #btnDuplicar, #btnDuplicar2').attr('disabled', false);
			}
		});
	}


	function prepararDeleteSessao(id, data_evento, data_inicio_recursao, data_termino_recursao) {
		$('#form_delete')[0].reset();
		$('#form_delete [name="id"]').val(id);
		$('#form_delete .data_exclusao').prop('disabled', true);
		$('#form_delete .data_evento').html(data_evento);
		$('#form_delete [name="data_inicio"]').val(data_inicio_recursao ? data_inicio_recursao : data_evento);
		$('#form_delete [name="data_termino"]').val(data_termino_recursao ? data_termino_recursao : data_evento);
		$('.modal-title').text('Exclusão de evento');
		$('#modal_delete').modal('show');
	}


	function deleteSessao() {
		$.ajax({
			'url': '<?= site_url('icom/sessoes_libras/validar_senha_exclusao') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': $('#form_delete').serialize(),
			'success': function (json) {
				if (json.erro) {
					alert(json.erro);
					return false;
				}

				if (confirm('Deseja remover?')) {
					$.ajax({
						'url': '<?= site_url('icom/sessoes_libras/excluir') ?>',
						'type': 'POST',
						'dataType': 'json',
						'data': $('#form_delete').serialize(),
						'success': function (json) {
							if (json.status) {
								$('#modal_delete').modal('hide');
								reloadTable();
							} else if (json.erro) {
								alert(json.erro);
							}
						}
					});
				}
			}
		});
	}


	function emitirSolicitacaoFaturamento() {
		let q = [];
		q.push("mes=" + $('#busca [name="mes"]').val());
		q.push("ano=" + $('#busca [name="ano"]').val());
		let clientes = $('#busca [name="cliente[]"]').val();
		$.each(clientes, function (i, v) {
			q.push("cliente[" + i + "]=" + v);
		});

		window.open('<?= site_url('icom/sessoes_libras/solicitacao_faturamento'); ?>/q?' + q.join('&'), '_blank');
	}


	function emitirSolicitacaoPagamento() {
		let q = [];
		q.push("mes=" + $('#busca [name="mes"]').val());
		q.push("ano=" + $('#busca [name="ano"]').val());
		q.push("profissional=" + $('#busca [name="profissional"]').val());

		window.open('<?= site_url('icom/sessoes_libras/solicitacao_pagamento'); ?>/q?' + q.join('&'), '_blank');
	}


	function emitirConsolidadoFaturamento() {
		let q = [];
		q.push("mes=" + $('#busca [name="mes"]').val());
		q.push("ano=" + $('#busca [name="ano"]').val());

		window.open('<?= site_url('icom/sessoes_libras/consolidado_faturamento'); ?>/q?' + q.join('&'), '_blank');
	}


	function emitirConsolidadoPagamento() {
		let q = [];
		q.push("mes=" + $('#busca [name="mes"]').val());
		q.push("ano=" + $('#busca [name="ano"]').val());

		window.open('<?= site_url('icom/sessoes_libras/consolidado_pagamento'); ?>/q?' + q.join('&'), '_blank');
	}

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
