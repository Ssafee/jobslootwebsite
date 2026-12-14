<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

foreach (array_keys(\Config\Website::POLICIES) as $slug) {
    $routes->get($slug, 'Home::policy/' . $slug);
}
