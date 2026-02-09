<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="shortcut icon" href="<?= base_url("assets/images/favipn.ico"); ?>">
	<title>CORPORATE RH - LMS - Solicitação de Faturamento</title>
	<link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
	<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">

	<!--HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries-->
	<!--WARNING: Respond.js doesn't work if you view the page via file://-->
	<!--[if lt IE 9]>
	<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
	<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->

	<script src="<?= base_url("assets/js/jquery.js"); ?>"></script>
	<style>
		@page {
			margin: 40px 20px;
		}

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
		<table id="table" class="table table-condensed">
			<thead>
			<tr>
				<td style="width: auto;">
					<img src="<?= base_url('imagens/usuarios/' . $empresa->foto) ?>" align="left"
						 style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
				</td>
				<td style="width: 100%; vertical-align: top;">
					<p>
						<img src="<?= base_url('imagens/usuarios/' . $empresa->foto_descricao) ?>" align="left"
							 style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
					</p>
				</td>
				<?php if ($is_pdf == false): ?>
					<td nowrap class="text-right">
						<?php if ($recuperar): ?>
							<a class="btn btn-sm btn-primary"
							   href="<?= site_url('icom/sessoes_libras/solicitacao_faturamento/q?' . $query_string); ?>"
							   title="Recuperar original"><i class="glyphicon glyphicon-refresh"></i> Recuperar original</a>
						<?php else: ?>
							<a class="btn btn-sm btn-primary"
							   href="<?= site_url('icom/sessoes_libras/solicitacao_faturamento/q?' . $query_string); ?>"
							   title="Recuperar salvo"><i class="glyphicon glyphicon-refresh"></i> Recuperar salvo</a>
						<?php endif; ?>
						<button onclick="validarFaturamento();" class="btn btn-sm btn-success" id="validar"
								title="Validar"><i class="glyphicon glyphicon-saved"></i> Validar
						</button>
						<button onclick="salvarFaturamento();" class="btn btn-sm btn-success" id="salvar"
								title="Salvar"><i class="glyphicon glyphicon-floppy-disk"></i> Salvar
						</button>
						<!--<button onclick="excluirFaturamento();" class="btn btn-sm btn-danger" id="excluir"
								title="Apagar"><i class="glyphicon glyphicon-trash"></i> Apagar
						</button>-->
						<a id="pdf" class="btn btn-sm btn-info"
						   href="<?= site_url('icom/sessoes_libras/imprimir_solicitacao_faturamento/q?' . $query_string_pdf); ?>"
						   title="Exportar PDF"><i class="glyphicon glyphicon-print"></i> Imprimir</a>
						<button class="btn btn-sm btn-default" onclick="javascript:window.close()"><i
								class="glyphicon glyphicon-remove"></i> Fechar
						</button>
						<br>
						<br>
						<label class="checkbox-inline">
							<input type="checkbox" id="bloquear_alteracoes" value="1" autocomplete="off"
								   onclick="alternarBloqueioFaturamento(this);" <?= $faturamento->bloqueado ? 'checked' : ''; ?>>
							Bloquear alterações
						</label>
					</td>
				<?php endif; ?>
			</tr>
			<tr style='border-top: 5px solid #ddd; border-bottom: 5px solid #ddd;'>
				<th colspan="<?= $is_pdf == false ? '3' : '2' ?>" style="padding-bottom: 8px; text-align: center;">
					<h3 class="text-center" style="font-weight: bold;">SOLICITAÇÃO DE FATURAMENTO - INTÉRPRETE DE
						LIBRAS</h3>
				</th>
			</tr>
			</thead>
		</table>
		<table id="faturamento" class="table table-condensed" width="100%">
			<tr style='border-bottom: 1px solid #ddd;'>
				<td colspan="2">
					<h4>Cliente: <?= $faturamento->nome_cliente ?></h4>
				</td>
			</tr>
			<tr>
				<td colspan="2">
					<span style="font-weight: bold;">Endereço:</span> <?= $faturamento->endereco ?>
				</td>
			</tr>
			<tr>
				<td>
					<span style="font-weight: bold;">CNPJ:</span> <?= $faturamento->cnpj ?>
				</td>
				<td>
					<span
						style="font-weight: bold;">Período:</span> <?= $faturamento->nome_mes_referencia . '/' . $faturamento->ano_referencia; ?>
				</td>
			</tr>
			<tr>
				<td>
					<span style="font-weight: bold;">E-mail de contato:</span> <?= $faturamento->email ?>
				</td>
				<td>
					<span style="font-weight: bold;">Pessoa de contato:</span> <?= $faturamento->contato ?>
				</td>
			</tr>
			<?php if (!empty($faturamento->contato_secundario) or !empty($faturamento->email_secundario)) : ?>
				<tr>
					<td>
						<span
							style="font-weight: bold;">E-mail de contato 2:</span> <?= $faturamento->email_secundario ?>
					</td>
					<td>
						<span
							style="font-weight: bold;">Pessoa de contato 2:</span> <?= $faturamento->contato_secundario ?>
					</td>
				</tr>
			<?php endif; ?>
			<?php if ($is_pdf): ?>
				<tr>
					<td>
						<span
							style="font-weight: bold;">Condições de pagamento:</span> <?= $faturamento->condicoes_pagamento ?>
					</td>
					<td>
						<span
							style="font-weight: bold;">Nome responsável faturmento:</span> <?= $faturamento->assinatura_validador ?>
					</td>
				</tr>
				<tr>
					<td>
						<span
							style="font-weight: bold;">Telefone responsável faturamento:</span> <?= $faturamento->telefone_validador ?>
					</td>
					<td>
						<span
							style="font-weight: bold;">E-mail responsável faturamento:</span> <?= $faturamento->email_validador ?>
					</td>
				</tr>
				<tr>
					<td>
						<span
							style="font-weight: bold;">CC:</span> <?= $faturamento->centro_custo ?>
					</td>
					<td>
						<span style="font-weight: bold;">Data validação: </span><?= $faturamento->data_validacao ?>
					</td>
				</tr>
				<tr>
					<td>
						<span
							style="font-weight: bold;">Qtde. horas contratadas: </span><?= number_format($faturamento->qtde_horas_contratadas, 2, ',', '') ?>
					</td>
					<td>
						<span
							style="font-weight: bold;">Valor hora contratado (R$): </span><?= number_format($faturamento->valor_hora_contratado, 2, ',', '.') ?>
					</td>
				</tr>
				<tr>
					<td>
						<span
							style="font-weight: bold;">Valor minutos excedentes (R$): </span><?= number_format($faturamento->valor_minutos_excedidos, 2, ',', '.') ?>
					</td>
					<td>
						<span
							style="font-weight: bold;">Qtde. minutos excedentes: </span><?= number_format($faturamento->qtde_minutos_excedentes, 2, ',', '') ?>
					</td>
				</tr>
				<tr>
					<td>
						<span
							style="font-weight: bold;">Valor faturamento excedente (R$): </span><?= number_format($faturamento->valor_faturamento_excedente, 2, ',', '.') ?>
					</td>
					<td>
						<span
							style="font-weight: bold;">Observações do cliente: </span><?= $faturamento->observacoes_cliente ?>
					</td>
				</tr>
				<?php if ($observacoes_impresso): ?>
					<tr>
						<td colspan="2">
							<span
								style="font-weight: bold;">Observações de faturamento: </span><?= $faturamento->observacoes ?>
						</td>
					</tr>
				<?php endif; ?>
			<?php else: ?>
				<tr>
					<td colspan="2">
						<div class="row">
							<div class="col col-sm-6">
								<div class="form-group">
									<label for="condicoes_pagamento">Condições de pagamento:</label>
									<input type="text" class="form-control" id="condicoes_pagamento" autocomplete="off"
										   value="<?= $faturamento->condicoes_pagamento ?>">
								</div>
							</div>
							<div class="col col-sm-6">
								<div class="form-group">
									<label for="centro_custo">CC:</label>
									<input type="text" class="form-control" id="centro_custo" autocomplete="off"
										   value="<?= $faturamento->centro_custo ?>">
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col col-sm-6">
								<div class="form-group">
									<label for="assinatura_validador">Nome responsável faturamento:</label>
									<input type="text" class="form-control" autocomplete="off"
										   id="assinatura_validador"
										   value="<?= $faturamento->assinatura_validador; ?>">
								</div>
							</div>
							<div class="col col-sm-6">
								<div class="form-group">
									<label for="telefone_validador">Telefone responsável faturamento:</label>
									<input type="text" class="form-control" autocomplete="off"
										   id="telefone_validador"
										   value="<?= $faturamento->telefone_validador; ?>">
								</div>
							</div>
							<div class="col col-sm-6">
								<div class="form-group">
									<label for="email_validador">E-mail responsável faturamento:</label>
									<input type="text" class="form-control" autocomplete="off"
										   id="email_validador"
										   value="<?= $faturamento->email_validador; ?>">
								</div>
							</div>
							<div class="col col-sm-2">
								<div class="form-group">
									<label for="data_validacao">Data validação:</label>
									<input type="text" class="form-control text-center date" id="data_validacao"
										   autocomplete="off"
										   value="<?= $faturamento->data_validacao ?>" placeholder="dd/mm/aaaa">
								</div>
							</div>
							<div class="col col-sm-2">
								<div class="form-group">
									<label for="qtde_horas_contratadas">Qtde. horas contratadas:</label>
									<input type="text" class="form-control hora calculo_automatico"
										   id="qtde_horas_contratadas" autocomplete="off"
										   value="<?= number_format($faturamento->qtde_horas_contratadas, 2, ',', '') ?>">
								</div>
							</div>
						</div>

						<div class="row">

							<div class="col col-sm-3">
								<div class="form-group">
									<label for="valor_hora_contratado">Valor hora contratado:</label>
									<div class="input-group">
										<span class="input-group-addon">R$</span>
										<input type="text" class="form-control valor" id="valor_hora_contratado"
											   autocomplete="off"
											   value="<?= number_format($faturamento->valor_hora_contratado, 2, ',', '.') ?>">
									</div>
								</div>
							</div>
							<div class="col col-sm-3">
								<div class="form-group">
									<label for="valor_minutos_excedidos">Valor minutos excedentes:</label>
									<div class="input-group">
										<span class="input-group-addon">R$</span>
										<input type="text" class="form-control valor calculo_automatico"
											   id="valor_minutos_excedidos"
											   autocomplete="off"
											   value="<?= number_format($faturamento->valor_minutos_excedidos, 2, ',', '.') ?>">
									</div>
								</div>
							</div>
							<div class="col col-sm-3">
								<div class="form-group">
									<label for="qtde_minutos_excedentes">Qtde. minutos excedentes:</label>
									<!--									<input type="text" class="form-control hora" onclick="calculoAutomatico();"-->
									<!--										   id="qtde_minutos_excedentes" autocomplete="off"-->
									<!--										   value="0,00">-->
									<input type="text" class="form-control hora" onclick="calculoAutomatico();"
										   id="qtde_minutos_excedentes" autocomplete="off"
										   value="
									<?= number_format($faturamento->qtde_minutos_excedentes, 2, ',', ''); ?>">
								</div>
							</div>
							<div class="col col-sm-3">
								<div class="form-group">
									<label for="valor_faturamento_excedente">Valor faturamento excedente:</label>
									<div class="input-group">
										<span class="input-group-addon">R$</span>
										<!--										<input type="text" class="form-control valor calculo_automatico"-->
										<!--											   id="valor_faturamento_excedente"-->
										<!--											   autocomplete="off"-->
										<!--											   value="0,00">-->
										<input type="text" class="form-control valor calculo_automatico"
											   id="valor_faturamento_excedente"
											   autocomplete="off"
											   value="
										<?= number_format($faturamento->valor_faturamento_excedente, 2, ',', '.'); ?>">
									</div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col col-sm-12">
								<div class="form-group">
									<label for="observacoes">Observações:</label>
									<textarea id="observacoes" name="observacoes" class="form-control"
											  rows="3"><?= $faturamento->observacoes ?></textarea>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col col-sm-8">
								<label class="checkbox-inline">
									<input type="checkbox" id="observacoes_impressso" value="1" autocomplete="off"
										   checked> incluir observações no relatório impresso
								</label>
							</div>
						</div>
						<br>
					</td>
				</tr>
				<tr>
					<td colspan="4">
						<div class="row">
							<label class="col-sm-3 text-right control-label">Incluir campos no relatório:</label>
							<div class="col col-sm-8">
								<label class="checkbox-inline">
									<input type="checkbox" id="interpretes" value="1" autocomplete="off" checked> Nome
									intérprete
								</label>
								<label class="checkbox-inline">
									<input type="checkbox" id="inicio_termino" value="2" autocomplete="off">
									Início/término
								</label>
								<!--<label class="checkbox-inline">
									<input type="checkbox" id="calculo_automatico" value="3" autocomplete="off"
										   onchange="calculoAutomatico();"> Cálculo de minutos excedentes
								</label>-->
							</div>
						</div>
					</td>
				</tr>
			<?php endif; ?>
		</table>
	</htmlpageheader>
	<sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>

	<hr>

	<div>
		<table id="table_faturamento" class="table table-bordered table-condensed">
			<thead>
			<tr class="success">
				<th colspan="9" class="text-center"><h3><strong>DESCRIÇÃO DOS SERVIÇOS PRESTADOS</strong></h3></th>
			</tr>
			<tr class="active">
				<th>N&ordm;</th>
				<th>Data</th>
				<?php if ($is_pdf): ?>
					<th>Início/término</th>
					<th>Qtde. horas</th>
					<th>Requisitante</th>
					<th>Título do evento</th>
					<th>Nome intérprete</th>
					<th>Valor hora/minuto (R$)</th>
					<th>Valor total (R$)</th>
				<?php else: ?>
					<th nowrap>Início/término</th>
					<th nowrap>Qtde. horas</th>
					<th width="30%">Requisitante</th>
					<th width="40%">Título do evento</th>
					<th width="30%">Nome intérprete</th>
					<th nowrap>Valor hora/minuto (R$)</th>
					<th nowrap>Valor total (R$)</th>
				<?php endif; ?>
			</tr>
			</thead>
			<tbody>
			<?php if (count($eventos) == 0): ?>
				<tr>
					<td colspan="9" class="text-center">Nenhum registro encontrado</td>
				</tr>
			<?php else: ?>
				<?php foreach ($eventos as $k => $evento): ?>
					<tr>
						<td class="text-right"><?= $k + 1; ?></td>
						<td class="text-center"><?= $evento->data_evento; ?></td>
						<td class="text-center"><?= $evento->horario_inicio_termino; ?></td>
						<td class="text-center"><?= number_format($evento->qtde_sessoes, 4, ',', ''); ?></td>
						<td><?= $evento->requisitante_evento; ?></td>
						<td><?= $evento->titulo_evento; ?></td>
						<td><?= $evento->nome_solicitante; ?></td>
						<td class="text-center"><?= number_format($evento->valor_hora, 2, ',', ''); ?></td>
						<td class="text-center"><?= number_format($evento->valor_total, 2, ',', ''); ?></td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
			</tbody>
			<tfoot>
			<tr class="active">
				<th colspan="3" class=" text-right text-nowrap">Total horas</th>
				<th class="text-center"><?= number_format($faturamento->total_horas, 4, ',', '.'); ?></th>
				<th colspan="4" class=" text-right text-nowrap">Faturamento mensal</th>
				<th class="text-center"><?= number_format($faturamento->valor_franquia, 2, ',', '.'); ?></th>
			</tr>
			<tr class="active">
				<th colspan="9" class=" text-center text-nowrap">Faturamento excedente</th>
			</tr>
			<tr class="active">
				<th colspan="4" class=" text-center text-nowrap">Minutos excedentes</th>
				<th class="text-center"
					id="minutos_excedentes"><?= number_format($faturamento->qtde_minutos_excedentes, 2, ',', ''); ?></th>
				<th class=" text-center text-nowrap">Valor minutos excedentes</th>
				<th class="text-center"><?= number_format($faturamento->valor_minutos_excedidos, 2, ',', '.'); ?></th>
				<th class=" text-center text-nowrap">Total excedente</th>
				<!--				<th class="text-center" id="total_excedente">0,00</th>-->
				<th class="text-center" id="total_excedente">
					<?= number_format($faturamento->valor_faturamento_excedente, 2, ',', '.'); ?></th>
			</tr>
			<tr class="active">
				<th colspan="6" class=" text-center text-nowrap">Total Horas</th>
				<th class="text-center"><?= number_format($faturamento->total_sessoes, 2, ',', ''); ?></th>
				<th class="text-center text-nowrap">Valor Total Mensal (R$)</th>
				<th class="text-center"
					id="valor_total_mensal"><?= number_format($faturamento->valor_total, 2, ',', '.'); ?></th>
			</tr>
			</tfoot>
		</table>

		<br>
		<br>
		<br>
		<table class="table table-condensed">
			<tbody>
			<tr>
				<td style="border: 0; text-align: center; width: 50%;"><br><br>&nbsp;</td>
				<td style="border: 0; text-align: center;">
					<h4>São Paulo, <?= $data_atual; ?></h4>
					<!-- <br><br>_____________________________________________________________<br>Assinatura -->
					<img src="<?= base_url('arquivos/icom/Assinatura-Coordenador.jpg'); ?>">
				</td>
			</tr>
			</tbody>
		</table>

	</div>


