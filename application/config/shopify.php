<?php defined('BASEPATH') OR exit('No direct script access allowed');

// App Shopify Partners
// $config['shopify_api_key']     = 'b0793be71fe6a9dcdb7ce7246f736ce9';
// $config['shopify_api_secret']  = '7451858cc9920a3e56b8b0fcaa744b6c';

// App oficial
$config['shopify_api_key']     = 'a839ba5ce7dc22792b59609c41c572cc';
$config['shopify_api_secret']  = '0985fea157cc35706fac9e63a04c2d39';

$config['shopify_scopes'] = 'read_products,write_products,read_orders';
$config['shopify_redirect_uri'] = 'https://simply-engaging-jaybird.ngrok-free.app/shopify/callback';
$config['shopify_api_version'] = '2025-07';

// URL para consumir 
$config['oidc_issuer'] = 'https://accounts.shopify.com';
$config['oidc_jwks_uri'] = 'https://accounts.shopify.com/oauth/discovery/keys';