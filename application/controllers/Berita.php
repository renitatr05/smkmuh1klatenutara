<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Berita extends CI_Controller {

    private $articles = [];
    private $topics = [];

    public function __construct()
    {
        parent::__construct();

        $path = APPPATH . 'data/articles.json';

        if (!file_exists($path)) {
            show_error("File JSON tidak ditemukan di: " . $path);
        }

        $json = file_get_contents($path);
        $this->articles = json_decode($json, true) ?? [];

        $this->topics = [
            ["name" => "Akademik", "icon" => "BookOpen"],
            ["name" => "Olahraga", "icon" => "Trophy"],
            ["name" => "Others", "icon" => "Layers"]
        ];
    }

    public function index()
    {
        $data['title'] = 'Berita';

        $data['content'] = $this->load->view('berita/index', [
            'articles' => $this->articles
        ], true);

        $this->load->view('layouts/main', $data);
    }

    public function detail($id)
    {
        $article = null;

        foreach ($this->articles as $a) {
            if ($a['id'] == $id) {
                $article = $a;
                break;
            }
        }
        $data['articlesJson'] = json_encode($this->articles);


        if (!$article) show_404();

        $data['title'] = $article['title'];

        $data['content'] = $this->load->view('berita/detail', [
            'article'  => $article,
            'articles' => $this->articles,
            'topics'   => $this->topics
        ], true);
        

        $this->load->view('layouts/main', $data);
    }
}
