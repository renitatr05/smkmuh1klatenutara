<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends CI_Controller
{
    public function index()
    {
        $data['title'] = 'Profil Sekolah';
        $data['content'] = $this->load->view('profil/index', [], true);

        $this->load->view('layouts/main', $data);
    }

    public function identitas_sekolah()
    {
        $data['title'] = 'Identitas Sekolah';
        $data['content'] = $this->load->view('profil/identitas-sekolah', [], true);

        $this->load->view('layouts/main', $data);
    }

    public function visi_misi()
    {
        $data['title'] = 'Visi dan Misi';
        $data['content'] = $this->load->view('profil/visi-misi', [], true);

        $this->load->view('layouts/main', $data);
    }

    public function struktur_organisasi()
    {
        $data['title'] = 'Struktur Organisasi';
        $data['content'] = $this->load->view('profil/struktur-organisasi', [], true);

        $this->load->view('layouts/main', $data);
    }

    public function ismuba()
    {
        $data['title'] = 'ISMUBA';
        $data['content'] = $this->load->view('profil/ismuba', [], true);

        $this->load->view('layouts/main', $data);
    }

    public function kegiatan()
    {
        $data['title'] = 'Kegiatan';
        $data['content'] = $this->load->view('profil/kegiatan', [], true);

        $this->load->view('layouts/main', $data);
    }

    public function bkk()
    {
        $data['title'] = 'BKK';
        $data['content'] = $this->load->view('profil/bkk', [], true);

        $this->load->view('layouts/main', $data);
    }

    public function kesiswaan()
    {
        $data['title'] = 'Kesiswaan';
        $data['content'] = $this->load->view('profil/kesiswaan', [], true);

        $this->load->view('layouts/main', $data);
    }
}