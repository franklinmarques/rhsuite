<?php

include_once APPPATH . 'entities/Entity.php';

class EmpresaCentroCusto extends Entity
{
	protected $casts = [
		'codigo' => 'int',
		'id_empresa' => 'int',
		'descricao' => 'string',
	];

	//--------------------------------------------------------------------

}
