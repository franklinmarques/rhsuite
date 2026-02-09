<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('uploadConfig')) {

	/**
	 * Configura arquivos para upload em diretórios específicos
	 *
	 * @param $file
	 * @param $path
	 * @return array|false
	 */
	function uploadConfig($file = '', $path = '')
	{
		if (!isset($_FILES[$file])) {
			return false;
		}

		$config = [];

		switch ($path) {
			case 'emails':
				$config['upload_path'] = './imagens/emails/';
				$config['allowed_types'] = 'gif|jpg|png';
				break;
			case 'usuarios':
				$config['upload_path'] = './imagens/usuarios/';
				$config['allowed_types'] = 'gif|jpg|png';
				break;
			case 'sql':
			case 'ftp':
				$config['upload_path'] = './arquivos/usuarios/';
				$config['allowed_types'] = 'sql';
				break;
			case 'empresa-docs':
			case 'csv':
				$config['upload_path'] = './arquivos/usuarios/';
				$config['allowed_types'] = '*';
				break;
			case 'documentos':
				$config['upload_path'] = './arquivos/usuarios/';
				$config['allowed_types'] = 'pdf';
				break;
			case 'media':
			case 'pdf':
			case 'temp':
			case 'videos':
			case 'laudos':
				$config['upload_path'] = './arquivos/usuarios/';
				$config['allowed_types'] = 'gif|jpg|png';
				break;
			default:
				return false;
		}
		return $config;
	}
}
