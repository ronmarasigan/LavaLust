<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
/**
 * ------------------------------------------------------------------
 * LavaLust - an opensource lightweight PHP MVC Framework
 * ------------------------------------------------------------------
 *
 * MIT License
 *
 * Copyright (c) 2020 Ronald M. Marasigan
 *
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 *
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 *
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 *
 * @package LavaLust
 * @author Ronald M. Marasigan <ronald.marasigan@yahoo.com>
 * @since Version 1
 * @link https://github.com/ronmarasigan/LavaLust
 * @license https://opensource.org/licenses/MIT MIT License
 */

if ( ! function_exists('base_url'))
{
	/**
	 * Get the base url
	 *
	 * @param string|array $uri
	 * @param string|null $protocol
	 * @return string
	 */
	function base_url($uri = '', $protocol = null)
	{
		$base_url = rtrim(filter_var(BASE_URL ?? '', FILTER_SANITIZE_URL), '/');

		if ($protocol !== null) {
			$base_url = preg_replace('#^https?://#i', rtrim($protocol, ':/') . '://', $base_url);
		}

		if (empty($uri)) {
			return $base_url . '/';
		}

		if (is_array($uri)) {
			$uri = implode('/', array_map('trim', $uri));
		}

		$uri = ltrim(trim((string) $uri), '/');

		$uri = preg_replace('/[^a-zA-Z0-9\/\-\._~]/', '', $uri);

		return $base_url . '/' . $uri;
	}
}

if ( ! function_exists('site_url'))
{
	/**
	 * Get the site url
	 *
	 * @param string|array $uri
	 * @param string|null $protocol
	 * @return string
	 */
	function site_url($uri = '', $protocol = null)
	{
		$base_url = rtrim(filter_var(BASE_URL ?? '', FILTER_SANITIZE_URL), '/');

		if ($protocol !== null) {
			$base_url = preg_replace('#^https?://#i', rtrim($protocol, ':/') . '://', $base_url);
		}

		if (empty($uri)) {
			return $base_url . '/';
		}

		if (is_array($uri)) {
			$uri = implode('/', array_map('trim', $uri));
		}

		$uri = ltrim(trim((string) $uri), '/');

		return $base_url . '/' . $uri;
	}

}

if ( ! function_exists('redirect'))
{
    /**
     * Redirect using header(), with a meta/JS fallback and open-redirect guard.
     *
     * @param string  $uri
     * @param boolean $permanent
     * @param boolean $exit
     * @return void
     */
    function redirect($uri = '', $permanent = false, $exit = true)
    {
        $uri = is_string($uri) ? trim($uri) : '';
        $uri = str_replace(array("\r", "\n", "\0"), '', $uri);

        if ( ! preg_match('#^https?://#i', $uri))
        {
            $uri = ltrim($uri, '/');
            $uri = site_url($uri);
        }

        $uri = str_replace(array("\r", "\n", "\0"), '', $uri);

        if ( ! headers_sent())
        {
            header('Location: ' . $uri, true, $permanent ? 301 : 302);
            header('X-Redirect-By: PHP');
        }
        else
        {
            $safe = htmlspecialchars($uri, ENT_QUOTES, 'UTF-8');
            echo '<meta http-equiv="refresh" content="0;url=' . $safe . '">';
            echo '<script>window.location.replace(' . json_encode($uri) . ');</script>';
            echo '<noscript><a href="' . $safe . '">Continue</a></noscript>';
        }

        if ($exit)
        {
            exit;
        }
    }
}

if ( ! function_exists('load_js'))
{
	/**
	 * Use to load of Javascript
	 *
	 * @param array $paths
	 * @return void
	 */
	function load_js($paths)
	{
		foreach ($paths as $path)
		{
			echo '<script src="' . base_url() . $path . '.js"></script>' . "\r\n";
		}
	}
}

if ( ! function_exists('load_css'))
{
	/**
	 * Use to load of Javascript
	 *
	 * @param array $paths
	 * @return void
	 */
	function load_css($paths)
	{
		foreach ($paths as $path)
		{
			echo '<link rel="stylesheet" href="' . base_url() . $path . '.css" type="text/css" />' . "\r\n";
		}
	}
}

if ( ! function_exists('active'))
{
	/**
	 * Active class for URL
	 *
	 * @param string $currect_page
	 * @return void
	 */
	function active($currect_page, $css_class = 'active')
	{
		$uri_array = explode('/', rtrim(strtok($_SERVER["REQUEST_URI"], '?'), '/'));

		$url_array = explode('/', trim(preg_replace('(^https?://)', '', BASE_URL), '/'));

		$folder_index = array_search(end($url_array), array_values($uri_array));

		$url = implode('/', array_slice($uri_array, $folder_index + 1));

		if ($currect_page == explode('/', $url)[0] || $currect_page == $url) {
			echo $css_class;
		}
	}
}

if ( ! function_exists('segment'))
{
	/**
	 * URI Segment
	 *
	 * @param  int $seg	URI Segment
	 * @return int
	 */
	function segment($seg)
	{
		$parts = is_int($seg) ? explode('/', $_SERVER['REQUEST_URI']) : FALSE;
	    return isset($parts[$seg]) ? $parts[$seg] : false;
	}
}


?>