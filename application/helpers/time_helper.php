<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('secToTime')) {

	/**
	 * Converte segundos em horas
	 *
	 * @param $timestamp
	 * @param $mostrarSecs
	 * @return mixed|string
	 */
	function secToTime($timestamp = '', $mostrarSecs = true)
	{
		if (strlen($timestamp) == 0) {
			return $timestamp;
		}

		$seconds = intval($timestamp); //Converte para inteiro
		$negative = $seconds < 0 ? '-' : ''; //Verifica se é um valor negativo

		if ($negative) {
			$seconds = -$seconds; //Converte o negativo para positivo para poder fazer os calculos
		}

		$hours = floor($seconds / 3600);
		$mins = floor(($seconds - ($hours * 3600)) / 60);

		if (!$mostrarSecs) {
			return $negative . sprintf('%02d:%02d', $hours, $mins);
		}

		$secs = floor($seconds % 60);

		return $negative . sprintf('%02d:%02d:%02d', $hours, $mins, $secs);
	}
}

if (!function_exists('timeToSec')) {

	/**
	 * Converte horas em segundos
	 *
	 * @param $time
	 * @return int
	 */
	function timeToSec($time = ''): int
	{
		if (strlen($time) == 0) {
			return 0;
		}

		$negative = strpos($time, '-') !== false ? -1 : 1; //Verifica se é um valor negativo
		$arrTime = explode(':', $time);
		$horas = intval($arrTime[0] ?? 0) * 3600;
		$minutos = intval($arrTime[1] ?? 0) * 60;
		$segundos = intval($arrTime[2] ?? 0);

		if ($horas < 0) {
			return $horas - $minutos - $segundos;
		}

		return ($horas + $minutos + $segundos) * ($negative);
	}
}

if (!function_exists('timeSimpleFormat')) {

	/**
	 * Remove os segundos de uma string de horas
	 * Substitui a sequência de funções timeToSec e secToTime
	 *
	 * @param $datetime
	 * @return mixed|string
	 */
	function timeSimpleFormat($datetime = '')
	{
		if (strlen($datetime) == 0) {
			return $datetime;
		}

		$time = explode(' ', $datetime);

		$arrTime = explode(':', $time[1] ?? $time[0]);

		$data = array_slice($arrTime, 0, 2);

		return implode(':', $data);
	}
}
