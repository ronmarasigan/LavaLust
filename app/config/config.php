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

/*
| -------------------------------------------------------------------
|  Config Files
| -------------------------------------------------------------------
| This file is for setting-up default settings.
|
*/

/*
| -------------------------------------------------------------------
|  Your Own Configs
| -------------------------------------------------------------------
| For easy access on your config, just put them below
| You can simply get configs using config_item() function anywhere
| My Configs:
*/

/*
| -------------------------------------------------------------------
| LavaLust Version
| -------------------------------------------------------------------
*/
$config['version']                 = '4.7.2';

/*
| -------------------------------------------------------------------
| Default Environment
| -------------------------------------------------------------------
| Values: development and production
*/
$config['environment'] = getenv('APP_ENV') ?: 'development';

/*
|--------------------------------------------------------------------------
| Default Timezone
|--------------------------------------------------------------------------
| The default timezone will be used by the date functions of PHP.
|
*/
$config['date_default_timezone'] = 'Asia/Manila';

/*
|--------------------------------------------------------------------------
| Base Site URL
|--------------------------------------------------------------------------
|
| URL to your LavaLust root. Typically this will be your base URL,
| WITH a trailing slash:
|
|	http://example.com/
|
| WARNING: You MUST set this value!
|
*/
$config['base_url'] 				= '';

/*
|--------------------------------------------------------------------------
| Static File Proxies
|--------------------------------------------------------------------------
|
| Enable Static Proxies / Facades
| Static proxies are a way to access classes without having to instantiate
| them. This can be useful for classes that are used frequently, 
| such as the database class or the session class.
|
*/
$config['proxy_enabled']           = FALSE;

/*
|--------------------------------------------------------------------------
| Error Logging Threshold
|--------------------------------------------------------------------------
|
| You can enable error logging by setting a threshold over zero.
|
|	0 = Disables logging
|	1 = Exception and Error Messages
|   2 = Debug
|   3 = All
|
*/
$config['log_threshold']            = 0;
$config['log_dir']                  = ROOT_DIR . 'runtime/logs/';

/*
|--------------------------------------------------------------------------
| Composer auto-loading
|--------------------------------------------------------------------------
|
| Enabling this setting will tell LavaLust to look for a Composer
| package auto-loader script in vendor/autoload.php.
|
|	$config['composer_autoload'] = TRUE;
|
| Or if you have your vendor/ directory located somewhere else, you
| can opt to set a specific path as well:
|
|	$config['composer_autoload'] = '/path/to/vendor/autoload.php';
|
| For more information about Composer, please visit http://getcomposer.org/
|
| Note: This will NOT disable or override the LavaLust-specific
|	autoloading (app/config/autoload.php)
*/
$config['composer_autoload']        = FALSE;

/*
|--------------------------------------------------------------------------
| Allowed URL Characters
|--------------------------------------------------------------------------
|
| This lets you specify which characters are permitted within your URLs.
| When someone tries to submit a URL with disallowed characters they will
| get a warning message.
|
| As a security measure you are STRONGLY encouraged to restrict URLs to
| as few characters as possible.  By default only these are allowed: a-z 0-9~%.:_-
|
| Leave blank to allow all characters -- but only if you are insane.
|
| The configured value is actually a regular expression character group
| and it will be executed as: ! preg_match('/^[<permitted_uri_chars>]+$/i
|
| DO NOT CHANGE THIS UNLESS YOU FULLY UNDERSTAND THE REPERCUSSIONS!!
|
*/
$config['permitted_uri_chars']		= 'a-z 0-9~%.:_\-';

/*
|--------------------------------------------------------------------------
| Default Character Set
|--------------------------------------------------------------------------
|
| This config will be use html_escape function
|
*/
$config['charset']					= 'UTF-8';

/*
|--------------------------------------------------------------------------
| Error Views Directory Path
|--------------------------------------------------------------------------
|
| app/views/errors/ directory.  Use a full server path with trailing slash.
|
*/
$config['error_view_path']         	= '';

/*
|--------------------------------------------------------------------------
| 404 Error Overide
|--------------------------------------------------------------------------
|
| $config['404_override'] is use if you want to add custom 404 error page.
|
|	example: $confg['404_override'] = 'default/404'
|
|	if you have 'default folder' and '404.php file' inside error folder in view
|
*/
$config['404_override']       	    = '';

/*
|--------------------------------------------------------------------------
| Default Language
|--------------------------------------------------------------------------
|
| This determines which set of language files should be used. Make sure
| there is an available translation if you intend to use something other
| than en-US.
|
*/
$config['language'] 				= 'en-US';

/*
|--------------------------------------------------------------------------
| Sub-class Prefix
|--------------------------------------------------------------------------
|
| This lets you specify which prefix should be used for your custom classes.
| For example, if you have a class named MY_Controller, you would set this to 'MY_'.
|
*/
$config['subclass_prefix']          = 'MY_';

/*
|--------------------------------------------------------------------------
| Session
|--------------------------------------------------------------------------
|
| Settings for sessions
| $config['sess_save_path'] will get the session save path form php.ini
| if empty.
| sess_driver default: file
| sess_driver options: file, database
|
|--------------------------------------------------------------------------
*/
$config['sess_driver']             = 'file';
$config['sess_table']              = 'sessions';
$config['sess_cookie_name']        = 'LLSession';
$config['sess_expiration']         = 7200;
$config['sess_save_path']          = '';
$config['sess_match_ip']           = FALSE;
$config['sess_match_fingerprint']  = FALSE;
$config['sess_time_to_update']     = 300;
$config['sess_regenerate_destroy'] = FALSE;
$config['sess_expire_on_close']    = FALSE;
$config['max_invalid_attempts']    = 5;
$config['invalid_window']          = 600;
$config['lock_duration_invalid']   = 900;
$config['max_session_creations']   = 10;
$config['creation_window']         = 60;
$config['lock_duration_creation']  = 120;
$config['security_file']           = '';
$config['sess_inactivity_timeout'] = 1800;
$config['session_hmac_secret']     = getenv('APP_KEY') ?: '';

