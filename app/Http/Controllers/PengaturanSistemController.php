<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PengaturanSistemController extends Controller
{
    public function index(Request $request)
    {
        // Get system settings (you can create a settings model/table later)
        $settings = [
            'app_name' => config('app.name', 'Absensi Antrian'),
            'app_version' => '1.0.0',
            'timezone' => config('app.timezone', 'Asia/Jakarta'),
            'locale' => config('app.locale', 'id'),
            'maintenance_mode' => false, // You can implement this later
            'debug_mode' => config('app.debug', false),
            'log_level' => config('logging.default', 'stack'),
        ];

        // Get system information
        $systemInfo = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'database_connection' => config('database.default'),
            'cache_driver' => config('cache.default'),
            'session_driver' => config('session.driver'),
            'queue_connection' => config('queue.default'),
        ];

        // Get storage information
        $totalSpace = disk_total_space('/');
        $freeSpace = disk_free_space('/');
        $usedSpace = $totalSpace - $freeSpace;
        $usagePercentage = $totalSpace > 0 ? round(($usedSpace / $totalSpace) * 100, 1) : 0;

        $storageInfo = [
            'total_space' => $this->formatBytes($totalSpace),
            'free_space' => $this->formatBytes($freeSpace),
            'used_space' => $this->formatBytes($usedSpace),
            'usage_percentage' => $usagePercentage,
        ];

        // Get recent system logs (last 10 entries)
        $logs = $this->getRecentLogs();

        return view('pengaturan-sistem.index', compact(
            'settings',
            'systemInfo',
            'storageInfo',
            'logs'
        ));
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'timezone' => 'required|string',
            'locale' => 'required|string',
            'maintenance_mode' => 'boolean',
            'debug_mode' => 'boolean',
        ]);

        // Here you would typically save to a settings table
        // For now, we'll just flash a success message
        // You can implement database storage for settings later

        return redirect()->back()->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }

    public function clearCache(Request $request)
    {
        try {
            // Clear various caches
            \Artisan::call('cache:clear');
            \Artisan::call('config:clear');
            \Artisan::call('route:clear');
            \Artisan::call('view:clear');

            return response()->json([
                'success' => true,
                'message' => 'Cache berhasil dibersihkan.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membersihkan cache: ' . $e->getMessage()
            ], 500);
        }
    }

    public function backupDatabase(Request $request)
    {
        try {
            // This is a basic implementation
            // You might want to use a proper backup package like spatie/laravel-backup

            $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
            $path = storage_path('backups/' . $filename);

            // Ensure directory exists
            if (!file_exists(dirname($path))) {
                mkdir(dirname($path), 0755, true);
            }

            // Basic database dump (you should use mysqldump or pg_dump in production)
            $command = sprintf(
                'mysqldump -u%s -p%s %s > %s',
                config('database.connections.mysql.username'),
                config('database.connections.mysql.password'),
                config('database.connections.mysql.database'),
                $path
            );

            exec($command, $output, $returnVar);

            if ($returnVar === 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'Backup database berhasil dibuat.',
                    'file' => $filename
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membuat backup database.'
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    private function formatBytes($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    private function getRecentLogs()
    {
        $logFile = storage_path('logs/laravel.log');

        if (!file_exists($logFile)) {
            return collect();
        }

        $logs = [];
        $handle = fopen($logFile, 'r');

        if ($handle) {
            $lineCount = 0;
            $lines = [];

            // Read last 50 lines
            while (($line = fgets($handle)) !== false) {
                $lines[] = $line;
                if (count($lines) > 50) {
                    array_shift($lines);
                }
            }

            fclose($handle);

            // Parse and format logs
            foreach (array_reverse($lines) as $line) {
                if (preg_match('/\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\] (\w+)\.(\w+): (.+)/', $line, $matches)) {
                    $logs[] = [
                        'timestamp' => $matches[1],
                        'environment' => $matches[2],
                        'level' => $matches[3],
                        'message' => $matches[4],
                    ];

                    if (count($logs) >= 10) {
                        break;
                    }
                }
            }
        }

        return collect($logs);
    }
}
