<?php

if (!function_exists('pmbm_env_or_default')) {
	function pmbm_env_or_default($key, $default = '')
	{
		$value = getenv($key);
		return ($value === false || $value === '') ? $default : $value;
	}
}

return array(
	'hostname' => pmbm_env_or_default('PMBM_DB_HOST', 'localhost'),
	'port' => pmbm_env_or_default('PMBM_DB_PORT', '3306'),
	'username' => pmbm_env_or_default('PMBM_DB_USER', 'root'),
	'password' => pmbm_env_or_default('PMBM_DB_PASS', ''),
	'database' => pmbm_env_or_default('PMBM_DB_NAME', 'pmbm_man'),
	'dbdriver' => pmbm_env_or_default('PMBM_DB_DRIVER', 'mysqli'),
	'char_set' => pmbm_env_or_default('PMBM_DB_CHARSET', 'utf8'),
	'dbcollat' => pmbm_env_or_default('PMBM_DB_COLLATION', 'utf8_general_ci')
);
