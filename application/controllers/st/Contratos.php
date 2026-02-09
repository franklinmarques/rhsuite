<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Contratos extends MY_Controller
{
	public function index()
	{
		$empresa = $this->session->userdata('empresa');
		$arrSql = ['depto', 'area', 'setor', 'contrato'];

		$data = array_combine($arrSql, array_pad([], count($arrSql), []));

		foreach ($arrSql as $field) {
			$sql = "SELECT DISTINCT(TRIM($field)) AS $field 
                    FROM usuarios 
                    WHERE id_empresa = '$empresa' AND NOT
                          ($field IS NULL OR $field = '')";
			$rows = $this->db->query($sql)->result_array();
			$data[$field] = ['' => $field == 'area' ? 'Todas' : 'Todos'];
			foreach ($rows as $row) {
				$data[$field][$row[$field]] = $row[$field];
			}
		}
		$data['deptos'] = $data['depto'];
		$data['depto'][''] = 'selecione...';
		$data['area_cliente'] = $data['area'];
		$data['area'][''] = 'selecione...';
		$data['setor_unidade'] = $data['setor'];
		$data['setor'][''] = 'selecione...';
		$data['contratos'] = $data['contrato'];
		$data['contrato'][''] = 'selecione...';

		$usuarios = $this->db
			->select('id, nome')
			->where('id_empresa', $empresa)
			->order_by('nome', 'asc')
			->get('usuarios')
			->result();

		$data['usuarios'] = ['' => 'selecione...'];
		foreach ($usuarios as $usuario) {
			$data['usuarios'][$usuario->id] = $usuario->nome;
		}

		$this->load->view('st/contratos', $data);
	}

	//--------------------------------------------------------------------

	private function getFiltros($depto, $area): array
	{
		$deptos = $this->db
			->select('id, nome')
			->where('id_empresa', $this->session->userdata('empresa'))
			->order_by('nome', 'asc')
			->get('empresa_departamentos')
			->result_array();

		$areas = $this->db
			->select('id, nome')
			->where('id_departamento', $depto)
			->order_by('nome', 'asc')
			->get('empresa_areas')
			->result_array();

		$setores = $this->db
			->select('a.id, a.nome')
			->join('empresa_areas b', 'b.id = a.id_area')
			->where('b.id_departamento', $depto)
			->where('a.id_area', $area)
			->order_by('a.nome', 'asc')
			->get('empresa_setores a')
			->result_array();

		return [
			'depto' => array_column($deptos, 'nome', 'id'),
			'area' => array_column($areas, 'nome', 'id'),
			'setor' => array_column($setores, 'nome', 'id'),
		];
	}

	//--------------------------------------------------------------------

	public function atualizar_filtro()
	{
		$busca = $this->input->post('busca');
		$filtros = $this->getFiltros($busca['id_depto'], $busca['id_area']);
		$data = [
			'depto' => form_dropdown('', ['' => 'Todos'] + $filtros['depto'], $busca['id_depto']),
			'area' => form_dropdown('', ['' => 'Todas'] + $filtros['area'], $busca['id_area']),
			'setor' => form_dropdown('', ['' => 'Todos'] + $filtros['setor'], $busca['id_setor']),
		];
		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	public function novo()
	{
		$empresa = $this->session->userdata('empresa');
		$post = $this->input->post();
		$mes = empty($post['mes']) ? date('m') : $post['mes'];
		$ano = empty($post['ano']) ? date('Y') : $post['ano'];

		$numRows = $this->db
			->where('id_empresa', $empresa)
			->where('data', date('Y-m-t', mktime(0, 0, 0, $mes, 1, $ano)))
			->where('depto', $post['depto'])
			->where('area', $post['area'])
			->where('setor', $post['setor'])
			->get('st_alocacoes')
			->num_rows();

		if ($numRows) {
			exit;
		}

		$data = [
			'id_empresa' => $empresa,
			'data' => date('Y-m-t', mktime(0, 0, 0, $mes, 1, $ano)),
			'depto' => $post['depto'],
			'area' => $post['area'],
			'setor' => $post['setor'],
		];
		$this->db->trans_start();

		$this->db->insert('st_alocacoes', $data);
		$idAlocacao = $this->db->insert_id();

		$data2 = $this->db
			->select("'$idAlocacao' AS id_alocacao, a.id AS id_usuario", false)
			->select("'I' AS tipo_horario, 'P' AS nivel", false)
			->where('a.depto', $post['depto'])
			->where('a.area', $post['area'])
			->where('a.setor', $post['setor'])
			->get('usuarios a, (SELECT @rownum:=0) b')
			->result_array();

		$this->db->insert_batch('st_alocados', $data2);

		$this->db->trans_complete();
		$status = $this->db->trans_status();

		echo json_encode(['status' => $status !== false]);
	}

	//--------------------------------------------------------------------

	public function ajax_list()
	{
		parse_str($this->input->post('busca'), $arrBusca);
		$busca = $arrBusca['busca'] ?? [];

		$sql = "SELECT a.nome,
                       CONCAT_WS('/', IFNULL(b1.nome, a.depto), IFNULL(b2.nome, a.area)) AS estrutura,
                       a.contrato,
                       a.id
                FROM st_contratos a
                INNER JOIN usuarios b ON 
                           b.id = a.id_empresa 
                LEFT JOIN empresa_departamentos b1 ON b1.id_empresa = b.id AND b1.id = a.id_depto
                LEFT JOIN empresa_areas b2 ON b2.id = a.id_area
                LEFT JOIN st_contratos_unidades c ON
                          c.id_contrato = a.id
                WHERE a.id_empresa = {$this->session->userdata('empresa')}";
		if (!empty($busca['depto'])) {
			$sql .= " AND a.depto = '{$busca['depto']}'";
		}
		if (!empty($busca['area'])) {
			$sql .= " AND a.area = '{$busca['area']}'";
		}
		if (!empty($busca['setor'])) {
			$sql .= " AND c.setor = '{$busca['setor']}'";
		}
		if (!empty($busca['contrato'])) {
			$sql .= " AND a.contrato = '{$busca['contrato']}'";
		}
		$sql .= ' GROUP BY a.id';

		$this->load->library('dataTables');
		$output = $this->datatables->query($sql);

		$data = [];
		foreach ($output->data as $row) {
			$data[] = [
				$row->nome,
				$row->estrutura,
				$row->contrato,
				'<button type="button" class="btn btn-sm btn-info" onclick="editContrato(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button type="button" class="btn btn-sm btn-info" onclick="editUnidades(\'' . $row->id . '\')" title="Gerenciar unidades"><i class="glyphicon glyphicon-plus"></i> Unidades</button>
                 <button type="button" class="btn btn-sm btn-info" onclick="editServicos(\'' . $row->id . '\')" title="Gerenciar serviços"><i class="glyphicon glyphicon-plus"></i> Serviços</button>
                 <button type="button" class="btn btn-sm btn-info" onclick="editReajuste(\'' . $row->id . '\')" title="Gerenciar reajuste"><i class="glyphicon glyphicon-plus"></i> Reajustes</button>
                 <button type="button" class="btn btn-sm btn-danger" onclick="deleteContrato(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i></button>',
			];
		}
		$output->data = $data;

		echo json_encode($output);
	}

	//--------------------------------------------------------------------

	public function ajax_edit()
	{
		$data = $this->db
			->select('id, id_usuario, nome, id_depto, depto, id_area, area, contrato', false)
			->select("DATE_FORMAT(data_assinatura, '%d/%m/%Y') AS data_assinatura", false)
			->where('id_empresa', $this->session->userdata('empresa'))
			->where('id', $this->input->post('id'))
			->get('st_contratos')
			->row();
		$filtros = $this->getFiltros($data->id_depto, $data->id_area);
		$data->deptos = form_dropdown('', ['' => 'selecione...'] + $filtros['depto'], $data->id_depto);
		$data->areas = form_dropdown('', ['' => 'selecione...'] + $filtros['area'], $data->id_area);
		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	public function ajax_estrutura()
	{
		$depto = $this->input->post('id_depto');
		$area = $this->input->post('id_area');
		$setor = $this->input->post('id_setor');

		$filtros = $this->getFiltros($depto, $area);
		$data = [
			'depto' => form_dropdown('', ['' => 'selecione...'] + $filtros['depto'], $depto),
			'area' => form_dropdown('', ['' => 'selecione...'] + $filtros['area'], $area),
			'setor' => form_dropdown('', ['' => 'selecione...'] + $filtros['setor'], $setor),
		];

		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	public function ajax_unidades()
	{
		$id = $this->input->post('id');

		$contrato = $this->db
			->select('id, nome, depto, area, contrato')
			->get_where('st_contratos', ['id' => $id])
			->row();

		if (empty($contrato)) {
			exit('Nenhum contrato encontrado.');
		}

		$data['cliente'] = $contrato;
		$data['id_contrato'] = $contrato->id;

		$setores = $this->db
			->select('DISTINCT(a.setor) AS disponivel, c.setor AS selecionado', false)
			->join('st_contratos b', 'b.depto = a.depto AND b.area = a.area')
			->join('st_contratos_unidades c', 'c.id_contrato = b.id', 'left')
			->where('b.id', $contrato->id)
			->order_by('a.setor', 'asc')
			->get('usuarios a')
			->result();

		$options = [];
		$selected = [];
		foreach ($setores as $setor) {
			$options[$setor->disponivel] = $setor->disponivel;
			if ($setor->selecionado) {
				$selected[$setor->selecionado] = $setor->selecionado;
			}
		}
		$data['setores'] = form_multiselect('setor[]', $options, $selected, 'size="10" id="unidades" class="demo2"');

		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	public function ajax_servicos()
	{
		$id = $this->input->post('id');
		$dataReajuste = $this->input->post('data_reajuste');

		$contrato = $this->db
			->select('id, nome, depto, area, contrato')
			->get_where('st_contratos', ['id' => $id])
			->row();

		if (empty($contrato)) {
			exit('Nenhum contrato encontrado.');
		}

		$data['contrato'] = $contrato;

		$reajustes = $this->db
			->select("a.data_reajuste, DATE_FORMAT(a.data_reajuste, '%m/%Y') AS data", false)
			->join('st_contratos b', 'b.id = a.id_contrato')
			->where('b.id_empresa', $this->session->userdata('empresa'))
			->where('a.id_contrato', $contrato->id)
			->where('a.tipo', 1)
			->group_by('a.data_reajuste', 1)
			->order_by('a.data_reajuste', 'asc')
			->get('st_contratos_servicos a')
			->result();

		$arrReajustes = ['' => 'selecione...'] + array_column($reajustes, 'data', 'data_reajuste');
		if (empty($dataReajuste)) {
			$dataReajuste = max(array_keys($arrReajustes));
		}
		$data['reajuste'] = form_dropdown('id_reajuste', $arrReajustes, $dataReajuste, 'id="id_reajuste" class="form-control"');

		$qb = $this->db
			->select("a.id, a.descricao, FORMAT(a.valor, 2, 'de_DE') AS valor", false)
			->join('st_contratos b', 'b.id = a.id_contrato')
			->where('b.id_empresa', $this->session->userdata('empresa'))
			->where('a.id_contrato', $contrato->id);
		if ($dataReajuste) {
			$qb->where('a.data_reajuste', $dataReajuste);
		}
		$data['compartilhados'] = $qb
			->where('a.tipo', 1)
			->limit(4)
			->get('st_contratos_servicos a')
			->result();

		$qb = $this->db
			->select("a.id, a.descricao, FORMAT(a.valor, 2, 'de_DE') AS valor", false)
			->join('st_contratos b', 'b.id = a.id_contrato')
			->where('b.id_empresa', $this->session->userdata('empresa'))
			->where('a.id_contrato', $contrato->id);
		if ($dataReajuste) {
			$qb->where('a.data_reajuste', $dataReajuste);
		}
		$data['nao_compartilhados'] = $qb
			->where('a.tipo', 0)
			->limit(4)
			->get('st_contratos_servicos a')
			->result();

		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	public function ajax_reajuste()
	{
		$id = $this->input->post('id');

		$contrato = $this->db
			->select('id, nome, depto, area, contrato')
			->get_where('st_contratos', ['id' => $id])
			->row();

		if (empty($contrato)) {
			exit('Nenhum contrato encontrado.');
		}

		$data['cliente'] = $contrato;

		$data['values'] = $this->db
			->select('a.id, a.valor_indice')
			->select("DATE_FORMAT(a.data_reajuste,'%d/%m/%Y') AS data_reajuste", false)
			->join('st_contratos b', 'b.id = a.id_contrato')
			->where('b.id_empresa', $this->session->userdata('empresa'))
			->where('a.id_contrato', $contrato->id)
			->limit(5)
			->get('st_contratos_reajustes a')
			->result();

		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	public function ajax_add()
	{
		$data = $this->input->post();
		$data['id_empresa'] = $this->session->userdata('empresa');
		if ($data['data_assinatura']) {
			$data['data_assinatura'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_assinatura'])));
		}
		unset($data['id']);

		$depto = $this->db
			->select('nome')
			->where('id', $data['id_depto'])
			->get('empresa_departamentos')
			->row();
		if ($depto) {
			$data['depto'] = $depto->nome;
		}

		$area = $this->db
			->select('nome')
			->where('id', $data['id_area'])
			->get('empresa_areas')
			->row();
		if ($area) {
			$data['area'] = $area->nome;
		}

		$status = $this->db->insert('st_contratos', $data);
		echo json_encode(['status' => $status !== false]);
	}

	//--------------------------------------------------------------------

	public function save_unidades()
	{
		$idContrato = $this->input->post('id_contrato');
		$setores = $this->input->post('id_setor');

		$this->db->trans_start();

		$qb = $this->db
			->where('id_contrato', $idContrato);
		if ($setores) {
			$qb->where_not_in('setor', $setores);
		}
		$qb->delete('st_contratos_unidades');

		if ($setores) {
			$rows = $this->db
				->select('setor')
				->where('id_contrato', $idContrato)
				->get('st_contratos_unidades')
				->result();

			$setoresExistentes = [];
			foreach ($rows as $row) {
				$setoresExistentes[] = $row->setor;
			}

			$novosSetores = array_diff($setores, $setoresExistentes);

			$data['id_contrato'] = $idContrato;

			foreach ($novosSetores as $setor) {
				$data['setor'] = $setor;
				$this->db->insert('st_contratos_unidades', $data);
			}
		}

		$this->db->trans_complete();
		$status = $this->db->trans_status();

		echo json_encode(['status' => $status !== false]);
	}

	//--------------------------------------------------------------------

	public function save_servicos()
	{
		$post = $this->input->post();

		$rows = [];
		foreach ($post['id'] as $k => $id) {
			$rows[$k]['id'] = $id;
			$rows[$k]['id_contrato'] = $post['id_contrato'];
			if ($post['data_reajuste']) {
				$rows[$k]['data_reajuste'] = date('Y-m-d', strtotime(str_replace('/', '-', '01/' . $post['data_reajuste'])));
			} else {
				$rows[$k]['data_reajuste'] = null;
			}
		}
		foreach ($post['descricao'] as $k2 => $descricao) {
			$rows[$k2]['tipo'] = $k2 < 4 ? 1 : 0;
			$rows[$k2]['descricao'] = $descricao;
		}
		foreach ($post['valor'] as $k3 => $valor) {
			$rows[$k3]['valor'] = floatval(str_replace(['.', ','], ['', '.'], $valor));
		}

		$status = true;
		foreach ($rows as $row) {
			if ($row['id'] and $row['descricao'] and $row['valor'] and empty($row['data_reajuste'])) {
				unset($row['data_reajuste']);
				$status = $this->db->update('st_contratos_servicos', $row, ['id' => $row['id']]);
			} elseif ($row['data_reajuste'] and ($row['descricao'] or $row['valor'])) {
				unset($row['id']);
				$status = $this->db->insert('st_contratos_servicos', $row);
			} elseif ($row['id'] and (empty($row['descricao']) or empty($row['valor']))) {
				$status = $this->db->delete('st_contratos_servicos', ['id' => $row['id']]);
			}
		}

		echo json_encode(['status' => $status !== false]);
	}

	//--------------------------------------------------------------------

	public function save_reajuste()
	{
		$post = $this->input->post();

		$rows = [];
		foreach ($post['id'] as $k => $id) {
			$rows[$k]['id'] = $id;
			$rows[$k]['id_contrato'] = $post['id_contrato'];
		}
		foreach ($post['data_reajuste'] as $k2 => $data) {
			$rows[$k2]['data_reajuste'] = $data ? date('Y-m-d', strtotime(str_replace('/', '-', $data))) : '';
		}
		foreach ($post['valor_indice'] as $k3 => $valor) {
			$rows[$k3]['valor_indice'] = $valor;
		}

		$status = true;
		foreach ($rows as $row) {
			if ($row['id'] and $row['data_reajuste'] and $row['valor_indice']) {
				$status = $this->db->update('st_contratos_reajustes', $row, ['id' => $row['id']]);
			} elseif (empty($row['id']) and ($row['data_reajuste'] or $row['valor_indice'])) {
				$status = $this->db->insert('st_contratos_reajustes', $row);
			} elseif ($row['id'] and (empty($row['data_reajuste']) or empty($row['valor_indice']))) {
				$status = $this->db->delete('st_contratos_reajustes', ['id' => $row['id']]);
			}
		}

		echo json_encode(['status' => $status !== false]);
	}

	//--------------------------------------------------------------------

	public function ajax_update()
	{
		$data = $this->input->post();
		$data['id_empresa'] = $this->session->userdata('empresa');
		if ($data['data_assinatura']) {
			$data['data_assinatura'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_assinatura'])));
		} else {
			$data['data_assinatura'] = null;
		}
		$id = $data['id'];
		unset($data['id']);

		$depto = $this->db
			->select('nome')
			->where('id', $data['id_depto'])
			->get('empresa_departamentos')
			->row();
		if ($depto) {
			$data['depto'] = $depto->nome;
		}

		$area = $this->db
			->select('nome')
			->where('id', $data['id_area'])
			->get('empresa_areas')
			->row();
		if ($area) {
			$data['area'] = $area->nome;
		}

		$status = $this->db->update('st_contratos', $data, ['id' => $id]);
		echo json_encode(['status' => $status !== false]);
	}

	//--------------------------------------------------------------------

	public function ajax_delete()
	{
		$status = $this->db->delete('st_contratos', ['id' => $this->input->post('id')]);

		echo json_encode(['status' => $status !== false]);
	}
}
