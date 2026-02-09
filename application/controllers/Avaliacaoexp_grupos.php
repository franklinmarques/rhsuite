<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Avaliacaoexp_grupos extends MY_Controller
{
	public function index()
	{
		$this->gerenciar();
	}

	//--------------------------------------------------------------------

	public function gerenciar($idModelo = null)
	{
		$this->load->view('avaliacaoexp_grupos', ['id_modelo' => $idModelo]);
	}

	//--------------------------------------------------------------------

	public function ajax_list(string $idModelo = null)
	{
		$empresa = $this->session->userdata('empresa');

		$sql = "SELECT a.nome, a.descricao, a.id
                FROM avaliacao_exp_grupos a
                INNER JOIN avaliacao_exp_modelos b ON b.id = a.id_modelo
                WHERE b.id_empresa = '$empresa' AND b.id = '$idModelo'";

		$this->load->library('dataTables');
		$output = $this->datatables->query($sql);

		$data = [];
		foreach ($output->data as $row) {
			$data[] = [
				$row->nome,
				$row->descricao,
				'<button class="btn btn-sm btn-info" onclick="editGrupo(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteGrupo(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i></button>'
			];
		}
		$output->data = $data;

		echo json_encode($output);
	}

	//--------------------------------------------------------------------

	public function ajax_edit(string $id = null)
	{
		$this->load->model('avaliacaoexp_grupo_model', 'AvaliacaoExpGrupoModel');
		$data = $this->AvaliacaoExpGrupoModel->findOne($id);
		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	public function ajax_add()
	{
		$data = [
			'id_modelo' => $this->input->post('id_modelo'),
			'nome' => $this->input->post('nome'),
			'descricao' => $this->input->post('descricao'),
		];

		$this->load->model('avaliacaoexp_grupo_model', 'AvaliacaoExpGrupoModel');

		$this->AvaliacaoExpGrupoModel->insert($data) or exit(json_encode(['erro' => $this->AvaliacaoExpGrupoModel->errors()]));

		echo json_encode(['status' => true]);
	}

	//--------------------------------------------------------------------

	public function ajax_update()
	{
		$id = $this->input->post('id');
		$data = [
			'id_modelo' => $this->input->post('id_modelo'),
			'nome' => $this->input->post('nome'),
			'descricao' => $this->input->post('descricao'),
		];

		$this->load->model('avaliacaoexp_grupo_model', 'AvaliacaoExpGrupoModel');

		$this->AvaliacaoExpGrupoModel->update($id, $data) or exit(json_encode(['erro' => $this->AvaliacaoExpGrupoModel->errors()]));

		echo json_encode(['status' => true]);
	}

	//--------------------------------------------------------------------

	public function ajax_delete(string $id = null)
	{
		$this->load->model('avaliacaoexp_grupo_model', 'AvaliacaoExpGrupoModel');
		$status = $this->AvaliacaoExpGrupoModel->delete($id);
		echo json_encode(['status' => $status !== false]);
	}
}
