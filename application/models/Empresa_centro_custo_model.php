<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Empresacentro_custo_model extends MY_Model
{
	protected $table = 'empresa_centros_custo';
	protected $primaryKey = 'codigo';
	protected $useAutoIncrement = false;
	protected $validationRules = [
		'codigo' => 'required|is_natural_no_zero|max_length[11]',
		'id_empresa' => 'required|is_natural_no_zero|max_length[11]',
		'descricao' => 'required|max_length[255]',
	];

	//--------------------------------------------------------------------

}
