<?php
defined('BASEPATH') or exit('No direct script access allowed');

// load json articles
$json = file_get_contents(APPPATH . 'data/articles.json');
$articles = json_decode($json, true);

// inject full image path
foreach ($articles as &$a) {
	if (!empty($a['image'])) {

		// kalau image dari internet → biarkan
		if (strpos($a['image'], 'http') === 0) {
			$a['image'] = $a['image'];
		}
		// kalau image lokal → arahkan ke assets/img
		else {
			$a['image'] = base_url('assets/img/' . $a['image']);
		}
	}
}

$config['articles'] = $articles;

$config['topics'] = [
	['name' => 'Akademik', 'icon' => 'book-open'],
	['name' => 'Prestasi', 'icon' => 'trophy'],
	['name' => 'Kegiatan', 'icon' => 'calendar'],
	['name' => 'Pendidikan', 'icon' => 'graduation-cap'],
	['name' => 'Others', 'icon' => 'newspaper'],
];

$config['upcomingEvents'] = [];
