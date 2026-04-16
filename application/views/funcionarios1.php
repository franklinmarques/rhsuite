<?php require_once 'header.php'; ?>

<style>
	.dataTables_filter input {
		width: 300px !important;
	}
</style>

<!--main content start-->
<section id="main-content">
	<section class="wrapper">

		<!-- page start-->
		<div class="row">
			<div class="col-md-12">
				<div id="alert"></div>
				<section class="panel">
					<header class="panel-heading">
						<i class="fa fa-search"></i> Gerenciar colaboradores CLT
					</header>
					<div class="panel-body">
						<form class="form-horizontal" id="busca-funcionarios" autocomplete="off">
							<div class="form-group">
								<div class="row">
									<div class="col-sm-6 col-sm-offset-2 controls">
										<p><label class="control-label"></label></p>
										<input type="text" name="busca"
										       placeholder="Buscar nome, e-mail, matrícula, código PJ ou município..."
										       class="form-control input-sm"/>
									</div>
									<div class="col-sm-2">
										<p><label></label></p>
										<div class="btn-group" role="group" aria-label="...">
											<button type="submit" class="btn btn-sm btn-primary"><i
													class="glyphicon glyphicon-search"></i></button>
											<button type="reset" class="btn btn-sm btn-default">Limpar filtros</button>
										</div>
									</div>
									<div class="col-sm-2">
										<p><label></label></p>
										<div class="btn-group">
											<button type="button" class="btn btn-info brn-sm dropdown-toggle"
											        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
												<i class="glyphicon glyphicon-download-alt"></i> Exportar <span
													class="caret"></span>
											</button>
											<ul class="dropdown-menu dropdown-menu-right">
												<li><a id="pdf" href="<?= site_url('funcionario/pdf') ?>"
												       target="_blank">Exportar PDF</a></li>
												<li><a role="button" data-toggle="modal"
												       data-target="#modal_export_xlsx">Exportar arquivo Excel</a></li>
											</ul>
										</div>
									</div>
								</div>
								<hr>
								<div class="row">
									<div class="col-md-3 col-lg-2">
										<label class="control-label">Filtrar status PDI</label>
										<select name="pdi" class="form-control input-sm filtro">
											<option value="">Todos</option>
											<option value="N">Não iniciados</option>
											<option value="A">Atrasados</option>
											<option value="E">Em andamento</option>
											<option value="C">Completos</option>
											<option value="X">Cancelados</option>
										</select>
									</div>
									<div class="col-md-3">
										<label class="control-label">Filtrar por departamento</label>
										<?= form_dropdown('depto', $depto, '', 'class="form-control input-sm filtro"') ?>
									</div>
									<div class="col-md-3">
										<label class="control-label">Filtrar por área</label>
										<?= form_dropdown('area', $area, '', 'class="form-control input-sm filtro"') ?>
									</div>
									<div class="col-md-3">
										<label class="control-label">Filtrar por setor</label>
										<?= form_dropdown('setor', $setor, '', 'class="form-control input-sm filtro"') ?>
									</div>
								</div>
								<div class="row">
									<div class="col-md-9 col-lg-9">
										<div class="row">
											<div class="col-md-4">
												<label class="control-label">Filtrar por cargo</label>
												<?= form_dropdown('cargo', $cargo, '', 'class="form-control input-sm filtro"') ?>
											</div>
											<div class="col-md-4">
												<label class="control-label">Filtrar por função</label>
												<?= form_dropdown('funcao', $funcao, '', 'class="form-control input-sm filtro"') ?>
											</div>
											<div class="col-md-4 col-lg-4">
												<label class="control-label">Filtrar tipo vínculo</label>
												<select name="tipo_vinculo" class="form-control input-sm filtro">
													<option value="">Todos</option>
													<option value="1">CLT</option>
													<option value="2">MEI</option>
													<option value="7">MEI - Esporádico</option>
													<option value="3">PJ</option>
													<option value="4">Autônomo</option>
													<option value="5">ME</option>
													<option value="6">LTDA</option>
													<option value="8">Temporário</option>
													<option value="9">Cliente</option>
												</select>
											</div>
										</div>
										<div class="row">
											<div class="col-md-4">
												<label class="control-label">Filtrar por matrícula</label>
												<?= form_dropdown('matricula', $matricula, '', 'class="form-control input-sm filtro"') ?>
											</div>
											<div class="col-md-4">
												<label class="control-label">Filtrar por contrato</label>
												<?= form_dropdown('contrato', $contrato, '', 'class="form-control input-sm filtro"') ?>
											</div>
											<div class="col-md-4">
												<label class="control-label">Filtrar por nível acesso</label>
												<?= form_dropdown('nivel_acesso', $nivel_acesso, '', 'class="form-control input-sm filtro"') ?>
											</div>
										</div>
									</div>
									<div class="col-md-3 col-lg-3">
										<label class="control-label">Filtrar status</label>
										<select name="status[]" class="form-control input-sm filtro" size="8" multiple>
											<option value="1">Ativos</option>
											<option value="2">Inativos</option>
											<option value="3">Em experiência</option>
											<option value="4">Em desligamento</option>
											<option value="5">Desligado</option>
											<option value="6">Afastado (maternidade)</option>
											<option value="7">Afastado (aposentadoria/invalidez)</option>
											<option value="8">Afastado (auxílio-doença - INSS)</option>
											<option value="9">Afastado (acidente)</option>
											<option value="10">Desistiu da vaga</option>
											<option value="13">Distrato temporário</option>
											<option value="14">Distrato</option>
											<option value="11">Afastado (auxílio-doença - atestado)</option>
											<option value="12">Ativar</option>
										</select>
										<div class="help-block"><i>* Pressione <?= $isMacOsX ? 'CMND' : 'CTRL' ?> para
												seleção múltipla</i></div>
									</div>
								</div>
							</div>
						</form>
						<hr>
						<table id="table" class="table table-striped table-condensed table-hover" style="width: 100%;">
							<thead>
							<tr>
								<th>Funcionário(a)</th>
								<th>E-mail</th>
								<th>Status</th>
								<th>Telefone</th>
								<th>Depto/área/setor</th>
								<th nowrap>Nível acesso</th>
								<th>Cargo/função</th>
								<th>Ações</th>
							</tr>
							</thead>
							<tbody></tbody>
						</table>
					</div>
				</section>
			</div>
		</div>


		<div id="modal_export_xlsx" class="modal fade" tabindex="-1" role="dialog">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
								aria-hidden="true">&times;</span></button>
						<h4 class="modal-title">Preparar exportação</h4>
					</div>
					<div class="modal-body">
						<form action="#" id="form_export_xlsx" class="form-horizontal">
							<div class="radio">
								<label>
									<input type="radio" name="formato_padrao" id="formato_padrao" value="1"
									       checked> Exportar no formato padrão
								</label>
							</div>
							<div class="radio">
								<label>
									<input type="radio" name="formato_padrao" id="formato_personalizado" value="0">
									Exportar no formato personalizado
								</label>
							</div>
							<hr>
							<div class="row">
								<div class="col-md-4">
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="nome">
											Nome
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="data_nascimento">
											Data de nascimento
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="nome_mae">
											Nome da mãe
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="nome_pai">
											Nome do pai
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="rg">
											RG
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="cpf">
											CPF
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="sexo">
											Sexo
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="pis">
											PIS
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="email">
											E-mail
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="cep">
											CEP
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="endereco">
											Endereço
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="numero">
											Número
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="complemento">
											Complemento
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="bairro">
											Bairro
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="cidade">
											Cidade
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="estado">
											Estado
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="telefone">
											Telefone(s)
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="municipio">
											Município de trabalho
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="local_trabalho">
											Local de trabalho
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="matricula">
											Matrícula
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="status">
											Status
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="cargo">
											Cargo
										</label>
									</div>
								</div>
								<div class="col-md-4">
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="funcao">
											Função
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="contrato">
											Contrato
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="centro_custo">
											Centro de custo
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="depto">
											Departamento
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="area">
											Área/Cliente
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="setor">
											Setor/Unidade
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="data_admissao">
											Data de admissão
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="data_demissao">
											Data de demissão
										</label>
									</div>
									<div class="checkbox">
										<label>
											<input type="checkbox" name="coluna[]" value="tipo_demissao">
											Tipo de demissão
										</label>
									</div>
								</div>
							</div>
						</form>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
						<button type="button" class="btn btn-default" id="btn_marcar_todos_xlsx"
						        onclick="marcarTodosCamposXlsx();">Marcar todos
						</button>
						<button type="button" class="btn btn-default" id="btn_desmarcar_todos_xlsx"
						        onclick="desmarcarTodosCamposXlsx();">Desmarcar todos
						</button>
						<button type="button" class="btn btn-info" id="btn_exportar_xlsx" onclick="exportarXlsx();">
							Exportar arquivo Excel
						</button>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div><!-- /.modal -->
		<!-- page end-->
	</section>