</div>

<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

<script>

	const query_string = "<?= $query_string ?>";
	const id = "<?= $faturamento->id; ?>";
	const id_cliente = "<?= $faturamento->id_cliente; ?>";
	const cnpj = "<?= $faturamento->cnpj; ?>";
	const endereco = "<?= $faturamento->endereco; ?>";
	const email = "<?= $faturamento->email; ?>";
	const contato = "<?= $faturamento->contato; ?>";
	const email_secundario = "<?= $faturamento->email_secundario; ?>";
	const contato_secundario = "<?= $faturamento->contato_secundario; ?>";
	const mes_referencia = "<?= $faturamento->mes_referencia; ?>";
	const ano_referencia = "<?= $faturamento->ano_referencia; ?>";
	const total_sessoes = "<?= $faturamento->total_sessoes; ?>";
	const valor_franquia = "<?= $faturamento->valor_franquia; ?>";
	let valor_total = "<?= $faturamento->valor_total; ?>";

	$('.date').mask('00/00/0000');
	$('.hora').mask('##0,00', {'reverse': true});
	$('.valor').mask('##.###.##0,00', {'reverse': true});

	$('.calculo_automatico').on('change', function () {
		if ($('#calculo_automatico').is(':checked')) {
			calculoAutomatico(true);
		}
	});

	$('#observacoes_impressso').on('change', function () {
		let href = $('#pdf').prop('href');
		href = href.replace(/&obs=1/, '');
		if (this.checked) {
			href = href + '&obs=1';
		}
		$('#pdf').prop('href', href);
	});


	function calculoAutomatico(reset = false) {
		let qtde_minutos_excedentes;
		if ($('#calculo_automatico').is(':checked')) {
			const qtde_horas_contratadas = parseFloat($('#qtde_horas_contratadas').val().replace('.', '').replace(',', '.'));
			// qtde_minutos_excedentes = (parseFloat(total_sessoes) - qtde_horas_contratadas) * 60;
			if (reset) {
				qtde_minutos_excedentes = 0;
			} else {
				qtde_minutos_excedentes = parseFloat($('#qtde_minutos_excedentes').val().replace('.', '').replace(',', '.'));
			}
		} else {
			qtde_minutos_excedentes = parseFloat($('#qtde_minutos_excedentes').val().replace('.', '').replace(',', '.'));
		}

		const valor_minutos_excedidos = parseFloat($('#valor_minutos_excedidos').val().replace('.', '').replace(',', '.'));
		const total = parseFloat((qtde_minutos_excedentes * valor_minutos_excedidos).toFixed(2)).toLocaleString('pt-BR', {'minimumFractionDigits': 2});
		valor_total = ((qtde_minutos_excedentes * valor_minutos_excedidos) + parseFloat(valor_franquia)).toFixed(2);
		valor_total = parseFloat(valor_total).toLocaleString('pt-BR', {'minimumFractionDigits': 2});

		qtde_minutos_excedentes = parseFloat(qtde_minutos_excedentes.toFixed(2)).toLocaleString('pt-BR', {'minimumFractionDigits': 2});
		$('#qtde_minutos_excedentes').val(qtde_minutos_excedentes);
		$('#minutos_excedentes').text(qtde_minutos_excedentes);

		$('#valor_faturamento_excedente').val(total);
		$('#total_excedente').html(total);

		$('#valor_total_mensal').html(valor_total);
	}


	function toggleVis(e) {
		let column = $('#table_faturamento tr th:eq(' + e + ')');
		let column2 = $('#table_faturamento tr th:eq(6)');
		// column.visible(!column.visible());
		column.visible($('#apontamento_web_coordenadas').is(':checked'));
		// column2.visible(!column2.visible());
		column2.visible($('#apontamento_web_coordenadas').is(':checked'));
	}


	function validarFaturamento() {
		$.ajax({
			'url': '<?= site_url('icom/sessoes_libras/validar_solicitacao_faturamento') ?>',
			'type': 'POST',
			'data': {
				'id': id,
				'id_cliente': id_cliente,
				'cnpj': cnpj,
				'endereco': endereco,
				'email': email,
				'contato': contato,
				'email_secundario': email_secundario,
				'contato_secundario': contato_secundario,
				'mes_referencia': mes_referencia,
				'ano_referencia': ano_referencia,
				'total_sessoes': total_sessoes,
				'valor_total': valor_total,
				'condicoes_pagamento': $('#condicoes_pagamento').val(),
				'centro_custo': $('#centro_custo').val(),
				'valor_hora_contratado': $('#valor_hora_contratado').val(),
				'valor_minutos_excedidos': $('#valor_minutos_excedidos').val(),
				'qtde_horas_contratadas': $('#qtde_horas_contratadas').val(),
				'qtde_minutos_excedentes': $('#qtde_minutos_excedentes').val(),
				'valor_faturamento_excedente': $('#valor_faturamento_excedente').val(),
				'observacoes': $('#observacoes').val(),
			},
			'dataType': 'json',
			'beforeSend': function () {
				$('#validar').prop('disabled', true).html('<i class="glyphicon glyphicon-saved"></i> Validando...');
			},
			'success': function (json) {
				if (json.status === true) {
					alert('Solicitação de faturamento validada com sucesso!');
					window.location = window.location.href.replace(/&recuperar=\w*/, '');
				} else {
					alert(json.status);
				}
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Não foi possível validar a solicitação de faturamento');
			},
			'complete': function () {
				$('#validar').prop('disabled', false).html('<i class="glyphicon glyphicon-saved"></i> Validar');
			}
		});
	}


	function salvarFaturamento() {
		$.ajax({
			'url': '<?= site_url('icom/sessoes_libras/salvar_solicitacao_faturamento') ?>',
			'type': 'POST',
			'data': {
				'id': id,
				'id_cliente': id_cliente,
				'cnpj': cnpj,
				'endereco': endereco,
				'email': email,
				'contato': contato,
				'email_secundario': email_secundario,
				'contato_secundario': contato_secundario,
				'mes_referencia': mes_referencia,
				'ano_referencia': ano_referencia,
				'total_sessoes': total_sessoes,
				'valor_total': valor_total,
				'condicoes_pagamento': $('#condicoes_pagamento').val(),
				'centro_custo': $('#centro_custo').val(),
				'assinatura_validador': $('#assinatura_validador').val(),
				'telefone_validador': $('#telefone_validador').val(),
				'email_validador': $('#email_validador').val(),
				'data_validacao': $('#data_validacao').val(),
				'valor_hora_contratado': $('#valor_hora_contratado').val(),
				'valor_minutos_excedidos': $('#valor_minutos_excedidos').val(),
				'qtde_horas_contratadas': $('#qtde_horas_contratadas').val(),
				'qtde_minutos_excedentes': $('#qtde_minutos_excedentes').val(),
				'valor_faturamento_excedente': $('#valor_faturamento_excedente').val(),
				'observacoes': $('#observacoes').val(),
			},
			'dataType': 'json',
			'beforeSend': function () {
				$('#salvar').prop('disabled', true).html('<i class="glyphicon glyphicon-floppy-disk"></i> Salvando...');
			},
			'success': function (json) {
				if (json.status === true) {
					alert('Solicitação de faturamento salva com sucesso!');
					window.location = window.location.href.replace(/&recuperar=\w*/, '');
				} else {
					alert(json.status);
				}
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Não foi possível salvar a solicitação de faturamento');
			},
			'complete': function () {
				$('#salvar').prop('disabled', false).html('<i class="glyphicon glyphicon-floppy-disk"></i> Salvar');
			}
		});
	}


	function excluirFaturamento() {
		if (confirm('Deseja remover?')) {
			$.ajax({
				'url': '<?= site_url('icom/sessoes_libras/excluir_faturamento') ?>',
				'type': 'POST',
				'dataType': 'json',
				'data': {'id': id},
				'success': function (json) {
					if (json.status) {
						alert('Solicitação de faturamento excluída com sucesso!');
						window.location = window.location.href.replace(/&recuperar=\w*/, '');
					} else if (json.erro) {
						alert(json.erro);
					}
				}
			});
		}
	}


	function alternarBloqueioFaturamento(elem) {
		let bloqueado = elem.checked ? '1' : '0';
		$.ajax({
			'url': '<?= site_url('icom/sessoes_libras/alternar_bloqueio_faturamento') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {
				'id': '<?= $faturamento->id; ?>',
				'bloqueado': bloqueado
			},
			'success': function (json) {
				if (json.status) {
					if (bloqueado) {
						alert('Solicitação de faturamento bloqueada com sucesso!');
					} else {
						alert('Solicitação de faturamento desbloqueada com sucesso!');
					}
				} else if (json.erro) {
					alert(json.erro);
				}
			}
		});
	}

</script>

</body>
</html>
