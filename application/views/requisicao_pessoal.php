<?php require_once 'header.php'; ?>

<section id="main-content">
	<section class="wrapper">

		<div class="row">
			<div class="col-md-12">
				<div id="alert"></div>
				<ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
					<?php if ($modulo): ?>
						<li class="active">Gerenciar Requisições de Pessoal - <?= $modulo; ?></li>
					<?php else: ?>
						<li class="active">Gerenciar Requisições de Pessoal</li>
					<?php endif; ?>
				</ol>
				<div class="row">
					<div class="col-xs-8">
						<button class="btn btn-info" onclick="addRequisicao()">
							<i class="glyphicon glyphicon-plus"></i> Nova requisição de pessoal
						</button>
						<button class="btn btn-primary" onclick="relatorioConsolidado();">
							<i class="fa fa-print"></i> Relatório consolidado
						</button>
						<button class="btn btn-primary" onclick="relatorioSlas();">
							<i class="fa fa-print"></i> Relatório de SLAs
						</button>
					</div>
					<div class="col-xs-4 text-right">
						<button class="btn btn-sm btn-info" onclick="exportarPdf();">
							<i class="glyphicon glyphicon-download-alt"></i> Exportar PDF
						</button>
						<button class="btn btn-sm btn-success" onclick="exportarXlsx();">
							<i class="fa fa-file-excel-o"></i> Exportar planilha
						</button>
					</div>
				</div>
				<!--                    <a class="btn btn-primary" href="-->
				<?php //= site_url('requisicao_pessoal_vagas'); ?><!--">Relatório - RPs x-->
				<!--                        Status</a>-->
				<?php if (!($id_depto === '5' or $depto === 'Cuidadores')): ?>
					<!--                        <a class="btn btn-primary" href="<?php //echo site_url('requisicao_pessoal_consolidados'); ?>">Consolidado
                            geral</a>-->
				<?php endif ?>
				<br/>
				<br/>
				<div class="row">
					<div class="col-md-12">
						<div class="well well-sm">
							<div class="row">
								<div class="col-md-4">
									<label class="control-label">Filtrar por status</label>
									<select id="status" class="form-control filtro input-sm"
											autocomplete="off">
										<option value="">Todas</option>
										<option value="A,G,P,R" selected>Aguardando aprovação + Ativas + Fechadas
											parcialmente + Pendências na RP
										</option>
										<option value="A">Ativas</option>
										<option value="S">Suspensas</option>
										<option value="T">Testes</option>
										<option value="C">Canceladas</option>
										<option value="G">Aguardando aprovação</option>
										<option value="F">Fechadas</option>
										<option value="P">Fechadas parcialmente</option>
										<option value="R">Pendências na RP</option>
										<option value="D">Deletadas</option>
									</select>
								</div>
								<div class="col-md-4">
									<label class="control-label">Filtrar por estágio</label>
									<select id="estagio" class="form-control filtro input-sm"
											autocomplete="off">
										<option value="">Todos</option>
										<option value="1">1. Abertura da vaga pelo solicitante</option>
										<!--										<option value="2">2. Validação e alinhamento do perfil</option>-->
										<option value="3">2. Início da triagem</option>
										<option value="4">3. Entrevistas com candidatos</option>
										<option value="5">4. Envio do parecer ao gestor</option>
										<option value="6">5. Entrevista com gestor</option>
										<!--										<option value="7">7. Parecer final do gestor</option>-->
										<option value="8">6. Aprovação</option>
										<option value="9">7. Envio de documentos e exame médico</option>
										<!--										<option value="10">10. Contratação/admissão</option>-->
										<!--										<option value="11">Faturamento</option>-->
										<!--										<option value="12">Processo finalizado</option>-->
									</select>
								</div>
								<div class="col-md-3">
									<label class="control-label">Filtrar por município</label>
									<?= form_dropdown('', $municipios, '', 'id="municipio" class="form-control filtro input-sm" autocomplete="off"'); ?>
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
							<div class="row">
								<div class="col-md-4">
									<label class="control-label">Filtrar por departamento</label>
									<?= form_dropdown('', ['' => 'Todos'] + $deptos, '', 'id="depto" class="form-control filtro input-sm" autocomplete="off"'); ?>
								</div>
								<div class="col-md-4">
									<label class="control-label">Filtrar por cargo</label>
									<?= form_dropdown('', ['' => 'Todos'] + $cargos, '', 'id="cargo" class="form-control filtro input-sm" autocomplete="off"'); ?>
								</div>
								<div class="col-md-2">
									<label class="control-label">Data início</label>
									<input type="text" id="data_inicio"
										   class="form-control input-sm text-center filtro data"
										   placeholder="dd/mm/aaaa" autocomplete="off">
								</div>
								<div class="col-md-2">
									<label class="control-label">Data término</label>
									<input type="text" id="data_termino"
										   class="form-control input-sm text-center filtro data"
										   placeholder="dd/mm/aaaa" autocomplete="off">
								</div>
							</div>
						</div>
					</div>
				</div>
				<table id="table" class="table table-striped" style="width: 100%; border-spacing: 0;">
					<thead>
					<tr>
						<th>Req.</th>
						<th>Abertura</th>
						<th>Início</th>
						<th>Fech.</th>
						<th>SLA em dias</th>
						<th>Canc.</th>
						<th>Justificativa contratação</th>
						<th>Status</th>
						<th>Estágio</th>
						<th>Selecionador(a)</th>
						<th>Total vagas</th>
						<th>Cargo/função</th>
						<th>Depto./Área/requisitante - Empresa/requisitante</th>
						<th>Qtde. vagas</th>
						<th>Previsão início</th>
						<th>Cargo/função</th>
						<th>Município</th>
						<th>Qtd vgs. abertas</th>
						<th>Qtd vgs. preenchidas</th>
						<th>Ações</th>
					</tr>
					</thead>
					<tbody>
					</tbody>
				</table>
			</div>
		</div>

		<div class="modal fade" id="modal_form" role="dialog">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
								aria-hidden="true">&times;</span></button>
						<h3 class="modal-title">Editar requisição de pessoal</h3>
					</div>
					<div class="modal-body form">
						<h3 class="text-danger"><strong>Campos marcados com "*" são obrigatórios</strong></h3>
						<form action="#" id="form" class="form-horizontal">
							<!--                                <input type="hidden" value="" name="id"/>-->
							<input type="hidden" name="numero" value="">
							<div class="form-body">
								<div class="row">
									<div class="col-md-7">
										<div class="row form-group">
											<label class="control-label col-md-3">N&ordm; da requisição</label>
											<div class="col-md-3">
												<input name="id" class="form-control text-right" type="text"
													   readonly="">
											</div>
											<label class="control-label col-md-1 text-danger text-nowrap"
												   style="padding-left: 5px;"><strong>Perfil
													*</strong></label>
											<div class="col-md-5">
												<select name="requisicao_confidencial" class="form-control">
													<option value="">selecione...</option>
													<option value="0">Não confidencial</option>
													<option value="1">Confidencial</option>
												</select>
											</div>
										</div>
									</div>
									<div class="col-sm-5 text-right">
										<?php if ($aprovadores): ?>
											<button type="button" id="btnAprovarContratacao2"
													onclick="aprovarContratacao()"
													class="btn btn-success" disabled="">Aprovar contratação
											</button>
										<?php endif; ?>
										<button type="button" id="btnSave" onclick="save()" class="btn btn-success">
											Salvar
										</button>
										<button type="button" class="btn btn-default" data-dismiss="modal">
											Cancelar
										</button>
									</div>
								</div>
								<hr>
								<!--                                    --><?php //if ($usuario['depto'] == 'Gestão de Pessoas'): ?>
								<div class="row form-group">
									<label class="control-label col-md-2">Selecionador(a) 1</label>
									<div class="col-md-9">
										<select name="selecionador" class="form-control">
											<option value="">selecione...</option>
										</select>
									</div>
									<!--<label class="control-label col-md-1">SPA</label>
									<div class="col-md-2">
										<input name="spa" class="form-control" type="number" size="6">
									</div>-->
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Selecionador(a) 2</label>
									<div class="col-md-9">
										<select name="selecionador_2" class="form-control">
											<option value="">selecione...</option>
										</select>
									</div>
								</div>

								<!--                                    --><?php //endif; ?>

								<div class="row form-group">
									<label class="control-label col-md-2">Tipo de vaga <span
											class="text-danger">*</span></label>
									<div class="col-md-2">
										<select name="tipo_vaga" class="form-control">
											<option value="I">Interna</option>
											<option value="E">Externa</option>
										</select>
									</div>
									<div class="col-md-3">
										<div class="checkbox">
											<label>
												<input name="vagas_deficiente" value="1" type="checkbox"> Vagas para
												deficientes
											</label>
										</div>
									</div>
								</div>
								<?php if ($tipo == 'empresa' or true): ?>
									<div class="row form-group">
										<label class="control-label col-md-2">Status <span
												class="text-danger">*</span></label>
										<div class="col-md-3">
											<select name="status" class="form-control">
												<option value="A">Ativa</option>
												<option value="S">Suspensa</option>
												<option value="T">Teste</option>
												<option value="C">Cancelada</option>
												<option value="G">Aguardando aprovação</option>
												<option value="F">Fechada</option>
												<option value="P">Fechada parcialmente</option>
												<option value="R">Pendências na RP</option>
											</select>
										</div>
										<div class="col-md-2">
											<button id="informar_pendencia" type="button" class="btn btn-warning"
													onclick="informarPendenciaRequisicao();">Informar requisitante sobre
												pendência
											</button>
										</div>
									</div>
								<?php endif; ?>
								<div class="row form-group">
									<label class="control-label col-md-2">Pendências na RP</label>
									<div class="col-md-9">
                                            <textarea name="descricao_pendencias" rows="3" style="color:#d9534f;"
													  class="form-control gestao_pessoas"></textarea>
									</div>
								</div>
								<?php if ($tipo == 'empresa' or true): ?>
									<div class="row form-group">
										<label class="control-label col-md-2" style="padding-right: 6px;">Estágio
											<span class="text-danger">*</span></label>
										<div class="col-md-4">
											<select name="estagio" class="form-control">
												<option value="1">1. Abertura da vaga pelo solicitante</option>
												<!--												<option value="2">2. Validação e alinhamento do perfil</option>-->
												<option value="3">2. Início da triagem</option>
												<option value="4">3. Entrevistas com candidatos</option>
												<option value="5">4. Envio do parecer ao gestor</option>
												<option value="6">5. Entrevista com gestor</option>
												<!--												<option value="7">7. Parecer final do gestor</option>-->
												<option value="8">6. Aprovação</option>
												<option value="9">7. Envio de documentos e exame médico</option>
												<!--												<option value="10">10. Contratação/admissão</option>-->
												<!--												<option value="11">Faturamento</option>-->
												<!--												<option value="12">Processo finalizado</option>-->
											</select>
										</div>
										<?php if ($id_depto === '7' or $depto === 'Gestão de Pessoas' or $tipo === 'empresa'): ?>
											<label class="control-label col-md-2">Data abertura RP <span
													class="text-danger">*</span></label>
											<div class="col-md-2">
												<input name="data_abertura" placeholder="dd/mm/aaaa"
													   class="form-control text-center data datas_estagio" type="text">
											</div>
										<?php else: ?>
											<input type="hidden" name="data_abertura">
										<?php endif; ?>
									</div>
								<?php endif; ?>
								<?php if ($id_depto === '7' or $depto === 'Gestão de Pessoas' or $tipo === 'empresa'): ?>
									<div class="row form-group gestao_pessoas">
										<!--<label class="control-label col-md-3">Data início processo seletivo</label>
										<div class="col-md-2">
											<input name="data_processo_seletivo" placeholder="dd/mm/aaaa"
												   class="form-control text-center data datas_estagio gestao_pessoas"
												   type="text">
										</div>
										<div class="col-sm-1">
											<input id="dias_ate_processo_seletivo" class="form-control text-center"
												   readonly title="Nº de dias a partir da abertura de RP">
										</div>-->
										<label class="control-label col-md-3">Início triagem</label>
										<div class="col-md-2">
											<input name="data_inicio_triagem" placeholder="dd/mm/aaaa"
												   class="form-control text-center data datas_estagio gestao_pessoas"
												   type="text">
										</div>
										<div class="col-sm-1">
											<input id="dias_ate_inicio_triagem" class="form-control text-center"
												   readonly title="Nº de dias a partir da abertura de RP">
										</div>
										<label class="control-label col-md-2">Entrevistas candidatos</label>
										<div class="col-md-2">
											<input name="data_entrevistas_candidatos" placeholder="dd/mm/aaaa"
												   class="form-control text-center data datas_estagio gestao_pessoas"
												   type="text">
										</div>
										<div class="col-sm-1">
											<input id="dias_ate_entrevistas_candidatos" class="form-control text-center"
												   readonly title="Nº de dias a partir da abertura de RP">
										</div>
									</div>
									<div class="row form-group gestao_pessoas">
										<label class="control-label col-md-3">Envio parecer gestor</label>
										<div class="col-md-2">
											<input name="data_envio_parecer_gestor" placeholder="dd/mm/aaaa"
												   class="form-control text-center data datas_estagio gestao_pessoas"
												   type="text">
										</div>
										<div class="col-sm-1">
											<input id="dias_ate_envio_parecer_gestor" class="form-control text-center"
												   readonly title="Nº de dias a partir da abertura de RP">
										</div>
										<label class="control-label col-md-2">Entrevistas com gestor</label>
										<div class="col-md-2">
											<input name="data_entrevista_gestor" placeholder="dd/mm/aaaa"
												   class="form-control text-center data datas_estagio gestao_pessoas"
												   type="text">
										</div>
										<div class="col-sm-1">
											<input id="dias_ate_entrevista_gestor" class="form-control text-center"
												   readonly title="Nº de dias a partir da abertura de RP">
										</div>
									</div>
									<!--<div class="row form-group gestao_pessoas">
										 <label class="control-label col-md-2">Parecer final gestor</label>
										<div class="col-md-2">
											<input name="data_parecer_final_gestor" placeholder="dd/mm/aaaa"
												   class="form-control text-center data datas_estagio gestao_pessoas"
												   type="text">
										</div>
										<div class="col-sm-1">
											<input id="dias_ate_parecer_final_gestor" class="form-control text-center"
												   readonly title="Nº de dias a partir da abertura de RP">
										</div>
										</div>-->
									<div class="row form-group gestao_pessoas">
										<label class="control-label col-md-3">Aprovação candidato</label>
										<div class="col-md-2">
											<input name="data_aprovacao_candidato" placeholder="dd/mm/aaaa"
												   class="form-control text-center data datas_estagio gestao_pessoas"
												   type="text">
										</div>
										<div class="col-sm-1">
											<input id="dias_ate_aprovacao_candidato" class="form-control text-center"
												   readonly title="Nº de dias a partir da abertura de RP">
										</div>
										<label class="control-label col-md-2">Envio docs. e exame médico</label>
										<div class="col-md-2">
											<input name="data_envio_docs_exame_medico" placeholder="dd/mm/aaaa"
												   class="form-control text-center data datas_estagio gestao_pessoas"
												   type="text">
										</div>
										<div class="col-sm-1">
											<input id="dias_ate_envio_docs_exame_medico"
												   class="form-control text-center" readonly
												   title="Nº de dias a partir da abertura de RP">
										</div>
									</div>
									<div class="row form-group gestao_pessoas">
										<!--<label class="control-label col-md-3">Contratação/admissão</label>
										<div class="col-md-2">
											<input name="data_contratacao_admisssao" placeholder="dd/mm/aaaa"
												   class="form-control text-center data datas_estagio gestao_pessoas"
												   type="text">
										</div>
										<div class="col-sm-1">
											<input id="dias_ate_contratacao_admisssao" class="form-control text-center"
												   readonly title="Nº de dias a partir da abertura de RP">
										</div>-->
										<label class="control-label col-md-3">Data fechamento RP</label>
										<div class="col-md-2">
											<input name="data_fechamento" placeholder="dd/mm/aaaa"
												   class="form-control text-center data datas_estagio gestao_pessoas"
												   type="text">
										</div>
										<div class="col-sm-1">
											<input id="dias_ate_fechamento" class="form-control text-center" readonly
												   title="Nº de dias a partir da abertura de RP">
										</div>
										<label class="control-label col-md-2">Data suspensão RP</label>
										<div class="col-md-2">
											<input name="data_suspensao" placeholder="dd/mm/aaaa"
												   class="form-control text-center data gestao_pessoas" type="text">
										</div>
									</div>
									<div class="row form-group gestao_pessoas">
										<label class="control-label col-md-3">Data cancelamento RP</label>
										<div class="col-md-2">
											<input name="data_cancelamento"
												   class="form-control text-center data gestao_pessoas"
												   type="text" placeholder="dd/mm/aaaa">
										</div>
									</div>
									<!--<div class="row form-group gestao_pessoas">
										<label class="control-label col-md-3">Data solicitação exame médico</label>
										<div class="col-md-2">
											<input name="data_solicitacao_exame"
												   class="form-control text-center data gestao_pessoas"
												   type="text" placeholder="dd/mm/aaaa">
										</div>
										<label class="control-label col-md-2">Dias ativos</label>
										<div class="col-md-2">
											<input name="dias_ativos" id="dias_ativos" class="form-control numero"
												   type="text">
										</div>
									</div>
									<div class="row form-group gestao_pessoas">

									</div>-->
								<?php else: ?>
									<input type="hidden" name="data_processo_seletivo">
									<input type="hidden" name="data_inicio_triagem">
									<input type="hidden" name="data_entrevistas_candidatos">
									<input type="hidden" name="data_envio_parecer_gestor">
									<input type="hidden" name="data_entrevista_gestor">
									<input type="hidden" name="data_parecer_final_gestor">
									<input type="hidden" name="data_aprovacao_candidato">
									<input type="hidden" name="data_envio_docs_exame_medico">
									<input type="hidden" name="data_contratacao_admisssao">
									<input type="hidden" name="data_fechamento">
									<input type="hidden" name="data_suspensao">
									<input type="hidden" name="data_cancelamento">
								<?php endif; ?>
								<div class="row form-group">
									<label class="control-label col-md-2">Departamento <span
											class="text-danger">*</span></label>
									<div class="col-md-9">
										<?= form_dropdown('id_depto', $deptos, "$id_depto", 'id="id_depto" class="form-control estrutura"'); ?>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Área <span
											class="text-danger">*</span></label>
									<div class="col-md-9">
										<?= form_dropdown('id_area', $areas, '', 'id="id_area" class="form-control estrutura"'); ?>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Setor <span
											class="text-danger">*</span></label>
									<div class="col-md-9">
										<?= form_dropdown('id_setor', $setores, '', 'id="id_setor" class="form-control estrutura"'); ?>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Requisitante <span
											class="text-danger">*</span></label>
									<div class="col-md-9 requisitante" id="externo">
										<?= form_dropdown('requisitante_externo', $requisitantes, '', 'class="form-control"'); ?>
									</div>
									<div class="col-md-9 requisitante" id="interno">
										<?= form_dropdown('requisitante_interno', $requisitantes, '', 'class="form-control"'); ?>
									</div>
								</div>
								<hr>
								<h5><strong>Dados do contrato e centro de custo</strong></h5>
								<div class="row form-group">
									<!--<label class="control-label col-md-2">N&ordm; contrato</label>
									<div class="col-md-3">
										<input name="numero_contrato" placeholder="Número do contrato"
											   class="form-control" type="text">
									</div>-->
									<label class="control-label col-md-2">Regime contratação <span
											class="text-danger">*</span></label>
									<div class="col-md-2">
										<?= form_dropdown('regime_contratacao', $regimes_contratacao, '1', 'class="form-control"') ?>
									</div>
									<!--</div>
									<div class="row form-group">-->
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2" for="centro_custo">Centro de custo</label>
									<div class="col-md-9">
										<div class="row">
											<div class="col-sm-4">
												<input name="centro_custo" id="centro_custo" class="form-control">
											</div>
											<label class="control-label text-danger text-nowrap col-md-3"
												   for="centro_custo">SELECIONE CENTRO DE CUSTO</label>
											<div class="col-sm-5">
												<?= form_dropdown('', $centros_custo, '', 'id="centros_custo" class="form-control"') ?>
											</div>
										</div>
										<span class="text-danger">
											<strong>Caso não exista o centro de custo que deseja, favor enviar e-mail para <a
													href="mailto:dp@ame-sp.org.br"><u>dp@ame-sp.org.br</u></a></strong>
										</span>
									</div>
								</div>
								<hr>
								<h5><strong>Dados da vaga</strong></h5>
								<div class="row form-group">
									<label class="control-label col-md-2">Cargo <span
											class="text-danger">*</span></label>
									<div class="col-md-9 cargo" id="cargo_externo">
										<input name="cargo_externo" class="form-control" type="text"
											   placeholder="Digite o nome do cargo (externo)">
									</div>
									<div class="col-md-9 cargo" id="cargo_interno">
										<?= form_dropdown('id_cargo', $cargos, '', 'class="form-control"'); ?>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Função <span
											class="text-danger">*</span></label>
									<div class="col-md-9 funcao" id="funcao_externa">
										<input name="funcao_externa" class="form-control" type="text"
											   placeholder="Digite o nome da função (externa)">
									</div>
									<div class="col-md-9 funcao" id="funcao_interna">
										<?= form_dropdown('id_funcao', $funcoes, '', 'class="form-control"'); ?>
									</div>
								</div>
								<div class="row form-group">
									<div class="col-md-9 col-md-offset-2">
										<label class="text-danger">
											<strong>Caso não exista cadastrado o Cargo e Função da vaga que deseja,
												favor enviar e-mail para <a href="mailto:dp@ame-sp.org.br"><u>dp@ame-sp.org.br</u></a></strong>
										</label>
									</div>
								</div>
								<!--<div class="row form-group cargo_funcao_alternativo">
									<label class="control-label col-md-2">Cargo/Função</label>
									<div class="col-md-9 funcao">
										<input name="cargo_funcao_alternativo" class="form-control" type="text"
											   placeholder="Digite o nome do cargo/função não cadastrado">
										<p class="text-danger"><strong>Utilize o campo acima caso a requisição se
												tratar de um novo Cargo/Função não cadastrado.</strong></p>
									</div>
								</div>-->
								<div class="row form-group">
									<label class="control-label col-md-2">Quantidade de vagas <span
											class="text-danger">*</span></label>
									<div class="col-md-3">
										<input name="numero_vagas" class="form-control" type="number" min="0"
											   step="1">
									</div>
									<label class="control-label col-md-3">Justificativa da contratação <span
											class="text-danger">*</span></label>
									<div class="col-md-3">
										<select name="justificativa_contratacao" class="form-control">
											<option value="">selecione...</option>
											<option value="S">Substituição</option>
											<option value="T">Transferência</option>
											<option value="A">Aumento de quadro</option>
											<option value="P">Temporário</option>
										</select>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Colaborador(a) a ser substituído(a)<span
											class="text-danger" id="substituto"> *</span></label>
									<div class="col-md-9">
                                            <textarea name="colaborador_substituto" class="form-control"
													  rows="1"></textarea>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Selecione responsável pela aprovação <span
											class="text-danger" id="aprovado_por"
											style="display:none;">*</span></label>
									<div class="col-md-9">
										<select name="aprovado_por" class="form-control">
											<option value="">selecione...</option>
										</select>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Data de aprovação</label>
									<div class="col-md-2">
										<input name="data_aprovacao" placeholder="dd/mm/aaaa"
											   class="form-control text-center data" type="text" readonly>
									</div>
									<?php if ($aprovadores): ?>
										<div class="col-md-2">
											<button type="button" id="btnAprovarContratacao"
													onclick="aprovarContratacao()"
													class="btn btn-success" disabled="">Aprovar contratação
											</button>
										</div>
									<?php endif; ?>
								</div>
								<div class="row form-group">
									<div class="col-md-3 col-md-offset-2">
										<div class="checkbox">
											<label>
												<input name="possui_indicacao" value="1" type="checkbox"
													   id="possui_indicacao"> A vaga possui indicação?
											</label>
										</div>
									</div>
								</div>
								<div class="row form-group">
									<div class="col-md-9 col-md-offset-2">
										<label class="text-danger"><strong>Indicações para preenchimento de vagas
												devem ser realizadas com bastante critério e consciência;
												preferencialmente quando os indicados são conhecidos e apresentam
												real potencial para desempenhar a função exigida pela vaga.<br>
												No campo "Responsável pela indicação" preencha os seguintes dados:
												Nome da pessoa responsável pela indicação, Empresa, Cargo, Telefone
												de contato.</strong></label>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Colaboradores indicados<span
											class="text-danger label_indicacao"> *</span></label>
									<div class="col-md-9">
                                            <textarea name="colaboradores_indicados"
													  class="form-control possui_indicacao" rows="2"></textarea>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Responsável pela indicação<span
											class="text-danger label_indicacao"> *</span></label>
									<div class="col-md-9">
                                            <textarea name="indicador_responsavel" class="form-control possui_indicacao"
													  rows="2" maxlength="255"></textarea>
									</div>
								</div>

								<div id="dados_cuidadores" style="display: none;">
									<hr>
									<h5><strong>Candidato departamento Cuidadores - dados complementares</strong>
									</h5>
									<div class="row form-group">
										<label class="control-label col-md-2">Nome do pai<span
												class="text-danger"> *</span></label>
										<div class="col-md-9">
											<input name="nome_pai" class="form-control" type="text"
												   placeholder="Nome do pai">
										</div>
									</div>
									<div class="row form-group">
										<label class="control-label col-md-2">Nome da mãe<span
												class="text-danger"> *</span></label>
										<div class="col-md-9">
											<input name="nome_mae" class="form-control" type="text"
												   placeholder="Nome da mãe">
										</div>
									</div>
									<div class="row form-group">
										<label class="control-label col-md-2">Data nascimento<span
												class="text-danger"> *</span></label>
										<div class="col-md-2">
											<input name="data_nascimento" class="form-control text-center data"
												   type="text" placeholder="dd/mm/aaaa">
										</div>
										<label class="control-label col-md-1">RG<span
												class="text-danger"> *</span></label>
										<div class="col-md-2">
											<input name="rg" class="form-control rg" type="text">
										</div>
										<label class="control-label col-md-2">Data emissão RG<span
												class="text-danger"> *</span></label>
										<div class="col-md-2">
											<input name="rg_data_emissao" class="form-control text-center data"
												   type="text" placeholder="dd/mm/aaaa">
										</div>
									</div>
									<div class="row form-group">
										<label class="control-label col-md-2 text-nowrap">Órgão emissor RG<span
												class="text-danger"> *</span></label>
										<div class="col-md-2">
											<input name="rg_orgao_emissor" class="form-control" type="text">
										</div>
										<label class="control-label col-md-1">CPF<span
												class="text-danger"> *</span></label>
										<div class="col-md-2" style="width: 160px;">
											<input name="cpf" class="form-control cpf" type="text">
										</div>
										<label class="control-label col-md-1">PIS<span
												class="text-danger"> *</span></label>
										<div class="col-md-2" style="width: 160px;">
											<input name="pis" class="form-control pis" type="text">
										</div>
									</div>
									<div class="row form-group">
										<div class="col-md-10 col-md-offset-1">
											<label><strong>Para situações com dois ou mais colaboradores, cadastre
													os dados de um colaboraor nos campos acima e utilize o campo
													abaixo para cadastrar os dados dos demais
													colaboradores.</strong></label>
											<textarea name="departamento_informacoes"
													  class="form-control" rows="18"></textarea>
										</div>
									</div>
								</div>

								<hr>
								<div class="row">
									<div class="col-sm-3">
										<h5><strong>Benefícios</strong></h5>
										<div class="checkbox">
											<label>
												<input type="checkbox" name="vale_transporte" value="1"
													   class="beneficio"> Vale transporte
											</label>
										</div>
										<div class="checkbox">
											<label>
												<input type="checkbox" name="vale_alimentacao" value="1"
													   class="beneficio"> Vale alimentação
											</label>
										</div>
										<div class="checkbox">
											<label>
												<input type="checkbox" name="vale_refeicao" value="1"
													   class="beneficio"> Vale refeição
											</label>
										</div>
										<!--<div class="checkbox">
											<label>
												<input type="checkbox" name="cesta_basica" value="1"
													   class="beneficio"> Cesta básica
											</label>
										</div>-->
										<div class="checkbox">
											<label>
												<input type="checkbox" name="seguro_vida" value="1" class="beneficio">
												Seguro de vida
											</label>
										</div>
										<div class="checkbox">
											<label>
												<input type="checkbox" name="assistencia_medica" value="1"
													   class="beneficio"> Assistência médica
											</label>
										</div>
										<div class="checkbox">
											<label>
												<input type="checkbox" name="plano_odontologico" value="1"
													   class="beneficio"> Plano odontológico
											</label>
										</div>
										<div class="checkbox">
											<label>
												<input type="checkbox" name="participacao_resultados" value="1"
													   class="beneficio"> Ajuda de custo
											</label>
										</div>
									</div>
									<div class="col-sm-8">
										<h5><strong>Valor dos benefícios (opcional)</strong></h5>
										<div class="row">
											<div class="col-sm-12">
												<div class="row" style="margin-bottom: 15px;">
													<label class="control-label col-md-3">Vale transporte</label>
													<div class="col-lg-3">
														<div class="input-group">
                                                            <span class="input-group-addon"
																  id="basic-addon-vt">R$</span>
															<input name="valor_vale_transporte" type="text"
																   class="form-control valor_beneficio"
																   aria-describedby="basic-addon-vt">
														</div>
													</div>
													<label class="control-label col-md-3">Assistência médica</label>
													<div class="col-lg-3">
														<div class="input-group">
                                                            <span class="input-group-addon"
																  id="basic-addon-am">R$</span>
															<input name="valor_assistencia_medica" type="text"
																   class="form-control valor_beneficio"
																   aria-describedby="basic-addon-am">
														</div>
													</div>
												</div>
												<div class="row" style="margin-bottom: 15px;">
													<label class="control-label col-md-3">Vale alimentação</label>
													<div class="col-lg-3">
														<div class="input-group">
                                                            <span class="input-group-addon"
																  id="basic-addon-va">R$</span>
															<input name="valor_vale_alimentacao" type="text"
																   class="form-control valor_beneficio"
																   aria-describedby="basic-addon-va">
														</div>
													</div>
													<label class="control-label col-md-3">Plano odontológico</label>
													<div class="col-lg-3">
														<div class="input-group">
                                                            <span class="input-group-addon"
																  id="basic-addon-po">R$</span>
															<input name="valor_plano_odontologico" type="text"
																   class="form-control valor_beneficio"
																   aria-describedby="basic-addon-po">
														</div>
													</div>
												</div>
												<div class="row" style="margin-bottom: 15px;">
													<label class="control-label col-md-3">Vale refeição</label>
													<div class="col-lg-3">
														<div class="input-group">
                                                            <span class="input-group-addon"
																  id="basic-addon-vr">R$</span>
															<input name="valor_vale_refeicao" type="text"
																   class="form-control valor_beneficio"
																   aria-describedby="basic-addon-vr">
														</div>
													</div>
													<label class="control-label col-md-3">Ajuda de custo</label>
													<div class="col-lg-3">
														<div class="input-group">
                                                            <span class="input-group-addon"
																  id="basic-addon-ac">R$</span>
															<input name="valor_participacao_resultados" type="text"
																   class="form-control valor_beneficio"
																   aria-describedby="basic-addon-ac">
														</div>
													</div>
												</div>
												<div class="row" style="margin-bottom: 15px;">
													<label class="control-label col-md-3">Seguro de vida</label>
													<div class="col-lg-3">
														<div class="input-group">
                                                            <span class="input-group-addon"
																  id="basic-addon-cb">R$</span>
															<input name="valor_seguro_vida" type="text"
																   class="form-control valor_beneficio"
																   aria-describedby="basic-addon-cb">
														</div>
													</div>
												</div>
												<!--<div class="row" style="margin-bottom: 15px;">
													<label class="control-label col-md-3">Cesta básica</label>
													<div class="col-lg-3">
														<div class="input-group">
                                                            <span class="input-group-addon"
																  id="basic-addon-cb">R$</span>
															<input name="valor_cesta_basica" type="text"
																   class="form-control valor_beneficio"
																   aria-describedby="basic-addon-cb">
														</div>
													</div>
												</div>-->
											</div>
										</div>
									</div>
								</div>
								<hr>

								<div class="row form-group">
									<label class="control-label col-md-2">Local de trabalho <span
											class="text-danger">*</span></label>
									<div class="col-md-9">
										<input name="local_trabalho" class="form-control" type="text">
										<span
											class="text-primary">Ex.: DE-Suzano / 009/2014 ou EMTU - 015/2011</span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Estado <span
											class="text-danger">*</span></label>
									<div class="col-md-2">
										<?= form_dropdown('id_estado', $estados, '', 'class="form-control" onchange="filtrarCidades();"'); ?>
									</div>
									<label class="control-label text-nowrap col-md-1">Município <span
											class="text-danger">*</span></label>
									<div class="col-md-6">
										<select name="id_municipio" class="form-control">
											<option value="">selecione...</option>
										</select>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Descrição município</label>
									<div class="col-md-9">
										<input name="municipio" class="form-control" type="text"
											   placeholder="Digite o nome do município">
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Horário de trabalho (dias da semana e
										horários) <span
											class="text-danger">*</span></label>
									<div class="col-md-9">
                                            <textarea name="horario_trabalho" class="form-control"
													  cols="2"></textarea>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Previsão início <span
											class="text-danger">*</span></label>
									<div class="col-md-2">
										<input name="previsao_inicio" placeholder="dd/mm/aaaa"
											   class="form-control text-center data"
											   type="text">
									</div>
									<label class="control-label col-md-3">Remuneração mensal <span
											class="text-danger">*</span></label>
									<div class="col-md-3">
										<div class="input-group">
											<span class="input-group-addon" id="basic-addon1">R$</span>
											<input name="remuneracao_mensal" class="form-control text-right valor"
												   type="text">
										</div>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Exames necessários</label>
									<div class="col-md-4">
										<label class="checkbox-inline">
											<input type="checkbox" name="exame_clinico" value="1"> Clínico
										</label>
										<label class="checkbox-inline">
											<input type="checkbox" name="audiometria" value="1"> Audiometria
										</label>
										<label class="checkbox-inline">
											<input type="checkbox" name="laudo_cotas" value="1"> Laudo de cotas
										</label>
									</div>
									<div class="col-md-5">
										<button type="button" id="btnBuscarInformacoes" onclick="buscarInformacoes()"
												class="btn btn-info">Buscar informações
										</button>
									</div>
								</div>
								<!--<div class="row form-group">
									<label class="control-label col-md-2">Outros exames</label>
									<div class="col-md-9">
										<input name="exame_outros" class="form-control" type="text">
									</div>
								</div>-->
								<div class="row form-group">
									<label class="control-label col-md-3">Perfil geral</label>
									<div class="col-md-8">
                                            <textarea name="perfil_geral" class="form-control"
													  cols="2"></textarea>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-3">Competências técnicas necessárias</label>
									<div class="col-md-8">
                                            <textarea name="competencias_tecnicas" class="form-control"
													  cols="2"></textarea>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-3">Competências comportamentais
										necessárias</label>
									<div class="col-md-8">
                                            <textarea name="competencias_comportamentais" class="form-control"
													  cols="2"></textarea>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-3">Formação e Escolaridade</label>
									<div class="col-md-8">
                                            <textarea name="atividades_associadas" class="form-control"
													  cols="2"></textarea>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-3">Observações</label>
									<div class="col-md-8">
										<textarea name="observacoes" class="form-control" cols="2"></textarea>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-3">Para uso exclusivo do(a)
										selecionador(a)</label>
									<div class="col-md-8">
                                            <textarea name="observacoes_selecionador" class="form-control"
													  cols="2" <?= $nivel == 6 ? '' : 'disabled'; ?>></textarea>
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="modal_aprovados" role="dialog">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
								aria-hidden="true">&times;</span></button>
						<h3 class="modal-title">Candidatos aprovados</h3>
					</div>
					<div class="modal-body form">
						<table id="table_aprovados" class="table table-striped" style="width: 100%; border-spacing: 0;">
							<thead>
							<tr>
								<th colspan="7" class="text-center">
									<h4><strong>Datas do Processo Seletivo</strong></h4>
								</th>
							</tr>
							<tr>
								<th>Candidatos</th>
								<th>Abertura da vaga</th>
								<th>Aprovação aumento de quadro</th>
								<th>Entrevista seleção</th>
								<th>Entrevista requisitante</th>
								<th>Fechamento</th>
								<th>Admissão</th>
							</tr>
							<tr id="qtde_dias">
								<th colspan="2">Qtde. dias</th>
								<th class="text-center"></th>
								<th class="text-center"></th>
								<th class="text-center"></th>
								<th class="text-center"></th>
								<th class="text-center"></th>
							</tr>
							</thead>
							<tbody>
							</tbody>
						</table>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="modal_email" role="dialog">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
								aria-hidden="true">&times;</span></button>
						<h3 class="modal-title">Ativar contratação</h3>
					</div>
					<div class="modal-body form">
						<form action="#" id="form_email" class="form-horizontal" autocomplete="off">
							<input type="hidden" name="id" value="">
							<input type="hidden" name="aprovados" value="1">
							<div class="row form-group">
								<div class="col-md-10 col-md-offset-1">
									<label>Filtrar destinatário por departamento</label>
									<?= form_dropdown('', ['' => 'Todos'], '', 'id="email_depto" class="form-control" onchange="filtrarEmail()"'); ?>
								</div>
							</div>
							<div class="row form-group">
								<div class="col-md-10 col-md-offset-1">
									<label>Filtrar destinatário por área</label>
									<?= form_dropdown('', ['' => 'Todas'], '', 'id="email_area" class="form-control" onchange="filtrarEmail()"'); ?>
								</div>
							</div>
							<div class="row form-group">
								<div class="col-md-10 col-md-offset-1">
									<label>Filtrar destinatário por setor</label>
									<?= form_dropdown('', ['' => 'Todos'], '', 'id="email_setor" class="form-control" onchange="filtrarEmail()"'); ?>
								</div>
							</div>
							<div class="row form-group">
								<div class="col-md-10 col-md-offset-1">
									<label>E-mail destinatário<span
											class="text-danger"> *</span></label>
									<?= form_dropdown('emails', ['' => 'selecione...'], '', 'class="form-control"'); ?>
								</div>
							</div>
							<div class="row form-group">
								<div class="col-md-10 col-md-offset-1">
									<label>Texto do corpo de e-mail<span
											class="text-danger"> *</span></label>
									<textarea name="mensagem" class="form-control"></textarea>
								</div>
							</div>
							<div class="row form-group">
								<div class="col-md-10 col-md-offset-1">
									<label>Dados dos candidatos aprovados<span
											class="text-danger"> *</span></label>
									<textarea name="dados_candidatos" class="form-control"></textarea>
								</div>
							</div>
						</form>
					</div>
					<div class="modal-footer">
						<button type="button" id="btnEnviarEmail" onclick="enviarEmail();" class="btn btn-warning">
							Enviar e-mail
						</button>
						<button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
					</div>
				</div>
			</div>
		</div>

		<div class="modal fade" id="modal_status" role="dialog">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
								aria-hidden="true">&times;</span></button>
						<h3 class="modal-title">Observações gerais sobre o processo seletivo</h3>
					</div>
					<div class="modal-body form">
						<form action="#" id="form_status" class="form-horizontal" autocomplete="off">
							<input type="hidden" name="id" value="">
							<div class="row form-group">
								<label class="col-sm-4 control-label">Número da requisição:</label>
								<div class="col-md-7">
									<p id="id_requisicao_status" class="form-control-static"></p>
								</div>
							</div>
							<hr>
							<div class="row form-group">
								<div class="col-md-10 col-md-offset-1">
									<label>Observações</label>
									<textarea name="observacoes_gerais" class="form-control" rows="5"></textarea>
								</div>
							</div>
						</form>
					</div>
					<div class="modal-footer">
						<button type="button" id="btnSaveStatus" onclick="saveStatus();" class="btn btn-success">
							Salvar
						</button>
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
					</div>
				</div>
			</div>
		</div>

	</section>
