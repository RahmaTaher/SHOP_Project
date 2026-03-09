<?php

use App\Kernel;

$cacert = dirname(__DIR__).'/config/certs/cacert.pem';
if (is_file($cacert)) {
    // Force curl/openssl to use the bundled CA file to avoid runtime warnings on Windows.
    ini_set('curl.cainfo', $cacert);
    ini_set('openssl.cafile', $cacert);
}

require_once dirname(__DIR__).'/vendor/autoload_runtime.php';

return function (array $context) {
    return new Kernel($context['APP_ENV'], (bool) $context['APP_DEBUG']);
};