</section>
<!--main content end-->

<?php require_once 'end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">

<!-- Js -->
<script>
	$(document).ready(function () {
		document.title = 'CORPORATE RH - LMS - Gerenciar funcionários';
	});
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>

<script>

	let table;

	$(document).ready(function () {

		table = $('#table').DataTable({
			'processing': true,
			'serverSide': true,
			'searching': false,
			'lengthChange': false,
			'iDisplayLength': 1000,
			'order': [],
			'language': {
				'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
			},
			'ajax': {
				'url': '<?= site_url('home/getfuncionarios1') ?>',
				'type': 'POST',
				'data': function (d) {
					d.busca = $('#busca-funcionarios').serialize();
					return d;
				},
				'dataSrc': function (json) {
					$('#busca-funcionarios [name="area"]').html($(json.areas).html());
					$('#busca-funcionarios [name="setor"]').html($(json.setores).html());
					$('#busca-funcionarios [name="cargo"]').html($(json.cargos).html());
					$('#busca-funcionarios [name="funcao"]').html($(json.funcoes).html());
					return json.data;
				}
			},
			'columnDefs': [
				{
					'width': '25%',
					'targets': [0, 1, 4, 6]
				},
				{
					'className': 'text-nowrap',
					'targets': [5]
				},
				{
					'className': 'text-nowrap',
					'orderable': false,
					'searchable': false,
					'targets': [-1]
				}
			],
			'drawCallback': function () {
				setPdfAtributes();
			}
		});

	});

	/*$('#busca-funcionarios [name="busca"]').on('keyup change', function () {
		table.search(this.value).draw();
	});*/

	$('select.filtro').on('change', function () {
		table.search($('#busca-funcionarios [name="busca"]').val());
		table.ajax.reload(null, false);
	});

	$('#busca-funcionarios button[type="reset"]').on('click', function () {
		setTimeout(function () {
			table.search($('#busca-funcionarios [name="busca"]').val());
			table.ajax.reload(null, false);
		});
	});

	$('#busca-funcionarios').submit(function (e) {
		e.preventDefault();
		table.search($('#busca-funcionarios [name="busca"]').val());
		table.ajax.reload(null, false);
	});


	/*function atualizarFiltro(el) {
		$.ajax({
			'url': '<?php // echo site_url('home/atualizar_filtro/'); ?>',
            'type': 'POST',
            'dataType': 'JSON',
            'data': $(el).serialize(),
            'success': function (data) {
                $('#busca-funcionarios [name="area"]').html($(data.area).html());
                $('#busca-funcionarios [name="setor"]').html($(data.setor).html());
                $('#busca-funcionarios [name="cargo"]').html($(data.cargo).html());
                $('#busca-funcionarios [name="funcao"]').html($(data.funcao).html());
                table.ajax.reload(null, false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }*/


	function duplicarFuncionario(id) {
		$.ajax({
			'url': '<?= site_url('funcionario/duplicar') ?>',
			'type': 'POST',
			'dataType': 'json',
			'data': {
				'id': id
			},
			'success': function (json) {
				if (json.erro) {
					alert(json.erro);
				} else {
					alert('Funcionário duplicado com sucesso.');
					table.ajax.reload(null, false);
				}
			},
			'error': function (jqXHR, textStatus, errorThrown) {
				alert('Erro ao duplicar o funcionário.');
			}
		});
	}


	function deleteFuncionario(id) {
		if (confirm('Tem certeza que deseja excluir esse funcionário?')) {
			$.ajax({
				'url': '<?= site_url('home/excluirfuncionario') ?>',
				'type': 'POST',
				'dataType': 'json',
				'data': {'id': id},
				'success': function (json) {
					if (json.erro) {
						alert(json.erro);
					} else {
						table.ajax.reload(null, false);
					}
				},
				'error': function (jqXHR, textStatus, errorThrown) {
					$('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
				}
			});
		}
	}


	function setPdfAtributes() {
		let search = '';
		let q = [];

		$('.filtro').each(function (i, v) {
			if (v.value.length > 0) {
				if (v.multiple) {
					let opt = [];
					Array.from(v.options).forEach(option => {
						if (option.selected) {
							opt[option.index] = v.name + "=" + option.value;
						}
					});
					q[i] = opt.filter(v => v.length > 0).join('&');
				} else {
					q[i] = v.name + "=" + v.value;
				}
			}
		});
		q = q.filter(function (v) {
			return v.length > 0;
		});
		if (q.length > 0) {
			search = '/q?' + q.join('&');
		}

		$('#pdf').prop('href', "<?= site_url('funcionario/pdf') ?>" + search);
	}

	$('#modal_export_xlsx').on('show.bs.modal', function () {
		$('#formato_padrao').prop('checked', true).trigger('change');
		$('#form_export_xlsx input[type="checkbox"]').prop('checked', false);
		$('#btn_marcar_todos_xlsx').show();
		$('#btn_desmarcar_todos_xlsx').hide();
	});

	$('#formato_padrao').on('change', function () {
		$('#form_export_xlsx input[type="checkbox"]').prop('disabled', this.value !== '0');
		$('#btn_marcar_todos_xlsx, #btn_desmarcar_todos_xlsx').prop('disabled', true);
		$('#btn_exportar_xlsx').prop('disabled', false);

	});

	$('#formato_personalizado').on('change', function () {
		$('#form_export_xlsx input[type="checkbox"]').prop('disabled', this.value !== '0');
		$('#btn_marcar_todos_xlsx, #btn_desmarcar_todos_xlsx').prop('disabled', false);
		$('#btn_exportar_xlsx').prop('disabled', $('#form_export_xlsx input[type="checkbox"]:checked').length === 0);
	});

	$('#form_export_xlsx input[type="checkbox"]').on('change', function () {
		$('#btn_exportar_xlsx').prop('disabled', $('#form_export_xlsx input[type="checkbox"]:checked').length === 0);
	});

	function marcarTodosCamposXlsx() {
		$('#form_export_xlsx input[type="checkbox"]').prop('checked', true).trigger('change');
		$('#btn_marcar_todos_xlsx').hide();
		$('#btn_desmarcar_todos_xlsx').show();
	}

	function desmarcarTodosCamposXlsx() {
		$('#form_export_xlsx input[type="checkbox"]').prop('checked', false).trigger('change');
		$('#btn_marcar_todos_xlsx').show();
		$('#btn_desmarcar_todos_xlsx').hide();
	}

	function exportarXlsx() {
		let search = '';
		let q = [];

		$('.filtro').each(function (i, v) {
			if (v.value.length > 0) {
				if (v.multiple) {
					let opt = [];
					Array.from(v.options).forEach(option => {
						if (option.selected) {
							opt[option.index] = v.name + "=" + option.value;
						}
					});
					q[i] = opt.filter(v => v.length > 0).join('&');
				} else {
					q[i] = v.name + "=" + v.value;
				}
			}
		});

		q = q.filter(function (v) {
			return v.length > 0;
		});
		const form = $('#form_export_xlsx').serialize().split('&');
		form.forEach(function (v) {
			q.push(v);
		});
		if (q.length > 0) {
			search = '/q?' + q.join('&');
		}
		$('#modal_export_xlsx').modal('hide');
		window.open('<?= site_url('funcionario/xlsx'); ?>' + search, '_blank');
	}
</script>

<?php require_once 'end_html.php'; ?>
