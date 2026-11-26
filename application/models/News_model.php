<?php
class News_model extends CI_Model {

    public function getCategories()
    {
        return ["All","Newest","Popular","Blog","Kegiatan Tahunan"];
    }

    public function getTopics()
    {
        return [
            ["name"=>"Akademik"],
            ["name"=>"Olahraga"],
            ["name"=>"Others"]
        ];
    }

    public function getArticles()
    {
        return include(APPPATH . "data/articles.php");
    }

    public function getArticleById($id)
    {
        foreach ($this->getArticles() as $a) {
            if ($a['id'] == $id) return $a;
        }
        return null;
    }

    public function getArticleBySlug($slug)
    {
        foreach ($this->getArticles() as $a) {
            if ($a['slug'] == $slug) return $a;
        }
        return null;
    }
}
