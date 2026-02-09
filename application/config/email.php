<?php

defined('BASEPATH') OR exit('No direct script access allowed');

// Configuração para o ambiente de desenvolvimento (MailHog)
if ($_SERVER['HTTP_HOST'] === 'ame:8890') {
	$config['protocol']  = 'smtp';
	$config['smtp_host'] = 'localhost'; // Ou '127.0.0.1'
	$config['smtp_port'] = 1025;        // Porta padrão do SMTP do MailHog
	$config['smtp_user'] = '';          // MailHog não exige por padrão
	$config['smtp_pass'] = '';          // MailHog não exige por padrão
	$config['mailtype']  = 'html';      // ou 'text'
	$config['charset']   = 'utf-8';
	$config['newline']   = "\r\n";      // Necessário para conformidade SMTP
	$config['crlf']      = "\r\n";
}
