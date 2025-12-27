<?php

$config = Stonework_Configuration::instance();
$config->site_name = 'Texas Drafting Company';
$config->site_key = 'texasdraftingcompany';
$config->site_domain = 'texasdraftingcompany.com';
$config->site_mailing_address = '<address></address>';
$config->site_year = '2009';
$config->site_author = 'Stan Carver II,Blake McCollom';
$config->site_email_address = 'webmaster@'.$config->site_domain;
$config->site_favicon = 'http://www.a1webconsulting.com/favicon.ico';
$config->site_phone = '469-855-3958';
// TODO: This google_map_key is temporary. Need texasdraftingcompany.com key.
$config->google_map_key = 'ABQIAAAAxQtNSvhEK8j4dd4db642HBQ_SIjP19XA4g7c1SwOK1u5f854ZxSahBhbTwFLa-RDzvH2sMFhzWnQhA';
$config->google_analytic = '';

$config->smtp = array(
	'host' => 'localhost',
	'port' => 2525,
	'auth' => false,
	'username' => '',
	'password' => '',
	'sender' => $config->site_email_address,
	'default_subject' => 'Message from '.$config->site_name,
);
unset($config);