<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Main::index');
$routes->get("Postavy","Main::Postavy");
$routes->get("Daberi","Main::Daberi");
$routes->get("NorthBlue","Main::NorthBlue");
$routes->get("WestBlue","Main::WestBlue");
$routes->get("EastBlue","Main::EastBlue");
$routes->get("SouthBlue","Main::SouthBlue");
$routes->get("Dalsi","Main::Dalsi");
$routes->get("Novinky","Main::Novinky");
$routes->get("register","Main::register");