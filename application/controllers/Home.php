<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function index()
    {
        $this->config->load('news', TRUE);

        $articles       = $this->config->item('articles', 'news');
        $categories     = $this->config->item('categories', 'news');
        $topics         = $this->config->item('topics', 'news');
        $upcomingEvents = $this->config->item('upcomingEvents', 'news');


        $data['articlesJson'] = json_encode($articles); 


        $data['content'] = $this->load->view('home/index', [
            'articles'       => $articles,
            'categories'     => $categories,
            'topics'         => $topics,
            'upcomingEvents' => $upcomingEvents
        ], true);

        $data['title'] = 'Beranda';

        $this->load->view('layouts/main', $data);
    }
}
