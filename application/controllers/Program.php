<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Program extends CI_Controller
{
    public function index()
    {
        $data['title'] = 'Program Keahlian';
        $data['content'] = $this->load->view('program/index', [], true);

        $this->load->view('layouts/main', $data);
    }

    public function tkj()
    {
        $data['title'] = 'Teknik Komputer dan Jaringan';
        $data['content'] = $this->load->view('program/tkj', [], true);

        $this->load->view('layouts/main', $data);
    }

    public function permesinan()
    {
        $data['title'] = 'Teknik Permesinan';
        $data['content'] = $this->load->view('program/permesinan', [], true);

        $this->load->view('layouts/main', $data);
    }

    public function listrik()
    {
        $data['title'] = 'Teknik Instalasi Tenaga Listrik';
        $data['content'] = $this->load->view('program/listrik', [], true);

        $this->load->view('layouts/main', $data);
    }

    public function tkp()
    {
        $data['title'] = 'Teknik Konstruksi dan Perumahan';
        $data['content'] = $this->load->view('program/tkp', [], true);

        $this->load->view('layouts/main', $data);
    }

    public function bangunan()
    {
        $data['title'] = 'Desain Pemodelan dan Informasi Bangunan';
        $data['content'] = $this->load->view('program/bangunan', [], true);

        $this->load->view('layouts/main', $data);
    }

    public function rpl()
    {
        $data['title'] = 'Rekayasa Perangkat Lunak';
        $data['content'] = $this->load->view('program/rpl', [], true);

        $this->load->view('layouts/main', $data);
    }
}