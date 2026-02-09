<?php

include_once APPPATH . 'entities/Entity.php';

class AvaliacaoexpGrupo extends Entity
{
	protected $casts = [
		'id' => 'int',
		'id_modelo' => 'int',
		'nome' => 'string',
		'descricao' => 'string',
	];

	//--------------------------------------------------------------------

}
