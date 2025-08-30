<?php

namespace App\Console\Commands\Media;

use App\Models\MediaAsset;
use App\Models\MediaVariant;
use App\Models\MediaTag;
use App\Models\MediaAttachment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MediaStatsCommand extends Command
{
    protected $signature = 'media:stats 
                           {--format=table : Format output (table, json)}
                           {--detailed : Tunjukkan statistik terperinci}';

    protected $description = 'Tunjukkan statistik perpustakaan media';

    public function handle(): int
    {
        $format = $this->option('format');
        $detailed = $this->option('detailed');

        $this->info('📊 Statistik Perpustakaan Media');
        $this->newLine();

        try {
            $stats = $this->gatherStats($detailed);

            if ($format === 'json') {
                $this->outputJson($stats);
            } else {
                $this->outputTable($stats, $detailed);
            }

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error("❌ Gagal dapatkan statistik: {$e->getMessage()}");
            return Command::FAILURE;
        }
    }

    /**
     * Kumpul semua statistik media
     */
    private function gatherStats(bool $detailed): array
    {
        $stats = [];

        // Basic counts
        $stats['media'] = [
            'total' => MediaAsset::count(),
            'active' => MediaAsset::active()->count(),
            'inactive' => MediaAsset::where('is_active', false)->count(),
        ];

        // By type
        $stats['by_type'] = [
            'images' => MediaAsset::images()->count(),
            'documents' => MediaAsset::where('mime', 'application/pdf')->count(),
            'videos' => MediaAsset::where('mime', 'like', 'video/%')->count(),
            'svg' => MediaAsset::where('mime', 'image/svg+xml')->count(),
        ];

        // Storage usage
        $stats['storage'] = $this->getStorageStats();

        // Usage statistics  
        $stats['usage'] = [
            'used' => MediaAsset::used()->count(),
            'unused' => MediaAsset::unused()->count(),
            'total_attachments' => MediaAttachment::count(),
        ];

        // Tags
        $stats['tags'] = [
            'total' => MediaTag::count(),
            'used' => MediaTag::where('usage_count', '>', 0)->count(),
            'unused' => MediaTag::where('usage_count', 0)->count(),
        ];

        // Variants
        $stats['variants'] = [
            'total' => MediaVariant::count(),
            'by_format' => MediaVariant::selectRaw('format, count(*) as count')
                                     ->groupBy('format')
                                     ->pluck('count', 'format')
                                     ->toArray(),
            'by_variant_key' => MediaVariant::selectRaw('variant_key, count(*) as count')
                                          ->groupBy('variant_key')
                                          ->pluck('count', 'variant_key')
                                          ->toArray(),
        ];

        // Processing status
        $stats['processing'] = [
            'virus_scan_clean' => MediaAsset::where('virus_scan_status', 'clean')->count(),
            'virus_scan_pending' => MediaAsset::where('virus_scan_status', 'pending')->count(),
            'virus_scan_failed' => MediaAsset::where('virus_scan_status', 'failed')->count(),
        ];

        if ($detailed) {
            $stats['detailed'] = $this->getDetailedStats();
        }

        return $stats;
    }

    /**
     * Statistik storage
     */
    private function getStorageStats(): array
    {
        $totalSize = MediaAsset::sum('size_bytes');
        $variantSize = MediaVariant::sum('size_bytes');
        
        // Average file size
        $averageSize = MediaAsset::where('size_bytes', '>', 0)->avg('size_bytes');

        // Largest files
        $largestFiles = MediaAsset::orderByDesc('size_bytes')
                                  ->limit(5)
                                  ->get(['title', 'size_bytes', 'mime'])
                                  ->map(function ($media) {
                                      return [
                                          'title' => $media->title,
                                          'size' => $this->formatBytes($media->size_bytes),
                                          'type' => $media->mime,
                                      ];
                                  })
                                  ->toArray();

        return [
            'total_size' => $this->formatBytes($totalSize),
            'total_size_bytes' => $totalSize,
            'variants_size' => $this->formatBytes($variantSize),
            'variants_size_bytes' => $variantSize,
            'average_size' => $this->formatBytes($averageSize ?? 0),
            'largest_files' => $largestFiles,
        ];
    }

    /**
     * Statistik terperinci
     */
    private function getDetailedStats(): array
    {
        return [
            // Upload trends
            'uploads_last_30_days' => MediaAsset::where('created_at', '>=', now()->subDays(30))->count(),
            'uploads_last_7_days' => MediaAsset::where('created_at', '>=', now()->subDays(7))->count(),
            'uploads_today' => MediaAsset::whereDate('created_at', today())->count(),

            // Popular tags
            'popular_tags' => MediaTag::orderByDesc('usage_count')
                                     ->limit(10)
                                     ->get(['name', 'usage_count'])
                                     ->toArray(),

            // Usage by slot
            'usage_by_slot' => MediaAttachment::selectRaw('slot, count(*) as count')
                                            ->groupBy('slot')
                                            ->orderByDesc('count')
                                            ->pluck('count', 'slot')
                                            ->toArray(),

            // Media without variants
            'missing_variants' => MediaAsset::images()
                                           ->whereDoesntHave('variants')
                                           ->count(),

            // Old unused media
            'old_unused' => MediaAsset::unused()
                                     ->where('created_at', '<', now()->subDays(90))
                                     ->count(),

            // Dimensions stats
            'dimensions' => [
                'largest_resolution' => MediaAsset::images()
                                                  ->orderByDesc(\DB::raw('width * height'))
                                                  ->first(['title', 'width', 'height']),
                'average_width' => round(MediaAsset::images()->avg('width') ?? 0),
                'average_height' => round(MediaAsset::images()->avg('height') ?? 0),
            ],
        ];
    }

    /**
     * Output dalam format table
     */
    private function outputTable(array $stats, bool $detailed): void
    {
        // Basic statistics
        $this->info('📈 Statistik Asas');
        $basicData = [
            ['Metrik', 'Nilai'],
            ['Total Media', number_format($stats['media']['total'])],
            ['Aktif', number_format($stats['media']['active'])],
            ['Tidak Aktif', number_format($stats['media']['inactive'])],
        ];
        $this->table($basicData[0], array_slice($basicData, 1));

        $this->newLine();

        // By type
        $this->info('📁 Mengikut Jenis');
        $typeData = [
            ['Jenis', 'Bilangan'],
            ['Imej', number_format($stats['by_type']['images'])],
            ['Dokumen', number_format($stats['by_type']['documents'])],
            ['Video', number_format($stats['by_type']['videos'])],
            ['SVG', number_format($stats['by_type']['svg'])],
        ];
        $this->table($typeData[0], array_slice($typeData, 1));

        $this->newLine();

        // Storage
        $this->info('💾 Penggunaan Storage');
        $storageData = [
            ['Metrik', 'Nilai'],
            ['Jumlah Saiz', $stats['storage']['total_size']],
            ['Saiz Variants', $stats['storage']['variants_size']],
            ['Purata Saiz', $stats['storage']['average_size']],
        ];
        $this->table($storageData[0], array_slice($storageData, 1));

        if (!empty($stats['storage']['largest_files'])) {
            $this->newLine();
            $this->info('📋 Fail Terbesar');
            $largestData = [['Tajuk', 'Saiz', 'Jenis']];
            foreach ($stats['storage']['largest_files'] as $file) {
                $largestData[] = [$file['title'], $file['size'], $file['type']];
            }
            $this->table($largestData[0], array_slice($largestData, 1));
        }

        $this->newLine();

        // Usage
        $this->info('📊 Penggunaan');
        $usageData = [
            ['Metrik', 'Nilai'],
            ['Digunakan', number_format($stats['usage']['used'])],
            ['Tidak Digunakan', number_format($stats['usage']['unused'])],
            ['Jumlah Lampiran', number_format($stats['usage']['total_attachments'])],
        ];
        $this->table($usageData[0], array_slice($usageData, 1));

        // Detailed stats
        if ($detailed && isset($stats['detailed'])) {
            $this->outputDetailedStats($stats['detailed']);
        }
    }

    /**
     * Output statistik terperinci
     */
    private function outputDetailedStats(array $detailed): void
    {
        $this->newLine();
        $this->info('📅 Trend Upload');
        $trendData = [
            ['Tempoh', 'Bilangan'],
            ['Hari ini', number_format($detailed['uploads_today'])],
            ['7 hari lepas', number_format($detailed['uploads_last_7_days'])],
            ['30 hari lepas', number_format($detailed['uploads_last_30_days'])],
        ];
        $this->table($trendData[0], array_slice($trendData, 1));

        if (!empty($detailed['popular_tags'])) {
            $this->newLine();
            $this->info('🏷️  Tag Popular');
            $tagData = [['Tag', 'Penggunaan']];
            foreach ($detailed['popular_tags'] as $tag) {
                $tagData[] = [$tag['name'], number_format($tag['usage_count'])];
            }
            $this->table($tagData[0], array_slice($tagData, 1));
        }

        $this->newLine();
        $this->info('⚠️  Isu Berpotensi');
        $issuesData = [
            ['Isu', 'Bilangan'],
            ['Media tanpa variants', number_format($detailed['missing_variants'])],
            ['Media lama tidak digunakan (90+ hari)', number_format($detailed['old_unused'])],
        ];
        $this->table($issuesData[0], array_slice($issuesData, 1));
    }

    /**
     * Output dalam format JSON
     */
    private function outputJson(array $stats): void
    {
        $this->line(json_encode($stats, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * Format bytes untuk paparan
     */
    private function formatBytes(float $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}