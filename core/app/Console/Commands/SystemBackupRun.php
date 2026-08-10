<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use ZipArchive;
use App\Models\SystemBackup;

class SystemBackupRun extends Command
{
    protected $signature = 'system:backup {mode : backup or restore} {--types=} {--token=} {--id=}';
    protected $description = 'Run system backup/restore asynchronously with progress tracking';

    public function handle()
    {
        $mode = $this->argument('mode');
        $token = $this->option('token') ?: (date('Ymd_His') . '_' . bin2hex(random_bytes(4)));
        if ($mode === 'backup') {
            $types = array_filter(explode(',', (string)$this->option('types')));
            if (!$types) { $types = ['codes','media']; }
            $this->backup($types, $token);
        } elseif ($mode === 'restore') {
            $id = (int) $this->option('id');
            if ($id <= 0) { $this->writeProgress($token, ['status'=>'error','detail'=>'Invalid backup id']); return 1; }
            $this->restore($id, $token);
        } else {
            $this->writeProgress($token, ['status'=>'error','detail'=>'Invalid mode']);
            return 1;
        }
        return 0;
    }

    private function backup(array $types, string $token)
    {
        $this->writeProgress($token, ['status'=>'running','percent'=>5,'stage'=>'starting','detail'=>'Initializing']);
        $base = base_path();
        $publicBase = public_path();
        $filename = date('Ymd_His') . '_backup.zip';
        $path = storage_path('app/backups/' . $filename);
        if (!is_dir(dirname($path))) { @mkdir(dirname($path), 0777, true); }
        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::CREATE) !== true) { $this->writeProgress($token, ['status'=>'error','detail'=>'Unable to open zip']); return; }

        if (in_array('codes', $types)) {
            $this->writeProgress($token, ['status'=>'running','percent'=>10,'stage'=>'codes','detail'=>'Collecting application files']);
            $includeFiles = ['.env','artisan','composer.json','composer.lock','package.json','package-lock.json'];
            foreach ($includeFiles as $f) { $fp = $base . DIRECTORY_SEPARATOR . $f; if (is_file($fp)) { $zip->addFile($fp, $f); } }
            $includeDirs = ['app','bootstrap','config','database','resources','routes','vendor'];
            foreach ($includeDirs as $dir) {
                $dp = $base . DIRECTORY_SEPARATOR . $dir;
                if (is_dir($dp)) {
                    $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dp, \FilesystemIterator::SKIP_DOTS));
                    foreach ($it as $file) {
                        if ($file->isFile()) {
                            $p = $file->getPathname();
                            if (str_contains($p, DIRECTORY_SEPARATOR.'storage'.DIRECTORY_SEPARATOR.'app'.DIRECTORY_SEPARATOR.'backups'.DIRECTORY_SEPARATOR)) { continue; }
                            $local = str_replace($base . DIRECTORY_SEPARATOR, '', $p);
                            $zip->addFile($p, $local);
                        }
                    }
                }
            }
            $publicCodeFiles = ['index.php'];
            foreach ($publicCodeFiles as $f) { $fp = $publicBase . DIRECTORY_SEPARATOR . $f; if (is_file($fp)) { $zip->addFile($fp, 'public/'.$f); } }
        }

        if (in_array('media', $types)) {
            $this->writeProgress($token, ['status'=>'running','percent'=>40,'stage'=>'media','detail'=>'Collecting media files']);
            $mediaDirs = ['storage','assets','uploads','images'];
            foreach ($mediaDirs as $dir) {
                $dp = $publicBase . DIRECTORY_SEPARATOR . $dir;
                if (is_dir($dp)) {
                    $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dp, \FilesystemIterator::SKIP_DOTS));
                    foreach ($it as $file) {
                        if ($file->isFile()) {
                            $p = $file->getPathname();
                            $local = 'public/' . str_replace($publicBase . DIRECTORY_SEPARATOR, '', $p);
                            $zip->addFile($p, $local);
                        }
                    }
                }
            }
        }

        if (in_array('database', $types)) {
            $this->writeProgress($token, ['status'=>'running','percent'=>70,'stage'=>'database','detail'=>'Exporting database']);
            $sqlPath = storage_path('app/backups/database_' . date('Ymd_His') . '.sql');
            $this->dumpDatabaseToFile($sqlPath);
            if (file_exists($sqlPath) && filesize($sqlPath) > 0) { $zip->addFile($sqlPath, 'database.sql'); }
        }

        $zip->close();
        $size = file_exists($path) ? filesize($path) : null;
        $b = new SystemBackup();
        $b->owner_id = function_exists('getOwnerParentId') ? getOwnerParentId() : 0;
        $b->path = 'backups/' . $filename;
        $b->size = $size;
        $b->save();
        $this->writeProgress($token, ['status'=>'completed','percent'=>100,'stage'=>'done','detail'=>'Backup completed','backup_id'=>$b->id]);
    }

    private function restore(int $id, string $token)
    {
        $this->writeProgress($token, ['status'=>'running','percent'=>5,'stage'=>'starting','detail'=>'Initializing restore']);
        $backup = SystemBackup::find($id);
        if (!$backup) { $this->writeProgress($token, ['status'=>'error','detail'=>'Backup not found']); return; }
        $zipPath = storage_path('app/' . $backup->path);
        if (!file_exists($zipPath)) { $this->writeProgress($token, ['status'=>'error','detail'=>'Backup file missing']); return; }
        $tmp = storage_path('app/backups/tmp_' . time()); if (!is_dir($tmp)) { @mkdir($tmp, 0777, true); }
        $zip = new ZipArchive(); if ($zip->open($zipPath) === true) { $zip->extractTo($tmp); $zip->close(); } else { $this->writeProgress($token, ['status'=>'error','detail'=>'Unable to open zip']); return; }
        $coreBase = base_path(); $publicBase = public_path();
        $this->writeProgress($token, ['status'=>'running','percent'=>35,'stage'=>'codes','detail'=>'Restoring application files']);
        $this->copyDir($tmp . '/app', $coreBase . '/app');
        $this->copyDir($tmp . '/bootstrap', $coreBase . '/bootstrap');
        $this->copyDir($tmp . '/config', $coreBase . '/config');
        $this->copyDir($tmp . '/database', $coreBase . '/database');
        $this->copyDir($tmp . '/resources', $coreBase . '/resources');
        $this->copyDir($tmp . '/routes', $coreBase . '/routes');
        $this->copyDir($tmp . '/vendor', $coreBase . '/vendor');
        if (is_file($tmp . '/.env')) { @copy($tmp.'/.env', $coreBase.'/.env'); }
        if (is_file($tmp . '/artisan')) { @copy($tmp.'/artisan', $coreBase.'/artisan'); }
        $this->writeProgress($token, ['status'=>'running','percent'=>60,'stage'=>'media','detail'=>'Restoring media files']);
        $this->copyDir($tmp . '/public/assets', $publicBase . '/assets');
        $this->copyDir($tmp . '/public/storage', $publicBase . '/storage');
        $this->copyDir($tmp . '/public/uploads', $publicBase . '/uploads');
        $this->copyDir($tmp . '/public/images', $publicBase . '/images');
        $dbFile = $tmp . '/database.sql';
        if (file_exists($dbFile)) { $this->writeProgress($token, ['status'=>'running','percent'=>80,'stage'=>'database','detail'=>'Importing database']); $this->importDatabaseFromFile($dbFile); }
        \Illuminate\Support\Facades\Artisan::call('storage:link');
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        $this->removeDir($tmp);
        $this->writeProgress($token, ['status'=>'completed','percent'=>100,'stage'=>'done','detail'=>'Restore completed']);
    }

    private function dumpDatabaseToFile($destination)
    {
        try {
            $conn = config('database.connections.mysql');
            $host = $conn['host'] ?? '127.0.0.1';
            $port = $conn['port'] ?? 3306;
            $user = $conn['username'] ?? '';
            $pass = $conn['password'] ?? '';
            $db = $conn['database'] ?? '';
            if (!is_dir(dirname($destination))) { @mkdir(dirname($destination), 0777, true); }
            $bin = $this->findMysqlBinary('mysqldump');
            if ($bin) {
                $cmd = '"'.$bin.'" --host=' . escapeshellarg($host) . ' --port=' . escapeshellarg((string)$port) . ' --user=' . escapeshellarg($user) . ' --password=' . escapeshellarg($pass) . ' --routines --events --single-transaction ' . escapeshellarg($db) . ' > ' . '"'.$destination.'"';
                @shell_exec($cmd);
            }
            if (!file_exists($destination) || filesize($destination) === 0) { $this->dumpDatabaseFallback($destination); }
        } catch (\Throwable $e) { $this->dumpDatabaseFallback($destination); }
    }

    private function dumpDatabaseFallback($destination)
    {
        try {
            $conn = config('database.connections.mysql');
            $db = $conn['database'];
            $tables = \Illuminate\Support\Facades\DB::select('SHOW TABLES');
            $tableKey = 'Tables_in_' . $db;
            $sql = '';
            foreach ($tables as $t) {
                $table = $t->$tableKey;
                $create = \Illuminate\Support\Facades\DB::selectOne('SHOW CREATE TABLE `'.$table.'`');
                $sql .= $create->{'Create Table'} . ";\n\n";
                $rows = \Illuminate\Support\Facades\DB::table($table)->get();
                if ($rows->count()) {
                    foreach ($rows as $row) {
                        $columns = array_map(function($c){ return '`'.$c.'`'; }, array_keys((array)$row));
                        $values = array_map(function($v){ if (is_null($v)) return 'NULL'; return "'".str_replace("'", "''", (string)$v)."'"; }, array_values((array)$row));
                        $sql .= 'INSERT INTO `'.$table.'` (' . implode(',', $columns) . ') VALUES (' . implode(',', $values) . ");\n";
                    }
                    $sql .= "\n";
                }
            }
            file_put_contents($destination, $sql);
        } catch (\Throwable $e) {}
    }

    private function importDatabaseFromFile($file)
    {
        try {
            $conn = config('database.connections.mysql');
            $host = $conn['host'] ?? '127.0.0.1';
            $port = $conn['port'] ?? 3306;
            $user = $conn['username'] ?? '';
            $pass = $conn['password'] ?? '';
            $db = $conn['database'] ?? '';
            $bin = $this->findMysqlBinary('mysql');
            if ($bin) { $cmd = '"'.$bin.'" --host=' . escapeshellarg($host) . ' --port=' . escapeshellarg((string)$port) . ' --user=' . escapeshellarg($user) . ' --password=' . escapeshellarg($pass) . ' ' . escapeshellarg($db) . ' < ' . '"'.$file.'"'; @shell_exec($cmd); }
        } catch (\Throwable $e) {}
        if (!empty($file) && file_exists($file)) {
            try {
                \Illuminate\Support\Facades\DB::unprepared('SET FOREIGN_KEY_CHECKS=0;');
                $delimiter = ';'; $buffer = ''; $handle = fopen($file, 'r');
                if ($handle) {
                    while (($line = fgets($handle)) !== false) {
                        if (preg_match('/^\s*DELIMITER\s+(.*)$/i', $line, $m)) { $delimiter = trim($m[1]); continue; }
                        $buffer .= $line; $end = substr($buffer, -strlen($delimiter));
                        if ($delimiter !== '' && $end === $delimiter) { $stmt = substr($buffer, 0, -strlen($delimiter)); $stmt = trim($stmt); if ($stmt !== '') { \Illuminate\Support\Facades\DB::unprepared($stmt); } $buffer = ''; }
                    }
                    fclose($handle); if (trim($buffer) !== '') { \Illuminate\Support\Facades\DB::unprepared($buffer); }
                }
                \Illuminate\Support\Facades\DB::unprepared('SET FOREIGN_KEY_CHECKS=1;');
            } catch (\Throwable $e) {}
        }
    }

    private function copyDir($src, $dst)
    {
        if (!is_dir($src)) { return; }
        if (!is_dir($dst)) { @mkdir($dst, 0777, true); }
        $items = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($src, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::SELF_FIRST);
        foreach ($items as $item) { $target = $dst . DIRECTORY_SEPARATOR . str_replace($src . DIRECTORY_SEPARATOR, '', $item->getPathname()); if ($item->isDir()) { @mkdir($target, 0777, true); } else { @copy($item->getPathname(), $target); } }
    }

    private function removeDir($dir)
    {
        if (!is_dir($dir)) return; $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($files as $file) { $file->isDir() ? @rmdir($file->getPathname()) : @unlink($file->getPathname()); }
        @rmdir($dir);
    }

    private function findMysqlBinary($name)
    {
        $candidates = [
            'C:\\xampp\\mysql\\bin\\'.$name.'.exe',
            'C:\\Program Files\\MySQL\\MySQL Server\\bin\\'.$name.'.exe',
            '/usr/bin/'.$name,
            '/usr/local/bin/'.$name,
            $name
        ]; foreach ($candidates as $p) { if (is_file($p) || @is_executable($p)) { return $p; } } return null;
    }

    private function writeProgress($token, array $data)
    {
        $file = storage_path('app/backups/progress_' . $token . '.json');
        if (!is_dir(dirname($file))) { @mkdir(dirname($file), 0777, true); }
        @file_put_contents($file, json_encode($data));
    }
}

