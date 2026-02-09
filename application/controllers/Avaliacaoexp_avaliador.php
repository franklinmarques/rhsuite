<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Avaliacaoexp_avaliador extends MY_Controller
{
	public function index()
	{
		$data = [
			'id_usuario' => $this->session->userdata('id'),
			'titulo' => 'Avaliações de Experiência',
			'tipo_modelo' => '',
		];

		$this->load->view('avaliacaoexp_avaliador', $data);
	}

	//--------------------------------------------------------------------

	public function avaliacoes_periodicas()
	{
		$data = [
			'id_usuario' => $this->session->userdata('id'),
			'titulo' => 'Avaliações Periódicas',
			'tipo_modelo' => '1',
		];

		$this->load->view('avaliacaoexp_avaliador', $data);
	}

	//--------------------------------------------------------------------

	public function desempenho()
	{
		$data = [
			'titulo' => 'Avaliações de Desempenho',
			'tipo_modelo' => '3',
		];
		$data['id_usuario'] = $this->session->userdata('id');

		$this->load->view('avaliacaoexp_avaliador', $data);
	}

	//--------------------------------------------------------------------

	public function periodo()
	{
		$data = [
			'id_usuario' => $this->session->userdata('id'),
			'titulo' => 'Avaliações do Período de Experiência',
			'tipo_modelo' => '2',
		];

		$this->load->view('avaliacaoexp_avaliador', $data);
	}

	//--------------------------------------------------------------------

	public function ajax_list(string $id = null, string $tipo = '')
	{
		if (empty($id) and $this->session->userdata('tipo') == 'empresa') {
			$id = $this->session->userdata('id');
		}

		parse_str($this->input->post('busca'), $busca);

		$sql = "SELECT u.nome,
                       CONCAT_WS('/', u.cargo, u.funcao) AS cargo,
                       CONCAT_WS('/', u.depto, u.area, u.setor) AS depto,
                       d.data_avaliacao AS data_programada,
                       (SELECT MAX(i.data_avaliacao)
                        FROM avaliacao_exp_resultados i
                        WHERE i.id_avaliador = d.id) AS data_realizacao,
                       a.id,
                       b.nome AS avaliacao,
                       d.id AS avaliador,
                       IF(COUNT(h.id) > 0, 1, 0) AS resultado,
                       IF((b.tipo = 'A' OR b.tipo = 'D') AND COUNT(k.id_avaliador) > 0, 1, 0) AS desempenho,
                       IF((b.tipo = 'P' OR b.tipo = 'S' OR b.tipo = 'M') AND COUNT(j.id_avaliado) > 0, 0, 0) AS periodo,
                       b.tipo
                FROM avaliacao_exp_avaliados a
                INNER JOIN avaliacao_exp_modelos b ON
                           b.id = a.id_modelo
                INNER JOIN avaliacao_exp_avaliadores d ON
                           d.id_avaliado = a.id 
                INNER JOIN usuarios u ON
                           u.id = a.id_avaliado
                LEFT JOIN funcionarios_cargos f ON 
                          f.id_usuario = u.id
                LEFT JOIN cargos c ON 
                          c.id = f.id_cargo
                LEFT JOIN avaliacao_exp_resultados h ON 
                          h.id_avaliador = d.id
                LEFT JOIN avaliacao_exp_desempenhos k ON 
                          k.id_avaliador = d.id
                LEFT JOIN avaliacao_exp_periodos j ON 
                          j.id_avaliado = a.id";
		if ($this->session->userdata('tipo') == 'empresa') {
			$sql .= " WHERE u.id_empresa = '$id'";
		} else {
			$sql .= " WHERE(d.id_avaliador = '$id' OR CHAR_LENGTH('$id') = 0)";
		}
		if (isset($busca['resultado']) and !empty($busca['resultado'])) {
			$sql .= ' AND h.id_avaliador IS NULL';
		}
		if (isset($busca['programados']) and !empty($busca['programados'])) {
			$sql .= ' AND (d.data_avaliacao BETWEEN DATE_SUB(NOW(), INTERVAL 70 DAY) AND NOW())';
		}
		if (!empty($busca['mes'])) {
			$sql .= " AND MONTH(d.data_avaliacao) = '{$busca['mes']}'";
		}
		if (!empty($busca['ano'])) {
			$sql .= " AND YEAR(d.data_avaliacao) = '{$busca['ano']}'";
		}
		if ($tipo) {
			if ($tipo == '1') {
				$tipo = 'A';
			} elseif ($tipo == '2') {
				$tipo = 'S';
			} elseif ($tipo == '3') {
				$tipo = 'D';
			}
			if ($tipo == 'A') {
				$sql .= " AND (b.tipo = '$tipo' OR b.tipo = 'D' OR b.tipo = 'M')";
			} elseif ($tipo == 'P') {
				$sql .= " AND (b.tipo = '$tipo' OR b.tipo = 'S')";
			} else {
				$sql .= " AND b.tipo = '$tipo'";
			}
		}
		$sql .= ' GROUP BY a.id, d.id';

		$this->load->library('dataTables', ['search' => ['nome', 'cargo', 'depto']]);
		$output = $this->datatables->query($sql);

		$avaliacaoParte1 = $this->agent->is_mobile() ? '<sup>1</sup>' : ' Avaliação' . ($tipo === 'S' ? '' : ' parte 1');
		$avaliacaoParte2 = $this->agent->is_mobile() ? '<sup>2</sup>' : ' Avaliação parte 2';
		$relatorio = $this->agent->is_mobile() ? '' : 'Relatório';

		$data = [];
		foreach ($output->data as $row) {
			if ($row->resultado) {
				$acoes = '<button class="btn btn-sm btn-info disabled" title="' . $avaliacaoParte1 . '"><i class="glyphicon glyphicon-ok"></i>' . $avaliacaoParte1 . '</button>';
			} else {
				$acoes = '<button class="btn btn-sm btn-info" onclick="editAvaliacao(\'' . $row->avaliador . '\')" title="' . $avaliacaoParte1 . '"><i class="glyphicon glyphicon-plus"></i>' . $avaliacaoParte1 . '</button>';
			}
			if ($tipo === 'P') {
				if ($row->periodo || $row->tipo == 'S') {
					$acoes .= '
                            <button class="btn btn-sm btn-info disabled" title="Avaliação parte 2"><i class="glyphicon glyphicon-ok"></i>' . $avaliacaoParte2 . '</button>';
				} else {
					$acoes .= '
                            <button class="btn btn-sm btn-info" onclick="editPeriodo(\'' . $row->id . '\')" title="Avaliação parte 2"><i class="glyphicon glyphicon-plus"></i>' . $avaliacaoParte2 . '</button>';
				}
				$acoes .= '
                         <a class="btn btn-sm btn-primary" href="' . site_url('avaliacaoexp_avaliados/relatorio/' . $row->id) . '" title="Relatório de avaliação"><i class="glyphicon glyphicon-list-alt"></i> ' . $relatorio . '</a>';
			} else {
				if ($row->desempenho) {
					$acoes .= '
                            <button class="btn btn-sm btn-info disabled" title="Avaliação parte 2"><i class="glyphicon glyphicon-ok"></i>' . $avaliacaoParte2 . '</button>';
				}
//                else {
//                    $acoes .= '
//                            <button class="btn btn-sm btn-info" onclick="editDesempenho(\'' . $row->avaliador . '\')" title="Avaliação parte 2"><i class="glyphicon glyphicon-plus"></i>' . $avaliacaoParte2 . '</button>';
//                }
				if (in_array($tipo, ['A', 'S'], true)) {
					$acoes .= '
                            <a class="btn btn-sm btn-primary" href="' . site_url('avaliacaoexp_avaliados/relatorio/' . $row->id) . '" title="Relatório de avaliação"><i class="glyphicon glyphicon-list-alt"></i> ' . $relatorio . '</a>';
				} else {
					$acoes .= '
                            <button type="button" class="btn btn-sm btn-primary" disabled title="Relatório de avaliação"><i class="glyphicon glyphicon-list-alt"></i> ' . $relatorio . '</button>';
				}
			}

			$data[] = [
				$row->nome,
				$row->cargo,
				$row->depto,
				$row->data_programada ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_programada))) : '',
				$row->data_realizacao ? date('d/m/Y', strtotime(str_replace('-', '/', $row->data_realizacao))) : '',
				$acoes,
			];
		}
		$output->data = $data;

		echo json_encode($output);
	}

	//--------------------------------------------------------------------

	public function ajax_edit(string $id = null)
	{
		$sql = "SELECT a.id AS id_avaliado, a.id_modelo, c.data_avaliacao
                FROM avaliacao_exp_avaliados a
                INNER JOIN avaliacao_exp_modelos b ON
                           b.id = a.id_modelo
                INNER JOIN avaliacao_exp_avaliadores c ON
                           c.id_avaliado = a.id
                WHERE c.id = '$id'";
		$avaliador = $this->db->query($sql)->row();

		$query = "SELECT a.id,
                         a.pergunta,
                         a.tipo,
                         c.nome AS grupo,
                         c.descricao AS grupo_descricao
                  FROM avaliacao_exp_perguntas a
                  INNER JOIN avaliacao_exp_modelos b ON
                             b.id = a.id_modelo
                  LEFT JOIN avaliacao_exp_grupos c ON
                             c.id_modelo = b.id AND c.id = a.id_grupo
                  WHERE b.id = '$avaliador->id_modelo' 
                  GROUP BY a.id
                  ORDER BY a.id ASC";
		$perguntas = $this->db->query($query)->result();

		$data = [];

		foreach ($perguntas as $p => $pergunta) {

			if ($pergunta->tipo == 'U' or $pergunta->tipo == 'M') {

				$select = "SELECT a.id,
                              a.id_pergunta,
                              a.alternativa,
                              a.peso
                       FROM avaliacao_exp_alternativas a
                       INNER JOIN avaliacao_exp_modelos b ON
                                  b.id = a.id_modelo
                       INNER JOIN avaliacao_exp_perguntas c ON
                                  c.id_modelo = b.id
                       WHERE c.id = '$pergunta->id' AND 
                                  IF(b.tipo IN ('P', 'S'), a.id_pergunta IS NULL, a.id_pergunta = c.id)
                       ORDER BY c.id ASC, 
                                a.id ASC, 
                                a.peso ASC";

				$alternativas = $this->db->query($select)->result();

				$arrAlternativas = $arrQuestionario = [];

				foreach ($alternativas as $alternativa) {
					$arrAlternativas[$alternativa->id] = $alternativa->alternativa;
					$arrQuestionario[] = $alternativa->id;
				}

				$questionarios = implode(',', $arrQuestionario);

				$select2 = "SELECT b.id_alternativa,
                                   b.resposta
                            FROM avaliacao_exp_avaliadores a
                            LEFT JOIN avaliacao_exp_resultados b ON
                                      b.id_avaliador = a.id
                            INNER JOIN avaliacao_exp_perguntas c ON
                                       c.id = b.id_pergunta
                            INNER JOIN avaliacao_exp_alternativas d ON
                                       d.id = b.id_alternativa AND 
                                       d.id in ($questionarios)
                            WHERE c.id = '$pergunta->id' AND 
                                  a.id = '$id' 
                            UNION ALL 
                            SELECT null AS id_alternativa,
                                   null AS resposta
                            FROM dual 
                            LIMIT 1";

				$resposta = $this->db->query($select2)->row();

				$respostas = form_hidden("id_pergunta[$p]", $pergunta->id);
				foreach ($arrAlternativas as $k => $arrAlternativa) {
					$respostas .= '<div><label>';
					$respostas .= form_radio("id_alternativa[$p]", $k, $k == $resposta->id_alternativa);
					$respostas .= ' ' . $arrAlternativa . ' </label></div>';
				}
			} else {

				$select2 = "SELECT b.id_alternativa,
                                   b.resposta
                            FROM avaliacao_exp_avaliadores a
                            LEFT JOIN avaliacao_exp_resultados b ON
                                      b.id_avaliador = a.id
                            INNER JOIN avaliacao_exp_perguntas c ON
                                       c.id = b.id_pergunta
                            WHERE c.id = '$pergunta->id' AND 
                                  a.id = '$id' AND 
                                  b.id_alternativa IS NULL
                            UNION ALL 
                            SELECT null AS id_alternativa,
                                   null AS resposta
                            FROM dual 
                            LIMIT 1";
				$resposta = $this->db->query($select2)->row();
				$respostas = form_hidden("id_pergunta[$p]", $pergunta->id);
				$input = [
					'name' => "resposta[$p]",
					'class' => 'form-control',
					'value' => $resposta->resposta,
				];
				if ($pergunta->tipo == 'N') {
					$input['type'] = 'number';
					$respostas .= form_input($input);
				} else {
					$input['rows'] = 2;
					$respostas .= form_textarea($input);
				}
			}
			$grupo = is_null($pergunta->grupo) ? '' : '<b>' . $pergunta->grupo . '</b><br>' . $pergunta->grupo_descricao;
			$data[$p] = [$grupo, $pergunta->pergunta, $respostas];
		}

		$etapas = $this->db
			->select('id')
			->where('id_avaliado', $avaliador->id_avaliado)
			->get('avaliacao_exp_avaliadores')
			->num_rows();
		if ($etapas > 1) {
			$etapas = $this->db
				->select('id')
				->where('id_avaliado', $avaliador->id_avaliado)
				->where('data_avaliacao <=', $avaliador->data_avaliacao)
				->where('id !=', $id)
				->get('avaliacao_exp_avaliadores')
				->num_rows();
		}

		$output = [
			'draw' => $this->input->post('draw'),
			'recordsTotal' => count($data),
			'recordsFiltered' => count($data),
			'data' => $data,
			'etapa_avaliacao' => $etapas,
		];
		//output to json format
		echo json_encode($output);
	}

	//--------------------------------------------------------------------

	public function ajax_edit_desempenho(string $id = null)
	{
		$query = "SELECT a.*, 
                         b.id
                  FROM avaliacao_exp_desempenhos a
                  RIGHT JOIN avaliacao_exp_avaliadores b ON
                             b.id = a.id_avaliador
                  WHERE b.id = '$id'";
		$data = $this->db->query($query)->row();

		if (empty($data->id_avaliador)) {
			$data->id_avaliador = $data->id;
		}

		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	public function ajax_edit_periodo(string $id = null)
	{
		$query = "SELECT a.*, 
                         b.id
                  FROM avaliacao_exp_periodos a
                  RIGHT JOIN avaliacao_exp_avaliados b ON
                             b.id = a.id_avaliado
                  WHERE b.id = '$id'";
		$data = $this->db->query($query)->row();

		if ($data->data_feedback1) {
			$data->data_feedback1 = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_feedback1)));
		}
		if ($data->data_feedback2) {
			$data->data_feedback2 = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_feedback2)));
		}
		if ($data->data_feedback3) {
			$data->data_feedback3 = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_feedback3)));
		}
		if (empty($data->id_avaliado)) {
			$data->id_avaliado = $data->id;
		}

		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	public function ajax_save()
	{
		$idAvaliador = $this->input->post('id_avaliador');
		$idPergunta = $this->input->post('id_pergunta');
		$idAlternativa = $this->input->post('id_alternativa');
		$resposta = $this->input->post('resposta');
		$statusAvaliado = $this->input->post('status_avaliado');

		$select = "SELECT id_pergunta
                   FROM avaliacao_exp_resultados 
                   WHERE id_avaliador = '$idAvaliador'";
		$rows = $this->db->query($select)->result();

		$arrPergunta = [];
		foreach ($rows as $row) {
			$arrPergunta[] = $row->id_pergunta;
		}

		$this->db->trans_begin();
		foreach ($idPergunta as $k => $pergunta) {
			if (!isset($idAlternativa[$k]) and !isset($resposta[$k])) {
				continue;
			}

			$data = [
				'id_avaliador' => $idAvaliador,
				'id_pergunta' => $pergunta,
				'id_alternativa' => $idAlternativa[$k] ?? null,
				'resposta' => $resposta[$k] ?? null,
				'data_avaliacao' => date('Y-m-d H:i:s'),
			];

			if (in_array($pergunta, $arrPergunta)) {
				$where = [
					'id_avaliador' => $idAvaliador,
					'id_pergunta' => $pergunta,
				];
				$query = $this->db->update_string('avaliacao_exp_resultados', $data, $where);
			} else {
				$query = $this->db->insert_string('avaliacao_exp_resultados', $data);
			}
			$this->db->query($query);
		}

		$query2 = $this->db->update_string('avaliacao_exp_avaliadores', ['status_avaliado' => $statusAvaliado ?? null], ['id' => $idAvaliador]);
		$this->db->query($query2);

		$usuarioAvaliado = $this->db
			->select('c.id, c.nome, c.email, c.status')
			->join('avaliacao_exp_avaliados b', 'b.id = a.id_avaliado')
			->join('usuarios c', 'c.id = b.id_avaliado')
			->where('a.id', $idAvaliador)
			->get('avaliacao_exp_avaliadores a')
			->row();

		switch ($statusAvaliado) {
			case 'C':
				$statusUsuario = USUARIO_ATIVO;
				break;
			case 'P':
				$statusUsuario = USUARIO_EM_EXPERIENCIA;
				break;
			case 'X':
				$statusUsuario = USUARIO_DESLIGADO;
				break;
			case 'D':
				break;
			default:
				$statusUsuario = null;
		}

		if ($statusUsuario) {
			$query3 = $this->db->update_string('usuarios', [
				'status' => $statusUsuario,
				'email' => ($statusUsuario === 5 ? 'Desligado_' : '') . $usuarioAvaliado->email,
			], ['id' => $usuarioAvaliado->id]);
			$this->db->query($query3);
		}

		$avaliador = $this->db
			->select('b.email')
			->join('usuarios b', 'b.id = a.id_avaliador')
			->where('a.id', $idAvaliador)
			->get('avaliacao_exp_avaliadores a')
			->row();

		$status = $this->db->trans_status();
		if ($status === false) {
			$this->db->trans_rollback();
		} else {
			$this->db->trans_commit();
		}

		$this->load->library('email');

		$this->email
			->from('contato@rhsuite.com.br', 'RhSuite')
			->to('rh@ame-sp.org.br')
			->cc($avaliador->email)
			->subject($usuarioAvaliado->nome . ' - Avaliação de Experiência');
		if (in_array($statusAvaliado, ['D', 'X'])) {
			$this->email->bcc('dp3pessoal@ame-sp.org.br');
		}
		$this->email
			->set_mailtype('html')
			->message($this->load->view('avaliacaoexp_avaliador_email', [
				'nomeUsuario' => $usuarioAvaliado->nome,
				'statusAvaliado' => $statusAvaliado], true));
		if (!$this->email->send()) {
			exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao enviar e-mail, tente novamente, se o erro persistir entre em contato com o administrador']));
		}

		echo json_encode(['status' => $status !== false, 'colaborador' => $usuarioAvaliado->nome ?? null]);
	}

	//--------------------------------------------------------------------

	public function ajax_save_desempenho()
	{
		$data = $this->input->post();
		$where = ['id_avaliador' => $data['id_avaliador']];

		$select = $this->db
			->select(implode(',', array_keys($data)))
			->get_where('avaliacao_exp_desempenhos', $where)
			->row();

		if (array_diff($data, (array)$select)) {
			$data['data'] = date('Y-m-d H:i:s');
		}

		$count = $this->db
			->get_where('avaliacao_exp_desempenhos', $where)
			->num_rows();

		if ($count) {
			$status = $this->db->update('avaliacao_exp_desempenhos', $data, $where);
		} else {
			$status = $this->db->insert('avaliacao_exp_desempenhos', $data);
		}

		echo json_encode(['status' => $status !== false]);
	}

	//--------------------------------------------------------------------

	public function ajax_save_periodo()
	{
		$data = $this->input->post();
		if (empty($data['feedback1'])) {
			$data['feedback1'] = null;
		}
		if (empty($data['feedback2'])) {
			$data['feedback2'] = null;
		}
		if (empty($data['feedback3'])) {
			$data['feedback3'] = null;
		}
		$where = ['id_avaliado' => $data['id_avaliado']];

		$select = $this->db
			->select(implode(',', array_keys($data)))
			->get_where('avaliacao_exp_periodos', $where)
			->row();

		if (!(isset($select->feedback1) and $data['feedback1'] === $select->feedback1)) {
			$data['data_feedback1'] = date('Y-m-d H:i:s');
		}
		if (!(isset($select->feedback2) and $data['feedback1'] === $select->feedback2)) {
			$data['data_feedback2'] = date('Y-m-d H:i:s');
		}
		if (!(isset($select->feedback3) and $data['feedback1'] === $select->feedback3)) {
			$data['data_feedback3'] = date('Y-m-d H:i:s');
		}
		if (array_diff($data, (array)$select)) {
			$data['data'] = date('Y-m-d H:i:s');
		}

		$count = $this->db
			->get_where('avaliacao_exp_periodos', $where)
			->num_rows();

		if ($count) {
			$status = $this->db->update('avaliacao_exp_periodos', $data, $where);
		} else {
			$status = $this->db->insert('avaliacao_exp_periodos', $data);
		}

		echo json_encode(['status' => $status !== false]);
	}
}
