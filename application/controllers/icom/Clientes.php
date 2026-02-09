<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Clientes extends MY_Controller
{
	public function index()
	{
		$empresa = $this->session->userdata('empresa');

		$arrProdutos = $this->db
			->select('id, nome')
			->where('id_empresa', $empresa)
			->order_by('nome', 'asc')
			->get('icom_produtos')
			->result_array();

		$produtos = array_column($arrProdutos, 'nome', 'id');

		$this->load->model('icom_cliente_model', 'IcomClienteModel');

		$data = [
			'empresa' => $empresa,
			'produtos' => $produtos,
			'tipos' => ['' => 'selecione...'] + $this->IcomClienteModel::TIPOS,
		];

		$this->load->view('icom/clientes', $data);
	}

	//--------------------------------------------------------------------

	public function listar()
	{
		$this->load->model('icom_cliente_model', 'IcomClienteModel');

		$query = $this->db
			->where('id_empresa', $this->session->userdata('empresa'))
			->get($this->IcomClienteModel->getTable());

		$config = [
			'select' => ['nome', 'contato_principal', 'telefone_contato_principal', 'email_contato_principal', 'id'],
			'search' => ['nome', 'contato_principal', 'telefone_contato_principal', 'email_contato_principal'],
		];

		$this->load->library('dataTables', $config);

		$output = $this->datatables->generate($query);

		$data = [];

		foreach ($output->data as $row) {
			$data[] = [
				$row->nome,
				$row->contato_principal,
				$row->telefone_contato_principal,
				$row->email_contato_principal,
				'<button class="btn btn-sm btn-info" onclick="editCliente(\'' . $row->id . '\')" title="Editar cliente"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteCliente(\'' . $row->id . '\')" title="Excluir cliente"><i class="glyphicon glyphicon-trash"></i></button>',
			];
		}

		$output->data = $data;

		echo json_encode($output);
	}

	//--------------------------------------------------------------------

	public function editar()
	{
		$this->load->model('icom_cliente_model', 'IcomClienteModel');

		$data = $this->IcomClienteModel->findOne($this->input->post('id'));

		if (empty($data)) {
			exit(json_encode(['erro' => $this->IcomClienteModel->errors()]));
		}

		$data = $this->IcomClienteModel->formatData($data);

		$this->load->model('icom_cliente_produto_model', 'IcomClienteProdutoModel');

		$produtos = $this->IcomClienteProdutoModel
			->select('id AS id_cliente_produto')
			->select('id_produto')
			->select('valor_faturamento')
			->select('valor_pagamento')
			->where('id_cliente', $data->id)
			->findAll();

		$produtos = $this->IcomClienteProdutoModel->formatData($produtos);

		echo json_encode(['clientes' => $data, 'produtos' => $produtos]);
	}

	//--------------------------------------------------------------------

	public function salvar()
	{
		$rows = $this->input->post();

		$rowsProdutos = [
			'id' => $rows['id_cliente_produto'],
			'id_cliente' => $rows['id'],
			'id_produto' => $rows['id_produto'],
			'valor_faturamento' => $rows['valor_faturamento'],
			'valor_pagamento' => $rows['valor_pagamento'],
		];

		unset($rows['id_cliente_produto']);
		unset($rows['id_produto']);
		unset($rows['valor_faturamento']);
		unset($rows['valor_pagamento']);

		$this->load->library('entities');
		$data = $this->entities->create('IcomCliente', $rows);

		$this->load->model('icom_cliente_model', 'IcomClienteModel');

		$this->IcomClienteModel->setValidationLabel('nome', 'Razão Social');
		$this->IcomClienteModel->setValidationLabel('nome_fantasia', 'Nome Fantasia');
		$this->IcomClienteModel->setValidationLabel('observacoes', 'Observações');
		$this->IcomClienteModel->setValidationLabel('data_vencimento_contrato', 'Data de Vencimento do Contrato');
		$this->IcomClienteModel->setValidationLabel('contato_principal', 'Contato Principal');
		$this->IcomClienteModel->setValidationLabel('endereco', 'Endereço');
		$this->IcomClienteModel->setValidationLabel('tipo', 'Tipo cliente');
		$this->IcomClienteModel->setValidationLabel('condicoes_pagamento', 'Condições Pagamento');
		$this->IcomClienteModel->setValidationLabel('centro_custo', 'Centro Custo');
		$this->IcomClienteModel->setValidationLabel('valor_contratual_mensal', 'Valor contratual mensal');
		$this->IcomClienteModel->setValidationLabel('valor_minutos_excedidos', 'Valor contratual mensal');
		$this->IcomClienteModel->setValidationLabel('qtde_horas_contratadas', 'Quantidade horas contratadas');
		$this->IcomClienteModel->setValidationLabel('telefone_contato_principal', 'Telefone do Contato Principal');
		$this->IcomClienteModel->setValidationLabel('email_contato_principal', 'E-mail do Contato Principal');
		$this->IcomClienteModel->setValidationLabel('cargo_contato_principal', 'Cargo do Contato Principal');
		$this->IcomClienteModel->setValidationLabel('contato_secundario', 'Contato Secundario');
		$this->IcomClienteModel->setValidationLabel('telefone_contato_secundario', 'Telefone do Contato Secundario');
		$this->IcomClienteModel->setValidationLabel('email_contato_secundario', 'E-mail do Contato Secundario');
		$this->IcomClienteModel->setValidationLabel('cargo_contato_secundario', 'Cargo do Contato Secundario');

		$this->db->trans_start();

		$this->IcomClienteModel->save($data) or exit(json_encode(['erro' => $this->IcomClienteModel->errors()]));

		$rowsProdutos['id_cliente'] = $data->id ?: $this->IcomClienteModel->getInsertId();

		$data2 = [];
		foreach (array_filter($rowsProdutos['id_produto']) as $k => $produto) {
			$entity = [
				'id' => $rowsProdutos['id'][$k],
				'id_cliente' => $rowsProdutos['id_cliente'],
				'id_produto' => $produto,
				'valor_faturamento' => $rowsProdutos['valor_faturamento'][$k],
				'valor_pagamento' => $rowsProdutos['valor_pagamento'][$k],
			];

			$data2[] = $this->entities->create('IcomClienteProduto', $entity);
		}

		$this->load->model('icom_cliente_produto_model', 'IcomClienteProdutoModel');

		$this->IcomClienteProdutoModel->setValidationLabel('id_produto', 'Tipo de Produto');
		$this->IcomClienteProdutoModel->setValidationLabel('valor_faturamento', 'Valor pagamento (intérprete)');
		$this->IcomClienteProdutoModel->setValidationLabel('valor_pagamennto', 'Valor faturamento (empresa)');

		$produtosExistentes = $this->IcomClienteProdutoModel
			->where('id_cliente', $data->id)
			->findAll();

		$idsProdutos = array_column($data2, 'id');
		foreach ($produtosExistentes as $produtoExistente) {
			if (in_array($produtoExistente->id, $idsProdutos) == false) {
				$this->IcomClienteProdutoModel->delete($produtoExistente->id) or exit(json_encode(['erro' => $this->IcomClienteProdutoModel->errors()]));
			}
		}

		foreach ($data2 as $row) {
			$this->IcomClienteProdutoModel->save($row) or exit(json_encode(['erro' => $this->IcomClienteProdutoModel->errors()]));
		}

		$this->db->trans_complete();

		echo json_encode(['status' => true]);
	}

	//--------------------------------------------------------------------

	public function salvar2()
	{
		$rows = $this->input->post();

		$rowsProdutos = [
			'id' => $rows['id_cliente_produto'],
			'id_cliente' => $rows['id'],
			'id_produto' => $rows['id_produto'],
			'valor_faturamento' => $rows['valor_faturamento'],
			'valor_pagamento' => $rows['valor_pagamento'],
		];

		unset($rows['id_cliente_produto']);
		unset($rows['id_produto']);
		unset($rows['valor_faturamento']);
		unset($rows['valor_pagamento']);

		$this->load->library('entities');

		$data = $this->entities->create('IcomCliente', $rows);
		$data2 = [];
		foreach (array_filter($rowsProdutos['id_produto']) as $k => $produto) {
			$entity = [
				'id' => $rowsProdutos['id'][$k],
				'id_cliente' => $rowsProdutos['id_cliente'],
				'id_produto' => $produto,
				'valor_faturamento' => $rowsProdutos['valor_faturamento'][$k],
				'valor_pagamento' => $rowsProdutos['valor_pagamento'][$k],
			];

			$data2[] = $this->entities->create('IcomClienteProduto', $entity);
		}

		$this->load->model('icom_cliente_model', 'IcomClienteModel');

		$this->IcomClienteModel->setValidationLabel('nome', 'Nome Cliente');
		$this->IcomClienteModel->setValidationLabel('observacoes', 'Observações');
		$this->IcomClienteModel->setValidationLabel('data_vencimento_contrato', 'Data de Vencimento do Contrato');
		$this->IcomClienteModel->setValidationLabel('contato_principal', 'Contato Principal');
		$this->IcomClienteModel->setValidationLabel('telefone_contato_principal', 'Telefone do Contato Principal');
		$this->IcomClienteModel->setValidationLabel('email_contato_principal', 'E-mail do Contato Principal');
		$this->IcomClienteModel->setValidationLabel('cargo_contato_principal', 'Cargo do Contato Principal');
		$this->IcomClienteModel->setValidationLabel('contato_secundario', 'Contato Secundario');
		$this->IcomClienteModel->setValidationLabel('telefone_contato_secundario', 'Telefone do Contato Secundario');
		$this->IcomClienteModel->setValidationLabel('email_contato_secundario', 'E-mail do Contato Secundario');
		$this->IcomClienteModel->setValidationLabel('cargo_contato_secundario', 'Cargo do Contato Secundario');

		$this->load->model('icom_cliente_produto_model', 'IcomClienteProdutoModel');

		$this->IcomClienteProdutoModel->setValidationLabel('id_produto', 'Tipo de Produto');
		$this->IcomClienteProdutoModel->setValidationLabel('valor_faturamento', 'Valor pagamento (intérprete)');
		$this->IcomClienteProdutoModel->setValidationLabel('valor_pagamennto', 'Valor faturamento (empresa)');

		$this->IcomClienteModel->validate($data) or exit(json_encode(['erro' => $this->IcomClienteModel->errors()]));

		foreach ($data2 as $row) {
			$this->IcomClienteProdutoModel->validate($row) or exit(json_encode(['erro' => $this->IcomClienteProdutoModel->errors()]));
		}

		$this->IcomClienteModel->skipValidation();
		$this->IcomClienteProdutoModel->skipValidation();

		$this->db->trans_start();

		$this->IcomClienteModel->save($data) or exit(json_encode(['erro' => $this->IcomClienteModel->errors()]));

		$produtosExistentes = $this->IcomClienteProdutoModel
			->where('id_cliente', $data->id)
			->findAll();

		$idsProdutos = array_column($data2, 'id');
		foreach ($produtosExistentes as $produtoExistente) {
			if (in_array($produtoExistente->id, $idsProdutos) == false) {
				$this->IcomClienteProdutoModel->delete($produtoExistente->id) or exit(json_encode(['erro' => $this->IcomClienteProdutoModel->errors()]));
			}
		}

		foreach ($data2 as $row) {
			$this->IcomClienteProdutoModel->save($row) or exit(json_encode(['erro' => $this->IcomClienteProdutoModel->errors()]));
		}

		$this->db->trans_complete();

		echo json_encode(['status' => true]);
	}

	//--------------------------------------------------------------------

	public function excluir()
	{
		$this->load->model('icom_cliente_model', 'IcomClienteModel');

		$this->IcomClienteModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomClienteModel->errors()]));

		echo json_encode(['status' => true]);
	}

	//--------------------------------------------------------------------

	public function pdf()
	{
		$this->load->library('m_pdf');

		$stylesheet = '#clientes thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
		$stylesheet .= '#clientes thead tr, #medicao tbody tr { border-width: 5px; border-color: #ddd; } ';
		$stylesheet .= '#clientes tbody td { font-size: 11px; padding: 5px; } ';
		$stylesheet .= '#table thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
		$stylesheet .= '#table tbody td { font-size: 12px; padding: 5px; vertical-align: top; } ';

		$this->m_pdf->pdf->writeHTML($stylesheet, 1);
		$this->m_pdf->pdf->writeHTML($this->relatorio(true));

		$this->load->library('Calendar');

		$mesAno = $this->calendar->get_month_name(date('m')) . '/' . date('Y');

		$this->m_pdf->pdf->Output('Mapa de Clientes/Prospects_' . $mesAno . '.pdf', 'D');
	}

	//--------------------------------------------------------------------

	public function relatorio($isPdf = false)
	{
		$data = $this->db
			->select('foto, foto_descricao')
			->where('id', $this->session->userdata('empresa'))
			->get('usuarios')
			->row_array();

		$data['rows'] = $this->db
			->select('nome, contato_principal, telefone_contato_principal, email_contato_principal')
			->where('id_empresa', $this->session->userdata('empresa'))
			->order_by('nome', 'asc')
			->get('icom_clientes')
			->result();

		$data['data'] = date('d/m/Y');

		$data['is_pdf'] = $isPdf === true;

		if ($data['is_pdf']) {
			return $this->load->view('icom/pdf_clientes', $data, true);
		}

		$this->load->view('icom/relatorio_clientes', $data);
	}
}
