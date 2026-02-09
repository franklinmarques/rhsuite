<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Avaliacaoexp_questoes extends MY_Controller
{
	public function index()
	{
		$this->gerenciar();
	}

	//--------------------------------------------------------------------

	public function gerenciar(string $id = null)
	{
		if (empty($id)) {
			$id = $this->uri->rsegment(3);
		}

		$this->load->model('avaliacaoexp_modelo_model', 'AvaliacaoExpModeloModel');

		$avaliacao = $this->AvaliacaoExpModeloModel->findOne($id);

		$data = [
			'id_usuario' => $this->session->userdata('id'),
			'id_empresa' => $this->session->userdata('empresa'),
			'id_modelo' => $avaliacao->id,
			'avaliacao' => $avaliacao->nome,
			'tipo' => $avaliacao->tipo,
			'id_avaliado' => '',
			'avaliado' => '',
		];

		$this->load->view('avaliacaoexp_questoes', $data);
	}

	//--------------------------------------------------------------------

	public function ajax_list(string $id = null)
	{
		if (empty($id)) {
			$id = $this->uri->rsegment(3);
		}

		$sql = "SELECT a.pergunta,
                       c.nome AS grupo,
                       c.descricao AS grupo_descricao,
                       a.id
                FROM avaliacao_exp_perguntas a
                INNER JOIN avaliacao_exp_modelos b ON
                           b.id = a.id_modelo
                LEFT JOIN avaliacao_exp_grupos c ON
                           c.id = a.id_grupo
                WHERE a.id_modelo = '$id' 
                ORDER BY c.id, a.id";

		$this->load->library('dataTables');
		$output = $this->datatables->query($sql);

		$data = [];
		foreach ($output->data as $row) {
			$grupo = is_null($row->grupo) ? '' : '<b>' . $row->grupo . '</b><br>' . $row->grupo_descricao;
			$data[] = [
				$grupo,
				$row->pergunta,
				'<button class="btn btn-sm btn-info" title="Editar" onclick="editPergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deletePergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
			];
		}
		$output->data = $data;

		echo json_encode($output);
	}

	//--------------------------------------------------------------------

	public function ajax_new(string $id_modelo = null)
	{
		$grupos = $this->db
			->where('id_modelo', $id_modelo)
			->order_by('nome', 'ASC')
			->get('avaliacao_exp_grupos')
			->result_array();
		$grupos = ['' => 'selecione...'] + array_column($grupos, 'nome', 'id');
		$data = ['grupos' => form_dropdown('', $grupos)];

		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	public function ajax_edit(string $id = null)
	{
		$data = $this->db
			->where('id', $id)
			->get('avaliacao_exp_perguntas')
			->row();

		$grupos = $this->db
			->where('id_modelo', $data->id_modelo ?? null)
			->order_by('nome', 'ASC')
			->get('avaliacao_exp_grupos')
			->result_array();
		$grupos = ['' => 'selecione...'] + array_column($grupos, 'nome', 'id');
		$data->grupos = form_dropdown('', $grupos, $data->id_grupo);

		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	public function ajax_add()
	{
		$data = [
			'id_modelo' => $this->input->post('id_modelo'),
			'id_grupo' => $this->input->post('id_grupo'),
			'pergunta' => $this->input->post('pergunta'),
		];

		if (empty($data['id_modelo'])) {
			exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de avaliação não foi encontrado']));
		}
		if (strlen($data['id_grupo']) == 0) {
			$data['id_grupo'] = null;
		}

		$status = $this->db->insert('avaliacao_exp_perguntas', $data);

		echo json_encode(['status' => $status !== false]);
	}

	//--------------------------------------------------------------------

	public function ajax_update()
	{
		$data = [
			'id_modelo' => $this->input->post('id_modelo'),
			'id_grupo' => $this->input->post('id_grupo'),
			'pergunta' => $this->input->post('pergunta'),
		];

		if (empty($data['id_modelo'])) {
			exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de avaliação não foi encontrado']));
		}
		if (strlen($data['id_grupo']) == 0) {
			$data['id_grupo'] = null;
		}

		$status = $this->db->update('avaliacao_exp_perguntas', $data, ['id' => $this->input->post('id')]);

		echo json_encode(['status' => $status !== false]);
	}

	//--------------------------------------------------------------------

	public function ajax_delete(string $id = null)
	{
		$status = $this->db->delete('avaliacao_exp_perguntas', ['id' => $id]);

		echo json_encode(['status' => $status !== false]);
	}

	//--------------------------------------------------------------------

	public function ajax_resposta_list(string $id = null)
	{
		if (empty($id)) {
			$id = $this->uri->rsegment(3);
		}

		$sql = "SELECT a.alternativa,
                       a.peso,
                       a.id
                FROM avaliacao_exp_alternativas a
                INNER JOIN avaliacao_exp_modelos b ON
                           b.id = a.id_modelo
                WHERE a.id_modelo = '$id' AND 
                      a.id_pergunta IS NULL 
                GROUP by a.id";

		$this->load->library('dataTables', ['limit' => [0, 6]]);
		$output = $this->datatables->query($sql);

		$data = [];
		foreach ($output->data as $row) {
			$data[] = [
				$row->alternativa,
				$row->peso,
			];
		}
		$output->data = $data;

		echo json_encode($output);
	}

	//--------------------------------------------------------------------

	public function ajax_resposta_edit(string $id = null)
	{
		$sql = "SELECT a.id,
                       a.alternativa,
                       a.peso
                FROM avaliacao_exp_alternativas a
                INNER JOIN avaliacao_exp_modelos b ON
                           b.id = a.id_modelo
                WHERE b.id = '$id' AND 
                      a.id_pergunta IS NULL
                LIMIT 0, 6";

		$data = $this->db->query($sql)->result();

		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	public function ajax_resposta_update()
	{
		$idModelo = $this->input->post('id_modelo');

		if (empty($idModelo)) {
			exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de avaliação não foi encontrado']));
		}

		$idAlternativas = $this->input->post('id_alternativa');

		$alternativas = $this->input->post('alternativa');

		$peso = $this->input->post('peso');

		$this->db->trans_begin();

		foreach ($alternativas as $k => $alternativa) {
			$data = [
				'id_modelo' => $idModelo,
				'alternativa' => $alternativa,
				'peso' => $peso[$k],
			];

			if ($alternativa) {
				if ($idAlternativas[$k]) {
					$where = [
						'id' => $idAlternativas[$k],
						'id_modelo' => $idModelo,
					];
					$query = $this->db->update_string('avaliacao_exp_alternativas', $data, $where);
				} else {
					$query = $this->db->insert_string('avaliacao_exp_alternativas', $data);
				}

				$this->db->query($query);
			} elseif ($idAlternativas[$k]) {

				$this->db->query("DELETE FROM avaliacao_exp_alternativas WHERE id = '$idAlternativas[$k]'");
			}
		}

		$this->db->trans_complete();

		$status = $this->db->trans_status();

		if ($status === false) {
			$this->db->trans_rollback();
		} else {
			$this->db->trans_commit();
		}

		echo json_encode(['status' => $status !== false]);
	}
}