</section>

<?php require_once 'end_js.php'; ?>

<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">

<script>
	$(document).ready(function () {
		document.title = 'CORPORATE RH - LMS - Gerenciar Requisições de Pessoal';
	});
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>
<script src="<?= base_url('assets/js/moment.js') ?>"></script>

<script>

	let save_method;
	let table, table_aprovados;
	const tipo_empresa = <?= $tipo == 'empresa' or $aprovadores ? 'true' : 'false'; ?>;
	const nivel = <?= $nivel == 6 ? 'true' : 'false'; ?>;
	let id_requisicao;
	let status_old = '';

	$(document).ready(function () {

		$('.data').mask('00/00/0000');
		$('.rg').mask('#00.000.000-ZZ', {
			'reverse': true,
			'translation': {
				'#': {
					'pattern': /[0-9]/, 'optional': true
				},
				'Z': {
					'pattern': /[0-9A-Za-z]/, 'optional': true
				}
			}
		});
		$('.cpf').mask('000.000.000-00');
		$('.pis').mask('00.000.000.000');
		$('.numero').mask('00000000000');
		$('.valor').mask('##.###.##0,00', {reverse: true});
		$('.valor_beneficio').mask('##.##0,00', {reverse: true});


		table = $('#table').DataTable({
			'dom': "<'row'<'col-sm-4'l><'#dt_filtro.col-sm-4'><'col-sm-4'f>>" +
				"<'row'<'col-sm-12'tr>>" +
				"<'row'<'col-sm-5'i><'col-sm-7'p>>",
			'processing': true,
			'serverSide': true,
			'iDisplayLength': -1,
			'lengthMenu': [[5, 10, 25, 50, 100, 500, -1], [5, 10, 25, 50, 100, 500, 'Todos']],
			'order': [[0, 'desc']],
			'language': {
				'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
			},
			'ajax': {
				'url': '<?= site_url('requisicao_pessoal/ajax_list') ?>',
				'type': 'POST',
				'data': function (d) {
					d.status = $('#status').val();
					d.estagio = $('#estagio').val();
					d.municipio = $('#municipio').val();
					d.depto = $('#depto').val();
					d.cargo = $('#cargo').val();
					d.data_inicio = $('#data_inicio').val();
					d.data_termino = $('#data_termino').val();

					return d;
				},
				'dataSrc': function (json) {
					if (json.draw === 1) {
						if (tipo_empresa) {
							$("#dt_filtro").html('<br>Mostrar:&ensp;<label class="checkbox-inline">' +
								'<input type="checkbox" onchange="toggleVis(8)"> Estágio' +
								'</label>' +
								'<label class="checkbox-inline">' +
								'<input type="checkbox" onchange="toggleVis(9)"> Selecionador(a)' +
								'</label>' +
								'<label class="checkbox-inline">' +
								'<input type="checkbox" onchange="toggleVis(1)"> Abertura' +
								'</label>' +
								'<label class="checkbox-inline">' +
								'<input type="checkbox" onchange="toggleVis(5)"> Cancelamento' +
								'</label>' +
								'<label class="checkbox-inline">' +
								'<input type="checkbox" onchange="toggleVis(15)"> Cargo/função' +
								'</label>' +
								'<label class="checkbox-inline">' +
								'<input type="checkbox" onchange="toggleVis(14)"> Previsão início' +
								'</label>' +
								'<label class="checkbox-inline">' +
								'<input type="checkbox" onchange="toggleVis(6)"> Justificativa contratação' +
								'</label>' +
								'<label class="checkbox-inline">' +
								'<input type="checkbox" onchange="toggleVis(16)"> Município' +
								'</label>');
						} else {
							$("#dt_filtro").html('<br>Mostrar:&ensp;<label class="checkbox-inline">' +
								'<input type="checkbox" onchange="toggleVis(8)"> Estágio' +
								'</label>' +
								'<label class="checkbox-inline">' +
								'<input type="checkbox" onchange="toggleVis(9)"> Selecionador(a)' +
								'</label>' +
								'<label class="checkbox-inline">' +
								'<input type="checkbox" onchange="toggleVis(1)"> Abertura' +
								'</label>' +
								'<label class="checkbox-inline">' +
								'<input type="checkbox" onchange="toggleVis(5)"> Cancelamento' +
								'</label>' +
								'<label class="checkbox-inline">' +
								'<input type="checkbox" onchange="toggleVis(14)"> Previsão início' +
								'</label>' +
								'<label class="checkbox-inline">' +
								'<input type="checkbox" onchange="toggleVis(6)"> Justificativa contratação' +
								'</label>' +
								'<label class="checkbox-inline">' +
								'<input type="checkbox" onchange="toggleVis(16)"> Município' +
								'</label>');
						}
					}
					return json.data;
				}
			},
			'columnDefs': [
				{
					'visible': false,
					'targets': tipo_empresa ? [1, 5, 6, 8, 9, 11, 13, 14, 15, 16, 17, 18] : [1, 5, 6, 7, 8, 9, 13, 14, 15]
				},
				{
					'createdCell': function (td, cellData, rowData, row, col) {
						// if ((rowData[7] === 'Aguardando aprovação' || rowData[7] === 'Pendências na RP') && rowData[20] === 'A' && rowData[21] === null) {
						if ((rowData[7] === 'Aguardando aprovação' || rowData[7] === 'Pendências na RP') && rowData[20] === 'A') {
							$(td).css({'background-color': '#f00', 'color': '#fff'});
						}
					},
					'searchable': false,
					'targets': [7]
				},
				{
					'visible': (nivel !== true),
					'targets': [17, 18]
				},
				/*{
					'createdCell': function (td, cellData, rowData, row, col) {
						if (rowData[col] === null) {
							$(td).css('background-color', '#ff0');
						}
					},
					'targets': [8]
				},*/
				{
					'width': '20%',
					'targets': [8, 14]
				},
				{
					'width': '30%',
					'targets': [8, 12]
				},
				{
					'searchable': true,
					'targets': [6, 8, 13, 14, 15, 16, 17, 18, 19]
				},
				{
					'className': 'text-nowrap',
					'targets': [-1],
					'orderable': false
				}
			]
		});

		table_aprovados = $('#table_aprovados').DataTable({
			'ordering': false,
			'searching': false,
			'paging': false,
			'language': {
				'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
			},
			'ajax': {
				'url': '<?= site_url('requisicao_pessoal/ajax_list_aprovados') ?>',
				'type': 'POST',
				'data': function (d) {
					d.id = id_requisicao;
					return d;
				},
				'dataSrc': function (json) {
					$.each(json.total_dias, function (index, value) {
						$(table_aprovados.columns(index + 2).header(2)).html(value);
					});

					return json.data;
				}
			},
			'columnDefs': [
				{
					'width': '100%',
					'targets': [0]
				},
				{
					'className': 'text-center',
					'targets': [1, 2, 3, 4, 5]
				}
			]
		});

		if (<?= ($id_depto === '7' or $depto === 'Gestão de Pessoas') ? 'false' : 'true'; ?>) {
			$('#form .gestao_pessoas').prop('readonly', true);
			$('#informar_pendencia').prop('disabled', true).removeAttr('onclick');
		}

	});


	$('[name="tipo_vaga"]').on('change', function () {
		if (this.value === 'I') {
			$('[name="requisitante_externo"], [name="cargo_externo"], [name="funcao_externa"]').val('');
			$('#externo, #cargo_externo, #funcao_externa').hide();
			$('#interno, #cargo_interno, #funcao_interna, .cargo_funcao_alternativo').show();
			// $('.estrutura, [name="justificativa_contratacao"]').prop('disabled', false);
		} else if (this.value === 'E') {
			$('[name="requisitante_interno"], [name="cargo_interno"], [name="funcao_interna"]').val('');
			// $('[name="requisitante_interno"], [name="cargo_interno"], [name="funcao_interna"], [name="cargo_funcao_alternativo"]').val('');
			$('#interno, #cargo_interno, #funcao_interna, .cargo_funcao_alternativo').hide();
			$('#externo, #cargo_externo, #funcao_externa').show();
			// $('.estrutura, [name="justificativa_contratacao"]').val('').prop('disabled', true);
		}
	});


	$('#form [name="data_abertura"], #form [name="data_fechamento"], #form [name="data_cancelamento"]').on('change', function () {
		const data_abertura = moment($('[name="data_abertura"]').val(), 'DD/MM/YYYY');
		const data_fechamento = moment($('[name="data_fechamento"]').val(), 'DD/MM/YYYY');
		const data_cancelamento = moment($('[name="data_cancelamento"]').val(), 'DD/MM/YYYY');
		const data_final = data_cancelamento.isValid() ? data_cancelamento : data_fechamento;

		$('#dias_ativos').val(data_final.isValid() ? data_final.diff(data_abertura, 'days') : '');
		if (this.name === 'data_abertura') {
			$('#previsao_inicio').val(data_abertura.add(15, 'days').format('DD/MM/YYYY'));
		}
	});


	$('[name="status"]').on('change', function () {
		switch (this.value) {
			case 'F':
				// $('[name="data_fechamento"]').val(moment().format('DD/MM/YYYY')).prop('readonly', false);
				break;
			case 'A':
				break;
			case 'S':
				break;
			case 'C':
				break;
			case 'R':
				break;
			default:
		}

		if (this.value !== 'F') {
			$('[name="data_fechamento"], #dias_ate_fechamento').val('');
		}

		$('#centros_custo').on('change', function () {
			$('#centro_custo').val(this.value);
		})

		$('#form [name="data_processo_seletivo"]').prop('readonly', false);
		// $('#form [name="data_fechamento"]').prop('disabled', this.value !== 'F');
		// $('#form input[name="data_suspensao"], #form input[name="data_cancelamento"]').prop('disabled', true);
		if (this.value === 'F') {
			if ('<?= $id_depto ?>' === '7' || '<?= $depto ?>' === 'Gestão de Pessoas' || '<?= $tipo ?>' === 'empresa') {
				if ($('[name="data_fechamento"]').val().length === 0 && status_old === 'A') {
					$('[name="data_fechamento"]').val(moment().format('DD/MM/YYYY'));
				}
			}
			$('#form input[name="data_fechamento"]').prop('readonly', false);
			$('[name="estagio"]').val('12');
			$('#form input[name="data_solicitacao_exame"]').prop('readonly', false);
		} else if (this.value === 'A') {
			'data_processo_seletivo'
			if (<?= ($id_depto === '7' or $depto === 'Gestão de Pessoas') ? 'true' : 'false'; ?>) {
				// $('#form [name="data_processo_seletivo"]').prop('readonly', true);
			}
			$('#btnAprovarContratacao, #btnAprovarContratacao2').hide();
			// $('[name="aprovado_por"], [name="data_aprovacao"]').prop('disabled', true);
		} else if (this.value === 'S') {
			if ($('[name="data_suspensao"]').val().length === 0) {
				$('[name="data_suspensao"]').val(moment().format('DD/MM/YYYY'));
			}
			$('#form input[name="data_suspensao"]').prop({'disabled': false, 'readonly': false});
		} else if (this.value === 'C') {
			if ($('[name="data_cancelamento"]').val().length === 0) {
				$('[name="data_cancelamento"]').val(moment().format('DD/MM/YYYY'));
			}
			$('#form input[name="data_cancelamento"]').prop({'disabled': false, 'readonly': false});
		} else if (this.value === 'R') {
			if (<?= ($id_depto === '7' or $depto === 'Gestão de Pessoas') ? 'true' : 'false'; ?>) {
				$('#informar_pendencia').prop('disabled', false);
			}
		} else {
			if (<?= ($id_depto === '7' or $depto === 'Gestão de Pessoas') ? 'true' : 'false'; ?>) {
				// $('#form [name="data_processo_seletivo"]').prop('readonly', false);
				$('#informar_pendencia').prop('disabled', true);
			}
			$('#btnAprovarContratacao, #btnAprovarContratacao2').show().prop('disabled', this.value !== 'G');
			// $('[name="aprovado_por"], [name="data_aprovacao"]').prop('disabled', false);
		}
		status_old = this.value;
		$('#form [name="data_abertura"]').trigger('change');
	});

	$('[name="estagio"]').on('change', function () {
		let field = '';
		switch (this.value) {
			case '2':
				field = 'data_processo_seletivo';
				break;
			case '3':
				field = 'data_inicio_triagem';
				break;
			case '4':
				field = 'data_entrevistas_candidatos';
				break;
			case '5':
				field = 'data_envio_parecer_gestor';
				break;
			case '6':
				field = 'data_entrevista_gestor';
				break;
			case '7':
				field = 'data_parecer_final_gestor';
				break;
			case '8':
				field = 'data_aprovacao_candidato';
				break;
			case '9':
				field = 'data_envio_docs_exame_medico';
				break;
			case '10':
				field = 'data_contratacao_admisssao';
				break;
		}
		// $('#form input[name="data_processo_seletivo"]').prop('readonly', true);
		// $('#form input[name="data_inicio_triagem"]').prop('readonly', true);
		// $('#form input[name="data_entrevistas_candidatos"]').prop('readonly', true);
		// $('#form input[name="data_envio_parecer_gestor"]').prop('readonly', true);
		// $('#form input[name="data_entrevista_gestor"]').prop('readonly', true);
		// $('#form input[name="data_parecer_final_gestor"]').prop('readonly', true);
		// $('#form input[name="data_aprovacao_candidato"]').prop('readonly', true);
		// $('#form input[name="data_envio_docs_exame_medico"]').prop('readonly', true);
		// $('#form input[name="data_contratacao_admisssao"]').prop('readonly', true);
		if (field !== '' && $('#form input[name="' + field + '"]').val() === '') {
			$('[name="' + field + '"]').val(moment().format('DD/MM/YYYY')).trigger('change');
			// $('#form input[name="' + field + '"]').prop('readonly', false);
		}
	});

	$('.datas_estagio').on('change', function () {
		const data_abertura = moment($('#form input[name="data_abertura"]').val(), 'DD/MM/YYYY');
		let dias = [];
		if (this.name === 'data_abertura') {
			$('.datas_estagio').slice(1).each(function (i, e) {
				dias.push(e.name);
			});
		} else {
			dias.push(this.name);
		}
		dias.forEach(function (input_name) {
			const data = $('#form input[name="' + input_name + '"]').val();
			if (data === '') {
				return;
			}
			const input_data = moment(data, 'DD/MM/YYYY');
			const input_dias = input_name.replace('data', 'dias_ate');
			$('#' + input_dias).val(input_data.diff(data_abertura, 'days'));
		});
	});

	$('.estrutura').on('change', function () {
		atualizarEstrutura();
		if (this.id === 'depto') {
			if (this.value === '5' && $('#possui_indicacao').is(':checked')) { // Cuidadores e Possui indicação
				$('#dados_cuidadores').show();

			} else {
				// if (this.value === '7') {
				//     $('.gestao_pessoas').show();
				// } else {
				//     $('.gestao_pessoas').hide();
				// }
				$('#dados_cuidadores').hide();
				$('#dados_cuidadores input').val('');
			}
		}
	});


	$('[name="id_cargo"]').on('change', function () {
		atualizarFuncao();
	});

	$('[name="id_funcao"]').on('change', function () {
		buscarInformacoes();
	});


	$('[name="justificativa_contratacao"]').on('change', function () {
		if (this.value === 'S') {
			$('#substituto').show();
			$('#substituto').parent('label').css('font-weight', 'bold').addClass('text-danger');
			$('[name="colaborador_substituto"]').prop('disabled', false);
		} else {
			$('[name="colaborador_substituto"]').prop('disabled', true);
			$('#substituto').parent('label').css('font-weight', 'normal').removeClass('text-danger');
			$('#substituto').hide();
		}
		// if (save_method === 'add' && $('[name="status"]').val() === 'G') {
		//     $('[name="status"]').val('A');
		// }
		if (this.value === 'A') {
			$('#aprovado_por').show();
			$('#aprovado_por').parent('label').css('font-weight', 'bold').addClass('text-danger');
			$('[name="aprovado_por"], [name="data_aprovacao"]').prop('disabled', false);
			$('[name="aprovado_por"]').prop('disabled', false);
			const aprovadores = Array.from(document.querySelector('[name="aprovado_por"]').options).map(option => option.value).filter(value => value.length > 0);
			//if (($('[name="aprovado_por"]').val() === '<?php //= $idUsuario; ?>//' || '<?php //= $idUsuario; ?>//' === '') && $('[name="data_aprovacao"]').val() === '') {
			if (aprovadores.includes('<?= $this->session->userdata('id') ?>')) {
				$('#btnAprovarContratacao, #btnAprovarContratacao2').show().prop('disabled', false);
				$('[name="data_aprovacao"]').prop('disabled', false);
			} else {
				$('#btnAprovarContratacao, #btnAprovarContratacao2').hide();
				$('[name="data_aprovacao"]').prop('disabled', true);
			}
			if (save_method === 'add') {
				$('[name="status"]').val('G');
			}
		} else {
			$('#aprovado_por').parent('label').css('font-weight', 'normal').removeClass('text-danger');
			$('#aprovado_por').hide();
			if (save_method === 'add') {
				$('[name="status"]').val('A');
			}
			$('[name="aprovado_por"], [name="data_aprovacao"]').prop('disabled', true);
			$('[name="aprovado_por"]').prop('disabled', true);
			$('#btnAprovarContratacao, #btnAprovarContratacao2').hide();
		}
	});


	$('#possui_indicacao').on('change', function () {
		if (this.checked) {
			$('.possui_indicacao').prop('disabled', false);
			$('.label_indicacao').show();

			if ($('#id_depto').val() === '5') { // Cuidadores e Possui indicação
				$('#dados_cuidadores').show();
			} else {
				$('#dados_cuidadores').hide();
				$('#dados_cuidadores input').val('');
			}
		} else {
			$('.possui_indicacao').prop('disabled', true);
			$('.label_indicacao').hide();

			$('#dados_cuidadores').hide();
			$('#dados_cuidadores input').val('');
		}
	});


	$('.beneficio').on('change', function () {
		habilitarValorBeneficio(this);
	});


	$('.filtro').on('change', function () {
		reloadTable();
	});


	$('#limpa_filtro').on('click', function () {
		$('.filtro').val('');
		reloadTable();
	});


	function toggleVis(e) {
		var column = table.column(e);
		column.visible(!column.visible());
	}


	function habilitarValorBeneficio(elem) {
		$('#form [name="valor_' + elem.name + '"]').prop('disabled', elem.checked === false);
	}


	function aprovarContratacao() {
		$('[name="status"]').val('A');
		$('[name="data_aprovacao"]').val(moment().format('DD/MM/YYYY'));
		if (confirm('Deseja aprovar a requisição?')) {
			save();
		}
	}


	function atualizarEstrutura() {
		$.ajax({
			'url': '<?= site_url('requisicao_pessoal/atualizar_estrutura') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': $('.estrutura, [name="tipo_vaga"], [name="requisitante_interno"], [name="requisitante_externo"]').serialize(),
			'success': function (json) {
				$('#id_depto').html($(json.depto).html());
				$('#id_area').html($(json.area).html());
				$('#id_setor').html($(json.setor).html());
				$('[name="requisitante_interno"]').html($(json.requisitante_interno).html());
				$('[name="requisitante_externo"]').html($(json.requisitante_externo).html());
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});
	}


	function atualizarFuncao() {
		$.ajax({
			'url': '<?= site_url('requisicao_pessoal/atualizar_funcao') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': $('[name="id_cargo"], [name="id_funcao"]').serialize(),
			'success': function (json) {
				$('[name="id_funcao"]').html($(json.funcao).html());
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});
	}


	function atualizarMunicipio() {
		$.ajax({
			'url': '<?= site_url('requisicao_pessoal/atualizar_municipio') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {
				'municipio': $('#municipio').val()
			},
			'success': function (json) {
				$('#municipio').html($(json.municipios).html());
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});
	}


	function filtrarCidades() {
		$.ajax({
			'url': '<?= site_url('requisicao_pessoal/filtrar_cidades') ?>',
			'type': 'GET',
			'dataType': 'json',
			'data': {
				'id_estado': $('#form [name="id_estado"]').val()
			},
			'success': function (json) {
				$('#form [name="id_municipio"]').html($(json.municipios).html());
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});
	}


	function addRequisicao() {
		save_method = 'add';
		status_old = '';
		$('#form')[0].reset();
		$('#form input[type="hidden"]').val('');
		$('.form-group').removeClass('has-error');
		$('.help-block').empty();
		$('[name="tipo_vaga"] option[value="E"]').hide();

		$.ajax({
			'url': '<?= site_url('requisicao_pessoal/ajax_next_id') ?>',
			'type': 'POST',
			'dataType': 'json',
			'success': function (json) {
				$('[name="id"]').val(json.id);
				$('[name="data_abertura"]').val(json.data_abertura);
				$('[name="previsao_inicio"]').val(moment(json.data_abertura, 'DD/MM/YYYY').add(15, 'days').format('DD/MM/YYYY'));
				$('[name="departamento_informacoes"]').val(json.departamento_informacoes);

				$('#externo, #cargo_externo, #funcao_externa').hide();
				$('#interno, #cargo_interno, #funcao_interna, .cargo_funcao_alternativo').show();
				$('[name="status"]').prop('disabled', <?= ($tipo == 'empresa' or $selecionador) ? 'false' : 'false' ?>);
				$('[name="data_processo_seletivo"]').prop('disabled', true);
				$('[name="selecionador"], [name="selecionador_2"], [name="spa"]').prop('disabled', true);
				$('.estrutura').prop('disabled', false);
				$('.beneficio').trigger('change');
				$('#dados_cuidadores').hide();
				$('#dados_cuidadores input').val('');
				$('[name="selecionador"]').html($(json.selecionador).html());
				$('[name="selecionador_2"]').html($(json.selecionador_2).html());
				$('[name="aprovado_por"]').html($(json.aprovado_por).html());
				$('[name="id_municipio"]').html($(json.municipios).html());
				$('#btnAprovarContratacao, #btnAprovarContratacao2').hide();
				$('.estrutura, [name="requisitante_interno"], [name="requisitante_externo"], [name="id_cargo"], [name="id_funcao"], [name="id_estado"]').val('');
				$('.estrutura, [name="justificativa_contratacao"], #possui_indicacao').trigger('change');

				atualizarEstrutura();
				atualizarFuncao();
				$('#modal_form').modal('show');
				$('.modal-title').text('Adicionar requisição de pessoal');
				$('.combo_nivel1').hide();

			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});
	}


	function editRequisicao(id) {
		save_method = 'update';
		$('#form')[0].reset();
		$('#form input[type="hidden"]').val('');
		$('.form-group').removeClass('has-error');
		$('.help-block').empty();

		$('[name="tipo_vaga"] option[value="E"]').show();

		$.ajax({
			'url': '<?= site_url('requisicao_pessoal/ajax_edit') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {'id': id},
			'success': function (json) {
				const input = json.input;
				const data = json.data;

				$('[name="selecionador"], [name="selecionador_2"], [name="spa"]').prop('disabled', false);
				$.each(data, function (key, value) {
					if ($('#form [name="' + key + '"]').is(':checkbox') === false) {
						$('#form [name="' + key + '"]').val(value);
					} else {
						$('#form [name="' + key + '"]').prop('checked', value === '1');
					}
				});

				$('#id_depto').html($(input.depto).html()).trigger('change');
				$('#id_area').html($(input.area).html());
				$('#id_setor').html($(input.setor).html());
				$('[name="id_funcao"]').html($(input.funcao).html());
				$('[name="selecionador"]').html($(input.selecionador).html());
				$('[name="selecionador_2"]').html($(input.selecionador_2).html());
				$('[name="id_municipio"]').html($(input.municipios).html());
				$('[name="requisitante_interno"]').html($(input.requisitante_interno).html());
				$('[name="requisitante_externo"]').html($(input.requisitante_externo).html());
				$('[name="requisitante_interno"]').val(data.requisitante_interno);
				$('[name="requisitante_externo"]').val(data.requisitante_externo);
				$('[name="id_estado"]').val(data.id_estado);
				// $('[name="data_processo_seletivo"]').prop('readonly', data.estagio !== '2');
				// $('[name="data_inicio_triagem"]').prop('readonly', data.estagio !== '3');
				// $('[name="data_entrevistas_candidatos"]').prop('readonly', data.estagio !== '4');
				// $('[name="data_envio_parecer_gestor"]').prop('readonly', data.estagio !== '5');
				// $('[name="data_entrevista_gestor"]').prop('readonly', data.estagio !== '6');
				// $('[name="data_parecer_final_gestor"]').prop('readonly', data.estagio !== '7');
				// $('[name="data_aprovacao_candidato"]').prop('readonly', data.estagio !== '8');
				// $('[name="data_envio_docs_exame_medico"]').prop('readonly', data.estagio !== '9');
				// $('[name="data_contratacao_admisssao"]').prop('readonly', data.estagio !== '10');
				status_old = $('[name="status"]').val();
				$('[name="status"]').trigger('change').prop('readonly', input.status_desabilitado);
				// if (data.tipo_vaga === 'I') {
				// } else if (data.tipo_vaga === 'E') {
				// }
				$('[name="aprovado_por"]').html($(input.aprovado_por).html());
				$('.beneficio').trigger('change');

				$('.estrutura, [name="justificativa_contratacao"], #possui_indicacao').trigger('change');

				if (data.status === 'G' && data.justificativa_contratacao === 'A') {
					if ((data.aprovado_por === '<?= $idUsuario; ?>' || '<?= $idUsuario; ?>' === '') && (data.data_aprovacao === '' || data.data_aprovacao === null)) {
						$('#btnAprovarContratacao, #btnAprovarContratacao2').show().prop('disabled', false);
					} else {
						$('#btnAprovarContratacao, #btnAprovarContratacao2').show();
					}
				} else {
					$('#btnAprovarContratacao, #btnAprovarContratacao2').hide();
				}

				if (data.tipo_vaga === 'I') {
					$('#externo, #cargo_externo, #funcao_externa').hide();
					$('#interno, #cargo_interno, #funcao_interna, .cargo_funcao_alternativo').show();
					// $('.estrutura').prop('disabled', false);
				} else if (data.tipo_vaga === 'E') {
					$('#interno, #cargo_interno, #funcao_interna, .cargo_funcao_alternativo').hide();
					$('#externo, #cargo_externo, #funcao_externa').show();
					// $('.estrutura').val('').prop('disabled', true);
				}

				$('#modal_form').modal('show');
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});
	}


	function buscarInformacoes() {
		$.ajax({
			'url': '<?= site_url('requisicao_pessoal/ajax_informacoes') ?>',
			'type': 'GET',
			'dataType': 'json',
			'data': {
				'id_cargo': $('#form [name="id_cargo"]').val(),
				'id_funcao': $('#form [name="id_funcao"]').val()
			},
			'success': function (json) {
				if (json.erro) {
					alert(json.erro);
					return false;
				}

				$('#form [name="perfil_geral"]').val(json.sumario);
				$('#form [name="competencias_tecnicas"]').val(json.competencias_tecnicas);
				$('#form [name="competencias_comportamentais"]').val(json.competencias_comportamentais);
				$('#form [name="atividades_associadas"]').val(json.formacao_experiencia);
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});
	}


	function editStatus(id) {
		$.ajax({
			'url': '<?= site_url('requisicao_pessoal/ajax_edit_status') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {'id': id},
			'success': function (json) {
				if (json.erro) {
					alert(json.erro);
					return false;
				}

				$('#form_status [name="id"]').val(json.id);
				$('#id_requisicao_status').text(json.id);
				$('#form_status [name="observacoes_gerais"]').val(json.observacoes_gerais);

				$('#modal_status').modal('show');
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});
	}


	function mostrarAprovados(id) {
		id_requisicao = id;
		table_aprovados.ajax.reload(function () {
			$('#modal_aprovados').modal('show')
		});
	}


	function editEmail(id) {
		$('#form')[0].reset();
		$.ajax({
			'url': '<?= site_url('requisicao_pessoal/ativar_contratacao') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {'id': id},
			'success': function (json) {
				$('#email_depto').html($(json.depto).html());
				$('#email_area').html($(json.area).html());
				$('#email_setor').html($(json.area).html());
				$('#form_email [name="emails"]').html($(json.emails).html());
				$('#form_email [name="id"]').val(id);
				$('#form_email [name="mensagem"]').val(json.mensagem);
				$('#form_email [name="dados_candidatos"]').val(json.dados);

				$('#modal_email').modal('show');
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});
	}


	function filtrarEmail() {
		$.ajax({
			'url': '<?= site_url('requisicao_pessoal/filtrar_email_contratacao') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {
				'depto': $('#email_depto').val(),
				'area': $('#email_area').val(),
				'setor': $('#email_setor').val(),
				'email': $('#form_email [name="emails"]').val()
			},
			'success': function (json) {
				$('#email_area').html($(json.area).html());
				$('#email_setor').html($(json.setor).html());
				$('#form_email [name="emails"]').html($(json.emails).html());
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error get data from ajax');
			}
		});
	}


	function reloadTable() {
		table.ajax.reload(null, false);
	}


	function save() {
		let url;
		if (save_method === 'add') {
			url = '<?= site_url('requisicao_pessoal/ajax_add') ?>';
		} else {
			url = '<?= site_url('requisicao_pessoal/ajax_update') ?>';
		}

		$.ajax({
			'url': url,
			'type': 'POST',
			'data': $('#form').serialize(),
			'dataType': 'json',
			'beforeSend': function () {
				$('#btnSave').text('Salvando...').attr('disabled', true);
			},
			'success': function (json) {
				if (json.status) {
					$('#modal_form').modal('hide');
					// alert('Remetente: ' + json.emails.remetente + '\nDestinatário: ' + json.emails.destinatario);
					atualizarMunicipio();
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


	function saveStatus() {
		$.ajax({
			'url': '<?= site_url('requisicao_pessoal/salvar_status') ?>',
			'type': 'POST',
			'data': $('#form_status').serialize(),
			'dataType': 'json',
			'beforeSend': function () {
				$('#btnSaveStatus').text('Salvando...').attr('disabled', true);
			},
			'success': function (json) {
				if (json.status) {
					$('#modal_status').modal('hide');
					reloadTable();
				} else if (json.erro) {
					alert(json.erro);
				}
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error adding / update data');
			},
			'complete': function () {
				$('#btnSaveStatus').text('Salvar').attr('disabled', false);
			}
		});
	}


	function enviarEmail() {
		$.ajax({
			'url': '<?= site_url('requisicao_pessoal/enviar_email') ?>',
			'type': 'POST',
			'data': $('#form_email').serialize(),
			'dataType': 'json',
			'beforeSend': function () {
				$('#btnEnviarEmail').text('Enviando e-mail...').attr('disabled', true);
			},
			'success': function (json) {
				// if (json.status) {
				//     $('#modal_email').modal('hide');
				// }
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error adding / update data');
			},
			'complete': function () {
				$('#btnEnviarEmail').text('Enviar e-mail').attr('disabled', false);
			}
		});
	}


	function deleteRequisicao(id) {
		if (confirm('Deseja remover?')) {
			$.ajax({
				'url': '<?= site_url('requisicao_pessoal/ajax_delete') ?>',
				'type': 'POST',
				'dataType': 'json',
				'data': {'id': id},
				'success': function (json) {
					$('#modal_form').modal('hide');
					reloadTable();
				},
				'error': function (jqXHR, textStatus, errorThrown) {
					alert('Error deleting data');
				}
			});
		}
	}


	function informarPendenciaRequisicao() {
		$.ajax({
			'url': '<?= site_url('requisicao_pessoal/informar_pendencia') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {
				'id': $('#form [name="id"]').val(),
				'requisitante_interno': $('#form [name="requisitante_interno"]').val(),
				'descricao_pendencias': $('#form [name="descricao_pendencias"]').val()
			},
			'beforeSend': function () {
				$('#informar_pendencia').text('Informando pendência ao requisitante...').prop('disabled', true);
			},
			'success': function (json) {
				if (json.erro) {
					alert(json.erro);
				} else if (json.status) {
					alert('E-mail enviado com sucesso.');
				}
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error deleting data');
			},
			'complete': function () {
				$('#informar_pendencia').text('Informar requisitante sobre pendência').prop('disabled', false);
			}
		});
	}


	function publicarVagaConfidencial(id) {
		if (confirm('Esta vaga é confidencial. Deseja publicá-la mesmo assim?')) {
			publicarVaga(id);
		}
	}


	function publicarVaga(id) {
		$.ajax({
			'url': '<?= site_url('requisicao_pessoal/publicar_vaga') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {'id': id},
			'success': function (json) {
				if (json.status) {
					alert('Vaga publicada com sucesso.');
				}
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Error update data');
			}
		});
	}


	function relatorioConsolidado() {
		let q = [];

		q.push("status=" + $('#status').val());
		q.push("data_inicio=" + $('#data_inicio').val());
		q.push("data_termino=" + $('#data_termino').val());

		window.open('<?= site_url('requisicao_pessoal_consolidados/relatorio') ?>/q?' + q.join('&'), '_blank');
	}

	function relatorioSlas() {
		let search = '';
		let q = [];
		const status = $('#status').val();
		const data_inicio = $('#data_inicio').val();
		const data_termino = $('#data_termino').val();
		const depto = $('#depto').val();
		if (status.length > 0) {
			q.push("status=" + status);
		}
		if (data_inicio.length > 0) {
			q.push("data_inicio=" + data_inicio);
		}
		if (data_termino.length > 0) {
			q.push("data_termino=" + data_termino);
		}
		if (depto.length > 0) {
			q.push("departamento=" + depto);
		}
		if (q.length > 0) {
			search = '?' + q.join('&');
		}
		window.open('<?= site_url('requisicao_pessoal/relatorio_slas') ?>' + search, '_blank');
	}


	function exportarPdf() {
		window.open('<?= site_url('requisicao_pessoal/exportar_pdf') ?>/q?' + prepararDadosParaExportacao(), '_blank');
	}


	function exportarXlsx() {
		window.open('<?= site_url('requisicao_pessoal/exportar_xlsx') ?>/q?' + prepararDadosParaExportacao(), '_blank');
	}


	function prepararDadosParaExportacao() {
		let q = [];
		q.push("status=" + $('#status').val());
		q.push("estagio=" + $('#estagio').val());
		q.push("municipio=" + $('#municipio').val());
		q.push("depto=" + $('#depto').val());
		q.push("cargo=" + $('#cargo').val());
		q.push("data_inicio=" + $('#data_inicio').val());
		q.push("data_termino=" + $('#data_termino').val());
		return q.join('&');
	}

</script>

<?php require_once 'end_html.php'; ?>
