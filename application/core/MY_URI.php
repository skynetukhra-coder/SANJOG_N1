<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * SANJOG 2.0 Custom URI Handler
 * Resolves URL-encoded folder names (e.g. spaces encoded as %20 in 'SANJOG -2.0')
 * so that CI3 correctly strips base script directories across Windows/Linux Apache environments.
 */
class MY_URI extends CI_URI {

	/**
	 * Parse REQUEST_URI
	 *
	 * Extends CI_URI::_parse_request_uri to support URL-encoded path segments
	 * in directory paths.
	 *
	 * @return	string
	 */
	protected function _parse_request_uri()
	{
		if ( ! isset($_SERVER['REQUEST_URI'], $_SERVER['SCRIPT_NAME']))
		{
			return '';
		}

		$uri = parse_url('http://dummy'.$_SERVER['REQUEST_URI']);
		$query = isset($uri['query']) ? $uri['query'] : '';
		$uri = isset($uri['path']) ? $uri['path'] : '';

		if (isset($_SERVER['SCRIPT_NAME'][0]))
		{
			$script_name = $_SERVER['SCRIPT_NAME'];
			$script_dir = dirname($script_name);
			$raw_script_dir = implode('/', array_map('rawurlencode', explode('/', $script_dir)));
			$raw_script_name = implode('/', array_map('rawurlencode', explode('/', $script_name)));

			if (strpos($uri, $script_name) === 0)
			{
				$uri = (string) substr($uri, strlen($script_name));
			}
			elseif (strpos($uri, $raw_script_name) === 0)
			{
				$uri = (string) substr($uri, strlen($raw_script_name));
			}
			elseif (strpos($uri, $script_dir) === 0)
			{
				$uri = (string) substr($uri, strlen($script_dir));
			}
			elseif (strpos($uri, $raw_script_dir) === 0)
			{
				$uri = (string) substr($uri, strlen($raw_script_dir));
			}
		}

		if (trim($uri, '/') === '' && strncmp($query, '/', 1) === 0)
		{
			$query = explode('?', $query, 2);
			$uri = $query[0];
			$_SERVER['QUERY_STRING'] = isset($query[1]) ? $query[1] : '';
		}
		else
		{
			$_SERVER['QUERY_STRING'] = $query;
		}

		parse_str($_SERVER['QUERY_STRING'], $_GET);

		if ($uri === '/' OR $uri === '')
		{
			return '/';
		}

		return $this->_remove_relative_directory($uri);
	}
}
