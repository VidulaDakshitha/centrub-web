<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends Front_Controller
{
    function __construct()
    {
        parent::__construct();
    }
    
    public function error(){
        $d['today'] = date('Y-m-d');
        $this->view('404', $d);
    }

    public function index()
    {
        $d['today'] = date('Y-m-d');
        $this->view('index', $d);
    }

    public function contact()
    {
        $d['today'] = date('Y-m-d');
        $this->view('contact-us', $d);
    }
    
    public function crew_management()
    {
        $d['today'] = date('Y-m-d');
        $this->view('crew_management', $d);
    }
    
    public function csdp()
    {
        $d['today'] = date('Y-m-d');
        $this->view('csdp', $d);
    }
    public function cztp()
    {
        $d['today'] = date('Y-m-d');
        $this->view('cztp', $d);
    }
    public function ccp()
    {
        $d['today'] = date('Y-m-d');
        $this->view('ccp', $d);
    }
    
    public function ship_broking()
    {
        $d['today'] = date('Y-m-d');
        $this->view('ship_broking', $d);
    }
    
    public function trading()
    {
        $d['today'] = date('Y-m-d');
        $this->view('trading', $d);
    }
}
