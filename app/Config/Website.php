<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Website extends BaseConfig
{
    // Set a verified public launch URL here or via website.webUrl, etc. in .env.
    public string $webUrl = '';
    public string $androidUrl = '';
    public string $iosUrl = '';

    public const POLICIES = [
        'privacy-policy' => 'Privacy policy',
        'data-deletion' => 'Data deletion',
        'terms-and-conditions' => 'Terms and conditions',
    ];
}
