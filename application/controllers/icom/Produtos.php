<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Produtos extends MY_Controller
{
	public function index()
	{
		$empresa = $this->session->userdata('empresa');

		$deptos = $this->db
			->select('id, nome')
			->where('id_empresa', $empresa)
			->order_by('nome', 'asc')
			->get('empresa_departamentos')
			->result();

		$this->load->model('icom_produto_model', 'IcomProdutoModel');

		$data = [
			'id_empresa' => $empresa,
			'tipos' => ['' => 'selecione...'] + $this->IcomProdutoModel::TIPOS,
			'tiposCobranca' => ['' => 'selecione...'] + $this->IcomProdutoModel::TIPOS_COBRANCA,
			'deptos' => ['' => 'Todos'] + array_column($deptos, 'nome', 'id'),
			'areas' => ['' => 'Todas'],
			'setores' => ['' => 'Todos'],
			'depto_atual' => '',
			'area_atual' => '',
			'setor_atual' => '',
		];

		$this->load->view('icom/produtos', $data);
	}

	//--------------------------------------------------------------------

	public function filtrar_estrutura()
	{
		$depto = $this->input->post('id_depto');
		$area = $this->input->post('id_area');
		$setor = $this->input->post('id_setor');

		$data = $this->carregarEstrutura($depto, $area, $setor, true);

		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	public function montar_estrutura()
	{
		$depto = $this->input->post('id_depto');
		$area = $this->input->post('id_area');
		$setor = $this->input->post('id_setor');

		$data = $this->carregarEstrutura($depto, $area, $setor);

		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	private function carregarEstrutura(?string $idDepto = null, ?string $idArea = null, ?string $idSetor = null, ?bool $todos = false): array
	{
		$rowDeptos = $this->db
			->select('id, nome')
			->where('id_empresa', $this->session->userdata('empresa'))
			->order_by('nome', 'asc')
			->get('empresa_departamentos')
			->result();

		$deptos = ['' => ($todos ? 'Todos' : 'selecione...')] + array_column($rowDeptos, 'nome', 'id');

		$rowAreas = $this->db
			->select('id, nome')
			->where('id_departamento', $idDepto)
			->order_by('nome', 'asc')
			->get('empresa_areas')
			->result();

		$areas = ['' => ($todos ? 'Todas' : 'selecione...')] + array_column($rowAreas, 'nome', 'id');

		$rowSetores = $this->db
			->select('a.id, a.nome')
			->join('empresa_areas b', 'b.id = a.id_area')
			->where('a.id_area', $idArea)
			->where('b.id_departamento', $idDepto)
			->order_by('a.nome', 'asc')
			->get('empresa_setores a')
			->result();

		$setores = ['' => ($todos ? 'Todos' : 'selecione...')] + array_column($rowSetores, 'nome', 'id');

		return [
			'deptos' => form_dropdown('id_depto', $deptos, $idDepto, 'onchange="filtrar_alocacao();" class="form-control input-sm"'),
			'areas' => form_dropdown('id_area', $areas, $idArea, 'onchange="filtrar_alocacao();" class="form-control input-sm"'),
			'setores' => form_dropdown('id_setor', $setores, $idSetor, 'class="form-control input-sm"'),
		];
	}

	//--------------------------------------------------------------------

	public function listar()
	{
		parse_str($this->input->post('busca'), $busca);

		$this->load->model('icom_produto_model', 'IcomProdutoModel');

		$qb = $this->db
			->select('a.*', false)
			->select('d.nome AS depto, c.nome AS area, b.nome AS setor')
			->join('empresa_setores b', 'b.id = a.id_setor')
			->join('empresa_areas c', 'c.id = b.id_area')
			->join('empresa_departamentos d', 'd.id = c.id_departamento');
		if ($busca['id_depto']) {
			$qb->where('d.id', $busca['id_depto']);
		}
		if ($busca['id_area']) {
			$qb->where('c.id', $busca['id_area']);
		}
		if ($busca['id_setor']) {
			$qb->where('b.id', $busca['id_setor']);
		}
		$query = $qb
			->where('a.id_empresa', $this->session->userdata('empresa'))
			->get($this->IcomProdutoModel->getTable() . ' a');

		$config = [
			'select' => ['nome', 'depto', 'area', 'setor', 'preco', 'tipo_cobranca', 'tipo', 'id'],
			'search' => ['codigo', 'nome'],
		];

		$this->load->library('dataTables', $config);

		$output = $this->datatables->generate($query);

		$tiposCobranca = $this->IcomProdutoModel::TIPOS_COBRANCA;
		$tipos = $this->IcomProdutoModel::TIPOS;
		$data = [];

		foreach ($output->data as $row) {
			$data[] = [
				$row->nome,
				$row->depto,
				$row->area,
				$row->setor,
				str_replace('.', ',', $row->preco),
				$tiposCobranca[$row->tipo_cobranca] ?? null,
				$tipos[$row->tipo] ?? null,
				'<button class="btn btn-sm btn-info" onclick="editProduto(\'' . $row->id . '\')" title="Editar produto"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteProduto(\'' . $row->id . '\')" title="Excluir produto"><i class="glyphicon glyphicon-trash"></i></button>',
			];
		}

		$output->data = $data;

		echo json_encode($output);
	}

	//--------------------------------------------------------------------

	public function editar()
	{
		$this->load->model('icom_produto_model', 'IcomProdutoModel');

		$data = $this->IcomProdutoModel->findOne($this->input->post('id'));

		if (empty($data)) {
			exit(json_encode(['erro' => $this->IcomProdutoModel->errors()]));
		}

		$data = $this->IcomProdutoModel->formatData($data);

		$idEstrutura = $this->db
			->select('a.id, b.id_area, c.id_departamento', false)
			->join('empresa_setores b', 'b.id = a.id_setor')
			->join('empresa_areas c', 'c.id = b.id_area')
			->where('a.id', $data->id)
			->get('icom_produtos a')
			->row();

		$estrutura = $this->carregarEstrutura($idEstrutura->id_departamento, $idEstrutura->id_area, $data->id_setor);

		$data->deptos = $estrutura['deptos'];
		$data->areas = $estrutura['areas'];
		$data->setores = $estrutura['setores'];

		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	public function salvar()
	{
		$this->load->library('entities');

		$data = $this->entities->create('IcomProduto', $this->input->post());

		$this->load->model('icom_produto_model', 'IcomProdutoModel');

		$this->IcomProdutoModel->setValidationRule('id_empresa', '');
		$this->IcomProdutoModel->setValidationRule('id_depto', 'required|is_natural_no_zero|max_length[11]');
		$this->IcomProdutoModel->setValidationRule('id_area', 'required|is_natural_no_zero|max_length[11]');

		$this->IcomProdutoModel->setValidationLabel('codigo', 'Código Produto');
		$this->IcomProdutoModel->setValidationLabel('nome', 'Nome Produto');
		$this->IcomProdutoModel->setValidationLabel('tipo', 'Tipo Produto');
		$this->IcomProdutoModel->setValidationLabel('dupla', 'Dupla');
		$this->IcomProdutoModel->setValidationLabel('preco', 'Preço de Venda');
		$this->IcomProdutoModel->setValidationLabel('tipo_cobranca', 'Tipo de Cobrança');
		$this->IcomProdutoModel->setValidationLabel('id_depto', 'Departamento');
		$this->IcomProdutoModel->setValidationLabel('id_area', 'Área');
		$this->IcomProdutoModel->setValidationLabel('id_setor', 'Setor');
		$this->IcomProdutoModel->setValidationLabel('centro_custo', 'Centro de Custo');
		$this->IcomProdutoModel->setValidationLabel('complementos', 'Complementos do produto');

		$this->IcomProdutoModel->validate($data) or exit(json_encode(['erro' => $this->IcomProdutoModel->errors()]));

		unset($data->id_depto, $data->id_area);

		$this->IcomProdutoModel->skipValidation();

		$this->IcomProdutoModel->save($data) or exit(json_encode(['erro' => $this->IcomProdutoModel->errors()]));

		echo json_encode(['status' => true]);
	}

	//--------------------------------------------------------------------

	public function excluir()
	{
		$this->load->model('icom_produto_model', 'IcomProdutoModel');

		$this->IcomProdutoModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomProdutoModel->errors()]));

		echo json_encode(['status' => true]);
	}
}
