<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Centros_custo extends MY_Controller
{
	public function index()
	{
		$this->load->view('centros_custo', ['idEmpresa' => $this->session->userdata('empresa')]);
	}

	//--------------------------------------------------------------------

	public function ajax_list()
	{
		$sql = $this->db
			->select('codigo, descricao', false)
			->where('id_empresa', $this->session->userdata('empresa'))
			->get_compiled_select('empresa_centros_custo');

		$this->load->library('dataTables');
		$output = $this->datatables->query($sql);

		$data = [];

		foreach ($output->data as $row) {
			$data[] = [
				$row->codigo,
				$row->descricao,
				'<button class="btn btn-sm btn-info" onclick="editCentroCusto(\'' . $row->codigo . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteCentroCusto(\'' . $row->codigo . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
			];
		}

		$output->data = $data;

		echo json_encode($output);
	}

	//--------------------------------------------------------------------

	public function ajax_edit(string $codigo = null)
	{
		$data = $this->db
			->get_where('empresa_centros_custo', ['id_empresa' => $this->session->userdata('empresa'), 'codigo' => $codigo])
			->row();
		echo json_encode($data);
	}

	//--------------------------------------------------------------------

	public function ajax_add()
	{
		$data = $this->input->post();

		if (empty($data['codigo'])) {
			exit(json_encode(['error' => 'O código é obrigatório.']));
		} elseif (strlen($data['codigo']) > 11) {
			exit(json_encode(['error' => 'O código não pode ter mais de 11 caracteres.']));
		}
		if (empty($data['descricao'])) {
			exit(json_encode(['error' => 'A descrição é obrigatória.']));
		} elseif (strlen($data['descricao']) > 255) {
			exit(json_encode(['error' => 'A descrição não pode ter mais de 255 caracteres.']));
		}

		if (empty($data['id_empresa'])) {
			$data['id_empresa'] = $this->session->userdata('empresa');
		}
		$hasData = $this->db
			->get_where('empresa_centros_custo', ['id_empresa' => $data['id_empresa'], 'codigo' => $data['codigo']])
			->num_rows();
		if ($hasData) {
			exit(json_encode(['error' => 'O código já existe em outro cadastro.']));
		}
		unset($data['codigo_anterior']);
		$status = (bool)$this->db->insert('empresa_centros_custo', $data);
		echo json_encode(['status' => $status]);
	}

	//--------------------------------------------------------------------

	public function ajax_update()
	{
		$data = $this->input->post();

		if (empty($data['codigo'])) {
			exit(json_encode(['error' => 'O código é obrigatório.']));
		} elseif (strlen($data['codigo']) > 11) {
			exit(json_encode(['error' => 'O código não pode ter mais de 11 caracteres.']));
		}
		if (empty($data['descricao'])) {
			exit(json_encode(['error' => 'A descrição é obrigatória.']));
		} elseif (strlen($data['descricao']) > 255) {
			exit(json_encode(['error' => 'A descrição não pode ter mais de 255 caracteres.']));
		}

		if (empty($data['id_empresa'])) {
			$data['id_empresa'] = $this->session->userdata('empresa');
		}

		$codigoAnterior = $data['codigo_anterior'];
		unset($data['codigo_anterior']);
		$hasData = $this->db
			->get_where('empresa_centros_custo', ['id_empresa' => $data['id_empresa'], 'codigo' => $data['codigo'], 'codigo !=' => $codigoAnterior])
			->num_rows();
		if ($hasData) {
			exit(json_encode(['error' => 'O código já existe em outro cadastro.']));
		}

		$status = (bool)$this->db->update('empresa_centros_custo', $data, ['codigo' => $codigoAnterior]);
		echo json_encode(['status' => $status]);
	}

	//--------------------------------------------------------------------

	public function ajax_delete(string $codigo = null)
	{
		$status = (bool)$this->db->delete('empresa_centros_custo', ['codigo' => $codigo]);
		echo json_encode(['status' => $status]);
	}

	//--------------------------------------------------------------------

	public function ajax_import()
	{
		if (!(isset($_FILES) && !empty($_FILES))) {
			exit(json_encode(['error' => 'Nenhum arquivo para importação foi selecionado.']));
		}
		if (!empty($_FILES['arquivo']['error'])) {
			exit(json_encode(['error' => 'Erro no envio do arquivo. Por favor, tente mais tarde']));
		}

		$config = [
			'upload_path' => './arquivos/csv/',
			'file_name' => utf8_decode($_FILES['arquivo']['name']),
			'allowed_types' => '*',
			'overwrite' => true,
		];

		$this->load->library('upload', $config);

		if (!$this->upload->do_upload('arquivo')) {
			exit(json_encode(['error' => $this->upload->display_errors()]));
		}

		$csv = $this->upload->data();
		$handle = fopen($config['upload_path'] . $csv['file_name'], 'r');

		$labels = [
			'codigo' => 'Código',
			'descricao' => 'Descrição',
		];

		$ordemColunas = array_flip(array_keys($labels));

		$this->load->library('form_validation');

		$ln = 0;
		$validacao = true;
		$html = [];

		$this->db->trans_start();
		$this->db->trans_strict(false);

		$errors = [];
		$idEmpresa = $this->session->userdata('empresa');

		while (($row = fgetcsv($handle, 1850, ';')) !== false) {

			$ln++;
			if ($ln == 1) {
				if (count(array_filter($row)) == count($labels)) {
					$labels = array_combine(array_keys($labels), array_filter($row));
				}
				continue;
			}

			$row = array_pad($row, count($labels), '');
			if (count(array_filter($row)) == 0) {
				$html[] = "Linha $ln: registro não encontrado.<br>";
				continue;
			}


			$row[$ordemColunas['codigo']] = trim($row[$ordemColunas['codigo']]);
			$row[$ordemColunas['descricao']] = trim($row[$ordemColunas['descricao']]);

			$data = [];

			foreach ($ordemColunas as $coluna => $ordem) {
				$valor = utf8_encode(trim($row[$ordem]));
				if (strlen($valor) == 0) {
					$valor = null;
				}
				$data[$coluna] = $valor;
			}

			$this->form_validation->reset_validation();
			$this->form_validation->set_data($data);

			if ($this->validaCsv($labels)) {
				$data['id_empresa'] = $idEmpresa;

				$this->db->db_debug = false;
				$this->db->insert('empresa_centros_custo', $data);
				$error = $this->db->error();
				if ($error['message']) {
					$errors[] = "O registro da linha $ln não pode ser importado.";
				}
				$this->db->db_debug = true;
			} else {
				$html[] = $this->form_validation->error_string("Linha $ln: ");
				$validacao = false;
			}
		}

		fclose($handle);
		$transStatus = $this->db->trans_status();

		$this->db->trans_commit();

		if ($transStatus === false) {
			if ($errors) {
				$errors[] = "Verifique os dados e tente novamente.<br>";
				exit(json_encode(['error' => implode('<br>', $errors)]));
			}
		}

		if (!$validacao) {
			$html = implode('<br>', $html);
			exit(json_encode(['error' => utf8_encode('Erro no registro de alguns arquivos: <br>' . $html)]));
		}

		echo json_encode(['status' => true]);
	}

	private function validaCsv(array $labels): bool
	{
		$validationlang = [
			'required' => 'A coluna %s &eacute; obrigat&oacute;ria.',
			'max_length' => 'A coluna %s n&atilde;o deve conter mais de %s caracteres.',
			'is_natural_no_zero' => 'A coluna %s deve conter apenas n&uacute;meros a partir de zero.',
			'is_unique' => 'A coluna %s cont&eacute;m dado j&aacute; cadastrado em outro registro.',
		];

		$this->form_validation->set_message($validationlang);

		$validationConfig = [
			[
				'field' => 'codigo',
				'label' => $labels['codigo'],
				'rules' => 'required|is_natural_no_zero|max_length[11]|is_unique[empresa_centros_custo.codigo]',
			],
			[
				'field' => 'descricao',
				'label' => $labels['descricao'],
				'rules' => 'required|max_length[255]',
			],
		];

		$this->form_validation->set_rules($validationConfig);

		return $this->form_validation->run();
	}
}
