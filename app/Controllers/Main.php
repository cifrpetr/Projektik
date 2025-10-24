<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use PhpParser\Node\Stmt\Echo_;
use Psr\Log\LoggerInterface;

class Main extends BaseController
{
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    public function index()
    {
        echo view("main_page");
    }
    public function Postavy()
    {
        echo view("Postavy");
    }
    public function Daberi()
    {
        echo view("Daberi");
    }
    public function NorthBlue()
    {
        echo view("NorthBlue");
    }
    public function Dalsi()
    {
        echo view("Dalsi");
    }
    public function EastBlue()
    {
        echo view("EastBlue");
    }
    public function Novinky()
    {
        echo view("Novinky");
    }
    public function SouthBlue()
    {
        echo view("SouthBlue");
    }
    public function WestBlue()
    {
        echo view("WestBlue");
    }
    public function register()
    {
        echo view("register");
    }
}