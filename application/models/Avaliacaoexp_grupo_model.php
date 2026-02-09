<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Avaliacaoexp_grupo_model extends MY_Model
{
	protected $table = 'avaliacao_exp_grupos';
	protected $validationRules = [
		'id' => 'required|is_natural_no_zero|max_length[11]',
		'id_modelo' => 'required|is_natural_no_zero|max_length[11]',
		'nome' => 'required|max_length[255]',
		'descricao' => 'required|max_length[65535]',
	];

	//--------------------------------------------------------------------

}