/*
|--------------------------------------------------------------------------
| Cookies
|--------------------------------------------------------------------------
|
|Settings for cookies.
|
|--------------------------------------------------------------------------
*/
$config['cookie_prefix']           = '';
$config['cookie_domain']           = '';
$config['cookie_path']             = '/';
$config['cookie_secure']           = FALSE;
$config['cookie_expiration']       = 86400;
$config['cookie_httponly']         = FALSE;
$config['cookie_samesite']         = 'Strict';

/*
|--------------------------------------------------------------------------
| Cache
|--------------------------------------------------------------------------
|
| Settings for Cache
| Set your cache directory and cache expiration time here
| Default:
|   $config['cache_dir'] = 'runtime/cache/';
|   $config['cache_default_expires'] = 0;
|
|--------------------------------------------------------------------------
*/
$config['cache_driver']            = 'php';
$config['cache_dir']               = '';
$config['cache_default_expires']   = 0;
$config['lock_lock_timeout']       = 5;
$config['lock_lock_sleep']         = 100000;
$config['cache_default_expires']   = 0;

/*
|--------------------------------------------------------------------------
| Encryption Key
|--------------------------------------------------------------------------
|
| If you use the Encryption class, you must set an encryption key.
| If you use csrf protection, you are highly encouraged to set an encryption key.
|
|
*/
$config['encryption_key']           = getenv('APP_KEY') ?: '';

/*
|--------------------------------------------------------------------------
| Soft Delete
|--------------------------------------------------------------------------
|
| If you use the Model class, you can set the default soft delete column name here.
|
| Default:
|   $config['soft_delete']  = FALSE;
|   $config['soft_delete_column'] = 'deleted_at;
|
*/
$config['soft_delete']              = FALSE;
$config['soft_delete_column']       = 'deleted_at';

/*
|--------------------------------------------------------------------------
| Created At and Updated At Column
|--------------------------------------------------------------------------
| If you use the Model class, you can set the default created at and updated at column name here.
| Default:
|   $config['created_at_column'] = 'created_at';
|   $config['updated_at_column'] = 'updated_at';
|
*/
$config['timestamps']               = FALSE;
$config['created_at_column']        = 'created_at';
$config['updated_at_column']        = 'updated_at';

/*
|--------------------------------------------------------------------------
| Cross Site Request Forgery
|--------------------------------------------------------------------------
| Enables a CSRF cookie token to be set. When set to TRUE, token will be
| checked on a submitted form. If you are accepting user data, it is strongly
| recommended CSRF protection be enabled.
|
| 'csrf_exclude_uris' = Array of uris that will not go throught protection
| 'csrf_token_name' = The token name
| 'csrf_cookie_name' = The cookie name
| 'csrf_expire' = The number in seconds the token should expire.
*/
$config['csrf_protection']         = FALSE;
$config['csrf_exclude_uris']       = array();
$config['csrf_token_name']         = 'csrf_test_name';
$config['csrf_cookie_name']        = 'csrf_cookie_name';
$config['csrf_expire']             = 7200;
$config['csrf_regenerate']         = FALSE;

/*
|--------------------------------------------------------------------------
| Security Headers
|--------------------------------------------------------------------------
| Settings for Security Headers
| Default:
|   $config['security_headers'] = [
|       'script_src' => ['https://cdn.jsdelivr.net', 'https://cdnjs.cloudflare.com'],
|       'style_src'  => ['https://cdn.jsdelivr.net', 'https://fonts.googleapis.com'],
|       'font_src'   => ['https://fonts.gstatic.com'],
|       'cors' => [
|           'allowed_origins' => ['https://myfrontend.example.com'],
|           'credentials'     => false,   // Bearer tokens don't need it
|       ],
|   ];
|
*/
$config['security_headers'] = [
    // ── CSP ──
    'csp_enabled' => false,

    // ── CSP sources ──
    'script_src'  => ['https://cdn.jsdelivr.net', 'https://cdnjs.cloudflare.com'],
    'style_src'   => ['https://cdn.jsdelivr.net', 'https://fonts.googleapis.com'],
    'font_src'    => ['https://fonts.gstatic.com'],
    'img_src'     => [],
    'connect_src' => [],
    'frame_src'   => [],
    
    // ── CSP rollout ──
    'csp_report_only' => false,
    'report_uri'      => '',

    // ── CSP strictness ──
    'allow_inline_style_attr'  => true,
    'allow_inline_script_attr' => false,

    // ── Transport ──
    'hsts_max_age'    => 31536000,
    'hsts_subdomains' => true,
    'trust_proxy'     => false,

    // ── Browser features ──
    'permissions_policy' => 'geolocation=(), microphone=(), camera=(), payment=(), usb=(), '
                          . 'bluetooth=(), serial=(), accelerometer=(), gyroscope=(), magnetometer=()',
    'referrer_policy'    => 'strict-origin-when-cross-origin',
    'coop'               => 'same-origin',

    // ── API ──
    'api_max_body' => 1048576,
    'cors' => [
        'allowed_origins' => [],
        'credentials'     => false,
        'methods'         => 'GET, POST, PUT, PATCH, DELETE, OPTIONS',
        'headers'         => 'Authorization, Content-Type, X-Requested-With',
        'max_age'         => 600,
    ],

    // ── Other ──
    'frame_ancestors' => "'none'",
    'extra_headers'   => [],
];
?>
