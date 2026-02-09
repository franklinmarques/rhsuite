<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

if (!function_exists('numberFormat')) {

	/**
	 * Converte formato numérico internacional para formato numérico nacional
	 *
	 * @param $number
	 * @param $fixedDecimalDigits
	 * @return array|false|int|string|string[]|null
	 */
	function numberFormat($number, $fixedDecimalDigits = true)
	{
		if (strlen($number) == 0) {
			return null;
		}
		if (filter_var($number, FILTER_VALIDATE_FLOAT) == false) {
			return false;
		}
		if ($fixedDecimalDigits == false) {
			$number += 0;
		}
		return str_replace('.', ',', $number);
	}

}

if (!function_exists('priceFormat')) {

	/**
	 * Converte formato numérico internacional para formato moeda nacional
	 *
	 * @param $number
	 * @param $decimals
	 * @return false|string|null
	 */
	function priceFormat($number, $decimals = 2)
	{
		if (strlen($number) == 0) {
			return null;
		}
		if (filter_var($number, FILTER_VALIDATE_FLOAT) == false) {
			return false;
		}
		return number_format((float)$number, $decimals, ',', '.');
	}

}

if (!function_exists('strToFloat')) {

	/**
	 * Converte formato numérico nacional para internacional
	 *
	 * @param string $str
	 * @return float|null
	 */
	function strToFloat(string $str)
	{
		if (strlen($str) == 0) {
			return null;
		}
		$str = str_replace(['.', ','], ['', '.'], $str);
		return (float)$str;
	}

}

if (!function_exists('dateFormat')) {

	/**
	 * Converte YYYY-MM-DD para DD/MM/YYYY
	 *
	 * @param string|null $datestr
	 * @return false|string|null
	 */
	function dateFormat(?string $datestr = null)
	{
		if (strlen($datestr) == 0) {
			return null;
		}
		$date = date_create_from_format('Y-m-d', $datestr);
		if ($date === false or date_get_last_errors()['warning_count'] or date_get_last_errors()['error_count']) {
			return false;
		}
		return $date->format('d/m/Y');;
	}

}

if (!function_exists('datetimeFormat')) {

	/**
	 * Converte YYYY-MM-DD HH:II:SS para DD/MM/YYYY HH:II:SS
	 *
	 * @param string|null $datetimestr
	 * @param bool $returnTime
	 * @param $returnSeconds
	 * @return false|string|null
	 */
	function datetimeFormat(?string $datetimestr = null, bool $returnTime = false, $returnSeconds = false)
	{
		if (strlen($datetimestr) == 0) {
			return null;
		}
		$datetime = date_create_from_format('Y-m-d H:i:s', $datetimestr);
		if ($datetime === false or date_get_last_errors()['warning_count'] or date_get_last_errors()['error_count']) {
			return false;
		}
		if ($returnTime) {
			if ($returnSeconds) {
				return $datetime->format('d/m/Y H:i:s');
			}
			return $datetime->format('d/m/Y H:i');
		}

		return $datetime->format('d/m/Y');;
	}

}

if (!function_exists('strToDate')) {

	/**
	 * Converte DD/MM/YYYY para YYYY-MM-DD
	 *
	 * @param string|null $datestr
	 * @param string|null $timestr
	 * @return false|string|null
	 */
	function strToDate(?string $datestr = null, ?string $timestr = null)
	{
		if (strlen($datestr) == 0) {
			return null;
		}
		if (is_null($timestr)) {
			$datetime = date_create_from_format('d/m/Y', $datestr);
		} else {
			$time = strrev(str_pad(strrev($timestr), 8, '00:00:00', STR_PAD_LEFT));
//            $time = str_pad($timestr, 8, '00:00:00', STR_PAD_LEFT);
//            print_r($time);exit;
			$datetime = date_create_from_format('d/m/Y H:i:s', $datestr . ' ' . $time);
		}
		if ($datetime === false or date_get_last_errors()['warning_count'] or date_get_last_errors()['error_count']) {
			return false;
		}
		if (is_null($timestr)) {
			return $datetime->format('Y-m-d');
		}
		return $datetime->format('Y-m-d H:i:s');
	}

}

if (!function_exists('strToDatetime')) {

	/**
	 * Converte DD/MM/YYYY HH:II:SS para YYYY-MM-DD HH:II:SS
	 *
	 * @param string|null $datetimestr
	 * @return false|string|null
	 */
	function strToDatetime(?string $datetimestr = null)
	{
		$datetime = explode(' ', $datetimestr);
		return strToDate($datetime[0] ?? '', $datetime[1] ?? null);
	}
}
