<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class DatabaseBackupController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function download()
    {
        if (! auth()->check() || ! auth()->user()->hasRole('admin')) {
            abort(403, 'Forbidden');
        }

        $database = Config::get('database.connections.mysql.database');
        $username = Config::get('database.connections.mysql.username');
        $password = Config::get('database.connections.mysql.password');
        $host = Config::get('database.connections.mysql.host');

        if (empty($database) || empty($host)) {
            Log::error('Database backup failed: missing database configuration.');

            return back()->withErrors([
                'backup' => 'The database backup could not be created. Please try again later.',
            ]);
        }

        $filename = $database . '_' . now()->format('Y-m-d_H-i-s') . '.sql';

        $directory = storage_path('app/backups');

        if (! is_dir($directory) && ! mkdir($directory, 0750, true) && ! is_dir($directory)) {
            Log::error('Database backup failed: unable to create backup directory.');

            return back()->withErrors([
                'backup' => 'The database backup could not be created. Please try again later.',
            ]);
        }

        $path = $directory . DIRECTORY_SEPARATOR . $filename;

        $mysqldump = Config::get('database.connections.mysql.dump_binary_path') ?: 'mysqldump';
        $command = sprintf(
            '%s --host=%s --user=%s %s > %s',
            escapeshellcmd($mysqldump),
            escapeshellarg((string) $host),
            escapeshellarg((string) $username),
            escapeshellarg((string) $database),
            escapeshellarg($path)
        );

        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $env = $_ENV;
        if (! empty($password)) {
            $env['MYSQL_PWD'] = (string) $password;
        }

        $result = 1;
        $process = proc_open($command, $descriptors, $pipes, null, $env);
        if (is_resource($process)) {
            fclose($pipes[0]);
            stream_get_contents($pipes[1]);
            fclose($pipes[1]);
            stream_get_contents($pipes[2]);
            fclose($pipes[2]);
            $result = proc_close($process);
        }

        if ($result !== 0 || ! file_exists($path) || ! is_readable($path) || filesize($path) === 0) {
            if (file_exists($path)) {
                @unlink($path);
            }

            Log::error('Database backup failed.', [
                'database' => '[redacted]',
                'host' => '[redacted]',
                'user' => '[redacted]',
                'result' => $result,
                'output' => '[redacted]',
            ]);

            return back()->withErrors([
                'backup' => 'The database backup could not be created. Please try again later.',
            ]);
        }

        return response()
            ->download($path, $filename, ['Content-Type' => 'application/octet-stream'])
            ->deleteFileAfterSend(true);
    }
}
