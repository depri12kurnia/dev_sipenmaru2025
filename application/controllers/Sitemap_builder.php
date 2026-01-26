<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sitemap_builder extends CI_Controller
{
    public function index()
    {
        $this->load->library('Sitemap');

        // Build a simple sitemap with a few entries
        $this->sitemap->reset()
            ->addUrl('', 'now', 'daily', 1.0)
            ->addUrl('news', 'now', 'daily', 0.8)
            ->addUrl('pages/about', 'now', 'monthly', 0.4, [
                ['loc' => 'assets/img/about-hero.jpg', 'title' => 'About Hero'],
            ]);

        // Save to default path (public/sitemap.xml)
        $path = $this->sitemap->save();

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['generated' => $path]));
    }

    public function output()
    {
        $this->load->library('Sitemap');

        $this->sitemap->reset()
            ->addUrl('', 'now', 'daily', 1.0)
            ->addUrl('news', 'now', 'daily', 0.8);

        // Directly output XML
        $this->sitemap->output();
    }

    public function index_file()
    {
        $this->load->library('Sitemap');

        // Example of sitemap index linking to multiple sitemap parts
        $files = [
            'sitemap.xml',
            'sitemap-products.xml',
            'sitemap-news.xml',
        ];
        $path = dirname($this->config->item('sitemap')['target_path'] ?? (defined('FCPATH') ? FCPATH . 'public' . DIRECTORY_SEPARATOR . 'sitemap.xml' : 'sitemap.xml'));
        $indexPath = $this->sitemap->saveIndex($files, $path . DIRECTORY_SEPARATOR . 'sitemap_index.xml', 'now');

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['generated_index' => $indexPath]));
    }

    public function generate_full()
    {
        $this->load->library('Sitemap');
        $this->load->model('M_news');
        $this->load->model('M_prodi');
        $this->load->model('M_facilities');
        $this->load->model('M_menu_items');
        $this->load->model('M_menu_categories');

        $this->sitemap->reset();

        $this->sitemap->addUrl('', 'now', 'daily', 1.0);

        $this->sitemap->addUrl('program-studi', 'now', 'weekly', 0.8);
        $prodi_all = $this->M_prodi->get_all_active();
        $jenjangs = [];
        foreach ($prodi_all as $p) {
            if (!empty($p->slug)) {
                $this->sitemap->addUrl('program-studi/' . $p->slug, null, 'monthly', 0.6);
            }
            if (!empty($p->jenjang)) {
                $jenjangs[$p->jenjang] = true;
            }
        }
        foreach (array_keys($jenjangs) as $j) {
            $this->sitemap->addUrl('program-studi/jenjang/' . rawurlencode($j), null, 'weekly', 0.5);
        }
        $this->sitemap->addUrl('program-studi/unggulan', null, 'weekly', 0.6);

        $this->sitemap->addUrl('news', 'now', 'daily', 0.7);
        $total_news = (int)$this->M_news->count_published_news();
        $per_page = 100;
        for ($offset = 0; $offset < $total_news; $offset += $per_page) {
            $news_batch = $this->M_news->get_published_news($per_page, $offset);
            foreach ($news_batch as $n) {
                if (!empty($n->slug)) {
                    $this->sitemap->addUrl('news/' . $n->slug, $n->published_at ?? null, 'monthly', 0.6);
                }
            }
        }

        $this->sitemap->addUrl('facilities', 'now', 'weekly', 0.6);
        $fac_all = $this->M_facilities->get_all_active();
        foreach ($fac_all as $f) {
            if (!empty($f->slug)) {
                $this->sitemap->addUrl('facilities/detail/' . $f->slug, $f->updated_at ?? ($f->created_at ?? null), 'monthly', 0.5);
            }
        }

        $cats = $this->M_menu_categories->get_active_categories();
        foreach ($cats as $cat) {
            if (!empty($cat->slug)) {
                $this->sitemap->addUrl('category/' . $cat->slug, null, 'weekly', 0.4);
            }
        }

        $nav = $this->M_menu_items->get_navbar_structure();
        foreach ($nav as $group) {
            $items = isset($group->items) ? $group->items : [];
            foreach ($items as $item) {
                if (empty($item->slug)) {
                    continue;
                }
                $path = ($group->category_slug === 'tentang-kami') ? ('tentang/' . $item->slug) : ('page/' . $item->slug);
                $this->sitemap->addUrl($path, null, 'monthly', 0.5);
            }
        }

        $this->sitemap->output();
    }
}
