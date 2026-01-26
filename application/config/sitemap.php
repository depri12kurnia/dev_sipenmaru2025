<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Default configuration for Sitemap library
$config['sitemap'] = [
    // e.g., base_url() is used by default; set explicitly to override
    'base_url' => 'https://sipenmaru.poltekkesjakarta3.ac.id/',

    'default_changefreq' => 'daily',
    'default_priority'   => 0.5,

    // When true, saves sitemap as gzip (sitemap.xml.gz)
    'gzip'               => true,

    // Where to save sitemap files by default
    'target_path'        => defined('FCPATH') ? FCPATH . 'public' . DIRECTORY_SEPARATOR . 'sitemap.xml' : 'sitemap.xml',
];
