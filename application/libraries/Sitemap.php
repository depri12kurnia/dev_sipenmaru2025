<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sitemap
{
    protected $CI;
    protected $baseUrl;
    protected $items = [];
    protected $defaultChangefreq = 'daily';
    protected $defaultPriority = 0.5;
    protected $useGzip = false;
    protected $targetPath;

    public function __construct(array $params = [])
    {
        $this->CI = &get_instance();

        // Load defaults from config if present
        if (method_exists($this->CI, 'load')) {
            $this->CI->load->helper('url');
            $this->CI->load->config('sitemap', true);
        }
        $cfg = is_object($this->CI) ? $this->CI->config->item('sitemap') : [];
        if (!is_array($cfg)) {
            $cfg = [];
        }

        $this->baseUrl = isset($params['base_url']) ? rtrim($params['base_url'], '/') : rtrim(base_url(), '/');
        $this->defaultChangefreq = $params['default_changefreq'] ?? ($cfg['default_changefreq'] ?? $this->defaultChangefreq);
        $this->defaultPriority   = $params['default_priority']   ?? ($cfg['default_priority']   ?? $this->defaultPriority);
        $this->useGzip           = (bool)($params['gzip']        ?? ($cfg['gzip']              ?? $this->useGzip));

        $defaultTarget = defined('FCPATH') ? FCPATH . 'public' . DIRECTORY_SEPARATOR . 'sitemap.xml' : 'sitemap.xml';
        $this->targetPath        = $params['target_path']        ?? ($cfg['target_path']        ?? $defaultTarget);
    }

    public function setBaseUrl(string $url)
    {
        $this->baseUrl = rtrim($url, '/');
        return $this;
    }

    public function reset()
    {
        $this->items = [];
        return $this;
    }

    /**
     * Add a URL entry to the sitemap.
     * @param string $loc Relative or absolute URL
     * @param mixed $lastmod Timestamp|DateTime|string|null
     * @param string|null $changefreq daily|weekly|monthly|... (optional)
     * @param float|null $priority 0.0 - 1.0 (optional)
     * @param array $images Array of image entries: [ ['loc' => 'path/to.jpg', 'caption' => '...', 'title' => '...'], ... ]
     */
    public function addUrl(string $loc, $lastmod = null, ?string $changefreq = null, ?float $priority = null, array $images = [])
    {
        if (stripos($loc, 'http') !== 0) {
            $loc = $this->baseUrl . '/' . ltrim($loc, '/');
        }
        $this->items[] = [
            'loc'        => $loc,
            'lastmod'    => $this->formatDate($lastmod),
            'changefreq' => $changefreq ?: $this->defaultChangefreq,
            'priority'   => is_null($priority) ? $this->defaultPriority : $priority,
            'images'     => $images,
        ];
        return $this;
    }

    /** Build the sitemap XML string */
    public function buildXml(): string
    {
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $urlset = $dom->createElement('urlset');
        $urlset->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $urlset->setAttribute('xmlns:image', 'http://www.google.com/schemas/sitemap-image/1.1');

        foreach ($this->items as $it) {
            $url = $dom->createElement('url');
            $url->appendChild($dom->createElement('loc', $it['loc']));

            if (!empty($it['lastmod'])) {
                $url->appendChild($dom->createElement('lastmod', $it['lastmod']));
            }
            if (!empty($it['changefreq'])) {
                $url->appendChild($dom->createElement('changefreq', $it['changefreq']));
            }
            if ($it['priority'] !== null) {
                $url->appendChild($dom->createElement('priority', $this->formatPriority($it['priority'])));
            }

            foreach ($it['images'] as $img) {
                $imageEl = $dom->createElement('image:image');
                $imgLoc = is_array($img) ? ($img['loc'] ?? '') : $img;
                if (stripos($imgLoc, 'http') !== 0) {
                    $imgLoc = $this->baseUrl . '/' . ltrim($imgLoc, '/');
                }
                $imageEl->appendChild($dom->createElement('image:loc', $imgLoc));
                if (is_array($img)) {
                    if (!empty($img['caption'])) {
                        $imageEl->appendChild($dom->createElement('image:caption', $img['caption']));
                    }
                    if (!empty($img['title'])) {
                        $imageEl->appendChild($dom->createElement('image:title', $img['title']));
                    }
                }
                $url->appendChild($imageEl);
            }

            $urlset->appendChild($url);
        }

        $dom->appendChild($urlset);
        return $dom->saveXML();
    }

    /** Save sitemap to file. Returns the file path. */
    public function save(?string $filepath = null, ?bool $gzip = null): string
    {
        $xml = $this->buildXml();
        $filepath = $filepath ?: $this->targetPath;
        $gzip = is_null($gzip) ? $this->useGzip : (bool)$gzip;

        $dir = dirname($filepath);
        if (!is_dir($dir)) {
            if (!@mkdir($dir, 0777, true) && !is_dir($dir)) {
                throw new RuntimeException('Cannot create directory: ' . $dir);
            }
        }

        if ($gzip) {
            if (!preg_match('/\.gz$/i', $filepath)) {
                $filepath .= '.gz';
            }
            $gz = @gzopen($filepath, 'w9');
            if (!$gz) {
                throw new RuntimeException('Failed to open gzip file: ' . $filepath);
            }
            gzwrite($gz, $xml);
            gzclose($gz);
        } else {
            $bytes = @file_put_contents($filepath, $xml);
            if ($bytes === false) {
                throw new RuntimeException('Failed to write file: ' . $filepath);
            }
        }
        return $filepath;
    }

    /** Output sitemap XML to response */
    public function output()
    {
        header('Content-Type: application/xml; charset=UTF-8');
        echo $this->buildXml();
    }

    /** Build a sitemap index XML */
    public function buildIndex(array $sitemaps, $lastmod = null): string
    {
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->formatOutput = true;

        $index = $dom->createElement('sitemapindex');
        $index->setAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');
        $lm = $this->formatDate($lastmod);

        foreach ($sitemaps as $loc) {
            if (stripos($loc, 'http') !== 0) {
                $loc = $this->baseUrl . '/' . ltrim($loc, '/');
            }
            $sm = $dom->createElement('sitemap');
            $sm->appendChild($dom->createElement('loc', $loc));
            if (!empty($lm)) {
                $sm->appendChild($dom->createElement('lastmod', $lm));
            }
            $index->appendChild($sm);
        }
        $dom->appendChild($index);
        return $dom->saveXML();
    }

    /** Save a sitemap index to file. Returns the file path. */
    public function saveIndex(array $sitemaps, ?string $filepath = null, $lastmod = null): string
    {
        $xml = $this->buildIndex($sitemaps, $lastmod);
        $filepath = $filepath ?: (dirname($this->targetPath) . DIRECTORY_SEPARATOR . 'sitemap_index.xml');
        $dir = dirname($filepath);
        if (!is_dir($dir)) {
            if (!@mkdir($dir, 0777, true) && !is_dir($dir)) {
                throw new RuntimeException('Cannot create directory: ' . $dir);
            }
        }
        $bytes = @file_put_contents($filepath, $xml);
        if ($bytes === false) {
            throw new RuntimeException('Failed to write file: ' . $filepath);
        }
        return $filepath;
    }

    /** Ping search engines with sitemap URL. Returns status per engine. */
    public function ping(?string $sitemapUrl = null): array
    {
        $sitemapUrl = $sitemapUrl ?: rtrim($this->baseUrl, '/') . '/sitemap.xml';
        $engines = [
            'google' => 'https://www.google.com/ping?sitemap=' . rawurlencode($sitemapUrl),
            'bing'   => 'https://www.bing.com/ping?sitemap='   . rawurlencode($sitemapUrl),
        ];
        $out = [];
        foreach ($engines as $name => $url) {
            $resp = @file_get_contents($url);
            $out[$name] = ($resp !== false) ? 'OK' : 'FAILED';
        }
        return $out;
    }

    protected function formatDate($date): ?string
    {
        if (empty($date)) {
            return null;
        }
        if ($date instanceof DateTime) {
            return $date->format('c');
        }
        if (is_int($date)) {
            return gmdate('c', $date);
        }
        $ts = strtotime((string)$date);
        return $ts ? gmdate('c', $ts) : null;
    }

    protected function formatPriority($p): string
    {
        $p = floatval($p);
        if ($p < 0) {
            $p = 0;
        }
        if ($p > 1) {
            $p = 1;
        }
        return number_format($p, 1, '.', '');
    }
}
