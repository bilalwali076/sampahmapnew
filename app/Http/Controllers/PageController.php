<?php

namespace App\Http\Controllers;

use App\Models\Tps;
use App\Models\Penugasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\Pool;

class PageController extends Controller
{
    private function getTpsData()
    {
        return Tps::all()->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->nama,
                'type' => strtolower((string) $item->tipe),
                'kecamatan' => $item->kecamatan ?? '',
                'description' => $item->alamat,
                'position' => [(float)$item->latitude, (float)$item->longitude]
            ];
        });
    }

    public function index()
    {
        $tps = $this->getTpsData();
        $berita = $this->getBeritaSampah();

        return view('beranda', compact('tps', 'berita'));
    }

    private function getBeritaSampah(): array
    {
        $cacheKey = 'beranda_berita_sampah_v3';

        try {
            $cached = Cache::get($cacheKey);
            if (is_array($cached) && count($cached) > 0) {
                return array_slice($cached, 0, 3);
            }

            $lock = Cache::lock($cacheKey . '_lock', 20);
            if ($lock->get()) {
                try {
                    $items = $this->fetchBeritaSampahRss();
                    if (empty($items)) {
                        $items = $this->fallbackBeritaSampah();
                        Cache::put($cacheKey, $items, now()->addMinutes(30));
                    } else {
                        Cache::put($cacheKey, $items, now()->addHours(12));
                    }

                    return array_slice($items, 0, 3);
                } finally {
                    $lock->release();
                }
            }
        } catch (\Throwable $e) {
            // Abaikan error cache/lock, pakai fallback
        }

        return $this->fallbackBeritaSampah();
    }

    private function fetchBeritaSampahRss(): array
    {
        if (!function_exists('simplexml_load_string')) {
            return [];
        }

        $url = 'https://news.google.com/rss/search?q=' . urlencode('sampah palembang') . '&hl=id&gl=ID&ceid=ID:id';

        try {
            $response = Http::connectTimeout(2)->timeout(4)->get($url);
            if (!$response->successful()) {
                return [];
            }

            $xml = @simplexml_load_string(
                $response->body(),
                'SimpleXMLElement',
                LIBXML_NOCDATA | LIBXML_NOWARNING | LIBXML_NOERROR
            );

            if (!$xml || !isset($xml->channel->item)) {
                return [];
            }

            $items = [];
            foreach ($xml->channel->item as $item) {
                $rawTitle = trim(html_entity_decode(strip_tags((string) $item->title), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                if ($rawTitle === '') {
                    continue;
                }

                $source = trim((string) $item->source);
                $title = $rawTitle;

                if ($source !== '' && str_ends_with($rawTitle, ' - ' . $source)) {
                    $title = trim(substr($rawTitle, 0, -strlen(' - ' . $source)));
                } else {
                    $parts = explode(' - ', $rawTitle);
                    if (count($parts) > 1) {
                        $source = trim(array_pop($parts));
                        $title = trim(implode(' - ', $parts));
                    }
                }

                // Rapikan kalau judul berbentuk slug
                if (strpos($title, ' ') === false && strpos($title, '-') !== false) {
                    $title = ucwords(str_replace('-', ' ', $title));
                }

                $link = trim((string) $item->link);
                $pubDate = trim((string) $item->pubDate);
                $tanggal = 'Terkini';

                if ($pubDate !== '') {
                    try {
                        $dt = new \DateTime($pubDate);
                        $dt->setTimezone(new \DateTimeZone('Asia/Jakarta'));
                        $tanggal = $dt->format('d/m/Y');
                    } catch (\Throwable $e) {
                        $tanggal = 'Terkini';
                    }
                }

                $source = $source !== '' ? $source : 'Berita Palembang';

                $items[] = [
                    'judul' => $title,
                    'ringkasan' => $source . ' • ' . $tanggal,
                    'sumber' => $source,
                    'link' => $link ?: 'https://news.google.com/search?q=' . urlencode('sampah palembang'),
                    'tanggal' => $tanggal,
                    'gambar' => $this->extractImageFromRssItem($item),
                ];

                if (count($items) >= 3) {
                    break;
                }
            }

            if (empty($items)) {
                return [];
            }

            return $this->enrichBeritaWithArticleData($items);
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function extractImageFromRssItem($item): string
    {
        try {
            if (isset($item->enclosure) && (string) $item->enclosure['url'] !== '') {
                $u = trim((string) $item->enclosure['url']);
                if (preg_match('/^https?:\/\//i', $u)) return $u;
            }

            $media = $item->children('http://search.yahoo.com/mrss/');
            if ($media && isset($media->content)) {
                foreach ($media->content as $mc) {
                    $u = trim((string) $mc['url']);
                    if ($u !== '' && preg_match('/^https?:\/\//i', $u)) return $u;
                }
            }

            $desc = (string) $item->description;
            if ($desc !== '' && preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $desc, $m)) {
                $u = trim($m[1]);
                if (preg_match('/^https?:\/\//i', $u)) return $u;
            }
        } catch (\Throwable $e) {
        }

        return '';
    }

    private function enrichBeritaWithArticleData(array $items): array
    {
        $fallbackImages = [
            asset('images/news-psel.svg'),
            asset('images/news-bank.svg'),
            asset('images/news-aturan.svg'),
        ];

        $headers = [
            'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Safari/537.36',
            'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Accept-Language' => 'id-ID,id;q=0.9,en;q=0.8',
        ];

        $startTime = microtime(true);
        $urls = [];
        foreach ($items as $i => $it) {
            $urls[$i] = $it['link'];
        }

        $firstResponses = [];
        try {
            $firstResponses = Http::pool(function (Pool $pool) use ($urls, $headers) {
                $reqs = [];
                foreach ($urls as $i => $u) {
                    $reqs['r' . $i] = $pool->as('r' . $i)
                        ->connectTimeout(2)
                        ->timeout(3)
                        ->withHeaders($headers)
                        ->get($u);
                }
                return $reqs;
            });
        } catch (\Throwable $e) {
        }

        $needSecond = [];
        $parsed = [];

        foreach ($items as $i => $it) {
            $key = 'r' . $i;
            if (!isset($firstResponses[$key])) continue;
            $resp = $firstResponses[$key];
            if (!($resp instanceof \Illuminate\Http\Client\Response)) continue;
            if (!$resp->successful()) continue;

            $html = $resp->body();
            $effective = (string) ($resp->effectiveUri() ?: $it['link']);
            $host = parse_url($effective, PHP_URL_HOST) ?: '';

            if (stripos($host, 'news.google.com') !== false) {
                $publisherUrl = $this->extractPublisherUrlFromGoogleNewsHtml($html);
                if ($publisherUrl) {
                    $needSecond[$i] = $publisherUrl;
                    continue;
                }
            }

            $og = $this->extractOgData($html, $effective);
            if (!empty($og['title']) || !empty($og['image'])) {
                $parsed[$i] = $og;
            }
        }

        // Batasi fetch tahap 2 agar tidak mepet timeout Vercel
        if (!empty($needSecond) && (microtime(true) - $startTime) < 3.5) {
            try {
                $secondResponses = Http::pool(function (Pool $pool) use ($needSecond, $headers) {
                    $reqs = [];
                    foreach ($needSecond as $i => $u) {
                        $reqs['s' . $i] = $pool->as('s' . $i)
                            ->connectTimeout(2)
                            ->timeout(3)
                            ->withHeaders($headers)
                            ->get($u);
                    }
                    return $reqs;
                });

                foreach ($needSecond as $i => $u) {
                    $key = 's' . $i;
                    if (!isset($secondResponses[$key])) continue;
                    $resp = $secondResponses[$key];
                    if (!($resp instanceof \Illuminate\Http\Client\Response)) continue;
                    if (!$resp->successful()) continue;

                    $html = $resp->body();
                    $effective = (string) ($resp->effectiveUri() ?: $u);
                    $og = $this->extractOgData($html, $effective);
                    if (!empty($og['title']) || !empty($og['image'])) {
                        $parsed[$i] = $og;
                    }
                }
            } catch (\Throwable $e) {
            }
        }

        foreach ($items as $i => &$it) {
            $og = $parsed[$i] ?? null;

            if ($og && !empty($og['title'])) {
                $t = $this->cleanArticleTitle($og['title'], $it['sumber'] ?? '');
                if ($t !== '') {
                    $it['judul'] = $t;
                }
            }

            if ($og && !empty($og['image'])) {
                $it['gambar'] = $og['image'];
            }

            if (empty($it['gambar'])) {
                $it['gambar'] = $fallbackImages[$i % count($fallbackImages)];
            }
        }

        return $items;
    }

    private function extractPublisherUrlFromGoogleNewsHtml(string $html): ?string
    {
        if (preg_match('/data-n-au="([^"]+)"/i', $html, $m)) {
            $decoded = base64_decode($m[1], true);
            if ($decoded && preg_match('/https?:\/\/[^\s"\']+/i', $decoded, $mm)) {
                $u = $mm[0];
                if (stripos($u, 'google.com') === false) return $u;
            }
        }

        if (preg_match('/[?&]url=([^&"\']+)/i', $html, $m)) {
            $u = urldecode($m[1]);
            if (preg_match('/^https?:\/\//i', $u) && stripos($u, 'google.com') === false) return $u;
        }

        if (preg_match_all('/href="(https?:\/\/[^"]+)"/i', $html, $matches)) {
            foreach ($matches[1] as $u) {
                if (stripos($u, 'google.com') !== false) continue;
                if (stripos($u, 'gstatic.com') !== false) continue;
                if (stripos($u, 'googleusercontent.com') !== false) continue;
                if (preg_match('/\.(jpg|jpeg|png|webp|svg)(\?|$)/i', $u)) continue;
                return html_entity_decode($u, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
        }

        return null;
    }

    private function extractOgData(string $html, string $baseUrl): array
    {
        $title = '';
        $image = '';

        if (preg_match('/<meta[^>]+property=["\']og:title["\'][^>]+content=["\']([^"\']+)["\']/i', $html, $m)) {
            $title = html_entity_decode(trim($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        } elseif (preg_match('/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:title["\']/i', $html, $m)) {
            $title = html_entity_decode(trim($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        } elseif (preg_match('/<meta[^>]+name=["\']twitter:title["\'][^>]+content=["\']([^"\']+)["\']/i', $html, $m)) {
            $title = html_entity_decode(trim($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        } elseif (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $m)) {
            $title = html_entity_decode(trim(strip_tags($m[1])), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        $patterns = [
            '/<meta[^>]+property=["\']og:image["\'][^>]+content=["\']([^"\']+)["\']/i',
            '/<meta[^>]+content=["\']([^"\']+)["\'][^>]+property=["\']og:image["\']/i',
            '/<meta[^>]+property=["\']og:image:secure_url["\'][^>]+content=["\']([^"\']+)["\']/i',
            '/<meta[^>]+name=["\']twitter:image["\'][^>]+content=["\']([^"\']+)["\']/i',
            '/<link[^>]+rel=["\']image_src["\'][^>]+href=["\']([^"\']+)["\']/i',
        ];

        foreach ($patterns as $p) {
            if (preg_match($p, $html, $m)) {
                $candidate = html_entity_decode(trim($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if ($candidate !== '') {
                    $image = $this->makeAbsoluteUrl($candidate, $baseUrl);
                    break;
                }
            }
        }

        $title = $this->cleanArticleTitle($title, '');

        return ['title' => $title, 'image' => $image];
    }

    private function makeAbsoluteUrl(string $url, string $base): string
    {
        $url = trim($url);
        if ($url === '') return '';
        if (preg_match('/^https?:\/\//i', $url)) return $url;
        if (strpos($url, '//') === 0) {
            $scheme = parse_url($base, PHP_URL_SCHEME) ?: 'https';
            return $scheme . ':' . $url;
        }
        $parts = parse_url($base);
        if (!$parts) return $url;
        $scheme = $parts['scheme'] ?? 'https';
        $host = $parts['host'] ?? '';
        if (strpos($url, '/') === 0) {
            return $scheme . '://' . $host . $url;
        }
        $path = $parts['path'] ?? '/';
        $dir = rtrim(str_replace('\\', '/', dirname($path)), '/');
        return $scheme . '://' . $host . $dir . '/' . $url;
    }

    private function cleanArticleTitle(string $title, string $source): string
    {
        $title = trim(html_entity_decode($title, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $title = preg_replace('/\s+/', ' ', $title);

        if ($source !== '') {
            foreach ([' - ', ' | ', ' — '] as $sep) {
                if (str_ends_with($title, $sep . $source)) {
                    $title = trim(substr($title, 0, -strlen($sep . $source)));
                }
            }
        }

        if (strpos($title, ' ') === false && strpos($title, '-') !== false) {
            $title = ucwords(str_replace('-', ' ', $title));
        }

        return trim($title);
    }

    private function fallbackBeritaSampah(): array
    {
        return [
            [
                'judul' => 'PSEL Keramasan Resmi Beroperasi, Sampah Palembang Kini Jadi Listrik',
                'ringkasan' => 'Info Pemkot • Terkini',
                'sumber' => 'Info Pemkot',
                'link' => 'https://palembang.go.id',
                'tanggal' => 'Terkini',
                'gambar' => asset('images/news-psel.svg'),
            ],
            [
                'judul' => 'Buang Sampah Sembarangan di Palembang Kena Denda hingga Rp500 Ribu',
                'ringkasan' => 'Info Pemkot • Terkini',
                'sumber' => 'Info Pemkot',
                'link' => 'https://palembang.go.id',
                'tanggal' => 'Terkini',
                'gambar' => asset('images/news-aturan.svg'),
            ],
            [
                'judul' => 'Pilah Sampah dari Rumah, Manfaatkan Bank Sampah di Palembang',
                'ringkasan' => 'Edukasi • Terkini',
                'sumber' => 'Edukasi',
                'link' => route('edukasi'),
                'tanggal' => 'Terkini',
                'gambar' => asset('images/news-bank.svg'),
            ],
        ];
    }

    public function peta()
    {
        $tps = $this->getTpsData();

        $penugasan_aktif = null;
        $supirTpsIds = [];
        $supirLaporan = [];

        if (Auth::check() && Auth::user()->role === 'supir') {
            $user = Auth::user();
            $penugasan_aktif = Penugasan::where('supir_id', $user->id)
                                ->where('status_tugas', 'diproses')
                                ->first();

            if ($user->zona_tugas) {
                $supirTpsIds = Tps::whereRaw('LOWER(kecamatan) LIKE ?', ['%' . mb_strtolower($user->zona_tugas) . '%'])
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->values()
                    ->all();
            }

            $supirLaporan = Penugasan::with('laporan')
                ->where('supir_id', $user->id)
                ->whereIn('status_tugas', ['pending', 'diproses'])
                ->get()
                ->filter(fn ($p) => $p->laporan && $p->laporan->latitude && $p->laporan->longitude)
                ->map(fn ($p) => [
                    'id' => $p->laporan->id,
                    'penugasan_id' => $p->id,
                    'name' => 'Laporan: ' . ($p->laporan->jenis_laporan ?? 'Sampah Warga'),
                    'type' => 'laporan',
                    'isLaporan' => true,
                    'description' => $p->laporan->alamat ?? 'Lokasi laporan warga',
                    'position' => [(float) $p->laporan->latitude, (float) $p->laporan->longitude],
                ])
                ->values()
                ->all();
        }

        $kecamatanList = Tps::whereNotNull('kecamatan')
            ->where('kecamatan', '!=', '')
            ->distinct()
            ->orderBy('kecamatan')
            ->pluck('kecamatan')
            ->values();

        return view('peta', compact('tps', 'penugasan_aktif', 'supirTpsIds', 'supirLaporan', 'kecamatanList'));
    }

    public function edukasi()
    {
        return view('edukasi');
    }

    public function tentang()
    {
        $tps = $this->getTpsData();
        return view('tentang', compact('tps'));
    }
}