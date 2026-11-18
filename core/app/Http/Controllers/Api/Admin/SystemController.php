<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use App\Lib\CurlRequest;
use App\Lib\FileManager;
use App\Models\UpdateLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
// use Laramin\Utility\VugiChugi; // Removed - purchase code validation eliminated

class SystemController extends Controller
{
    public function systemInfo(){
        $laravelVersion = app()->version();
        $timeZone = config('app.timezone');
        
        return responseSuccess('success', ['Data fetched successfully'], ['laravelVersion' => $laravelVersion, 'timeZone' => $timeZone]);
    }

    public function optimize(){
        
        return responseSuccess('success', ['Data fetched successfully'], []);
    }

    public function optimizeClear(){
        Artisan::call('optimize:clear');
        return responseSuccess('success', ['Cache cleared successfully']);
    }

    public function systemServerInfo(){
        $currentPHP = phpversion();
        
        $serverDetails = $_SERVER;
        return responseSuccess('success', ['Data fetched successfully'], ['currentPHP' => $currentPHP, 'serverDetails' => $serverDetails]);
    }

    public function systemUpdate() {
        
        return responseSuccess('success', ['Data fetched successfully'], []);
    }


    public function systemUpdateProcess(){
        if (gs('system_customized')) {
            return response()->json([
                'status'=>'error',
                'message'=>[
                    'The system already customized. You can\'t update the project'
                ]
            ]);
        }


        if (version_compare(systemDetails()['version'],gs('available_version'),'==')) {
            return response()->json([
                'status'=>'info',
                'message'=>[
                    'The system is currently up to date'
                ]
            ]);
        }


        if(!extension_loaded('zip')){
            return response()->json([
                'status'=>'error',
                'message'=>[
                    'Zip Extension is required to update the system'
                ]
            ]);
        }


        
        return response()->json([
            'status'=>'info',
            'message'=>[
                'System update functionality has been disabled'
            ]
        ]);

        $directory = 'core/temp/';
        $files = [];
        foreach($response->data->files as $key => $fileUrl){

            $opts = [
                "http" => [
                    "method" => "GET",
                    "header" => "Purchase-Code: $purchasecode"
                ]
            ];

            $context = stream_context_create($opts);
            $fileContent = file_get_contents($fileUrl,false,$context);

            if(@json_decode($fileContent)->status == 'error'){
                return response()->json([
                    'status'=>'error',
                    'message'=>@json_decode($fileContent)->message->error
                ]);
            }
            file_put_contents($directory.$key.'.zip',$fileContent);
            $files[$key] = $fileContent;
        }

        $fileNames = array_keys($files);
        foreach($fileNames as $fileName){
            $rand    = Str::random(10);
            $dir     = base_path('temp/' . $rand);
            $extract = $this->extractZip(base_path('temp/' . $fileName.'.zip'), $dir);

            if ($extract == false) {
                $this->removeDir($dir);
                return response()->json([
                    'status'=>'error',
                    'message'=>['Something went wrong while extracting the update']
                ]);
            }

            if (!file_exists($dir . '/config.json')) {
                $this->removeDir($dir);
                return response()->json([
                    'status'=>'error',
                    'message'=>['Config file not found']
                ]);
            }

            $getConfig = file_get_contents($dir . '/config.json');
            $config    = json_decode($getConfig);

            $this->removeFile($directory . '/' . $fileName.'.zip');

            $mainFile = $dir . '/update.zip';
            if (!file_exists($mainFile)) {
                $this->removeDir($dir);
                return response()->json([
                    'status'=>'error',
                    'message'=>['Something went wrong while patching the update']
                ]);
            }


            //move file
            $extract = $this->extractZip(base_path('temp/' . $rand . '/update.zip'), base_path('../'));
            if ($extract == false) {
                return response()->json([
                    'status'=>'error',
                    'message'=>['Something went wrong while extracting the update']
                ]);
            }



            //Execute database
            if (file_exists($dir . '/update.sql')) {
                $sql = file_get_contents($dir . '/update.sql');
                DB::unprepared($sql);
            }

            $updateLog = new UpdateLog();
            $updateLog->version = $config->version;
            $updateLog->update_log = $config->changes;
            $updateLog->save();

            $this->removeDir($dir);

        }
        Artisan::call('optimize:clear');
        return response()->json([
            'status'=>'success',
            'message'=>['System updated successfully']
        ]);
    }

    public function systemUpdateLog(){
        
        $updates = UpdateLog::orderBy('id','desc')->paginate(getPaginate());
        return responseSuccess('success', ['Data fetched successfully'], ['updates' => $updates]);
    }

    protected function extractZip($file, $extractTo)
    {
        $zip = new \ZipArchive;
        $res = $zip->open($file);
        if ($res != true) {
            return false;
        }

        for( $i = 0 ; $i < $zip->numFiles ; $i++ ) {
            if ( $zip->getNameIndex( $i ) != '/' && $zip->getNameIndex( $i ) != '__MACOSX/_' ) {
                $zip->extractTo( $extractTo, array($zip->getNameIndex($i)) );
            }
        }

        $zip->close();
        return true;
    }

    protected function removeFile($path)
    {
        $fileManager = new FileManager();
        $fileManager->removeFile($path);
    }

    protected function removeDir($location)
    {
        $fileManager = new FileManager();
        $fileManager->removeDirectory($location);
    }

    public function health()
    {
        $dbOk = false;
        $dbError = null;
        try {
            DB::select('SELECT 1');
            $dbOk = true;
        } catch (\Exception $e) {
            $dbError = $e->getMessage();
        }

        $diskFree = disk_free_space(storage_path());
        $diskTotal = disk_total_space(storage_path());
        $diskUsedPercent = $diskTotal > 0 ? round((1 - $diskFree / $diskTotal) * 100, 1) : null;

        $status = 'healthy';
        if (!$dbOk || ($diskUsedPercent !== null && $diskUsedPercent >= 95)) {
            $status = 'critical';
        } elseif ($diskUsedPercent !== null && $diskUsedPercent >= 85) {
            $status = 'degraded';
        }

        return response()->json([
            'status' => 'success',
            'health' => $status,
            'database' => $dbOk ? 'ok' : 'unreachable',
            'database_error' => $dbError,
            'maintenance_mode' => app()->isDownForMaintenance(),
            'disk' => [
                'total_bytes' => $diskTotal,
                'free_bytes' => $diskFree,
                'used_percent' => $diskUsedPercent,
            ],
            'php_version' => phpversion(),
            'laravel_version' => app()->version(),
            'checked_at' => now()->toDateTimeString(),
        ]);
    }

    public function performance()
    {
        $dbStatus = [];
        try {
            foreach (DB::select('SHOW STATUS') as $row) {
                $dbStatus[$row->Variable_name] = $row->Value;
            }
        } catch (\Exception $e) {
            $dbStatus = ['error' => $e->getMessage()];
        }

        $uptime = (int) ($dbStatus['Uptime'] ?? 0);
        $questions = (int) ($dbStatus['Questions'] ?? 0);

        $jobsCount = null;
        $failedJobsCount = null;
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('jobs')) {
                $jobsCount = DB::table('jobs')->count();
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('failed_jobs')) {
                $failedJobsCount = DB::table('failed_jobs')->count();
            }
        } catch (\Exception $e) {
            // Queue tables are optional; leave counts null.
        }

        return response()->json([
            'status' => 'success',
            'metrics' => [
                'database' => [
                    'threads_connected' => (int) ($dbStatus['Threads_connected'] ?? 0),
                    'slow_queries' => (int) ($dbStatus['Slow_queries'] ?? 0),
                    'queries_per_second' => $uptime > 0 ? round($questions / $uptime, 2) : null,
                    'uptime_seconds' => $uptime,
                ],
                'queue' => [
                    'driver' => config('queue.default'),
                    'pending_jobs' => $jobsCount,
                    'failed_jobs' => $failedJobsCount,
                ],
                'php' => [
                    'version' => phpversion(),
                    'memory_usage_bytes' => memory_get_usage(true),
                    'memory_peak_bytes' => memory_get_peak_usage(true),
                ],
                'load_average' => function_exists('sys_getloadavg') ? sys_getloadavg() : null,
                'checked_at' => now()->toDateTimeString(),
            ],
        ]);
    }

    public function logs(Request $request)
    {
        $logFile = storage_path('logs/laravel.log');
        $limit = max(1, min(500, (int) $request->get('lines', 100)));

        if (!file_exists($logFile)) {
            return response()->json([
                'status' => 'success',
                'logs' => [],
                'note' => 'No log file exists yet.',
            ]);
        }

        // Tail the file without loading it whole.
        $handle = fopen($logFile, 'r');
        $position = filesize($logFile);
        $chunk = '';
        while ($position > 0) {
            $read = min(8192, $position);
            $position -= $read;
            fseek($handle, $position);
            $chunk = fread($handle, $read) . $chunk;
            if (substr_count($chunk, "\n") > $limit) {
                break;
            }
        }
        fclose($handle);
        $all = array_values(array_filter(explode("\n", $chunk), fn ($line) => $line !== ''));
        $lines = array_slice($all, -$limit);

        return response()->json([
            'status' => 'success',
            'logs' => $lines,
            'lines_returned' => count($lines),
            'file' => 'storage/logs/laravel.log',
        ]);
    }

    public function maintenance(Request $request)
    {
        $mode = $request->get('mode');

        if ($mode === 'on' || $mode === true || $mode === 'true') {
            Artisan::call('down');
        } elseif ($mode === 'off' || $mode === false || $mode === 'false') {
            Artisan::call('up');
        }

        $isDown = app()->isDownForMaintenance();

        return response()->json([
            'status' => 'success',
            'mode' => $isDown ? 'on' : 'off',
            'maintenance_mode' => $isDown,
        ]);
    }

    public function backup()
    {
        // Pure-PHP dump: no mysqldump binary and no spatie backup
        // package are available in this environment.
        $connection = config('database.connections.mysql');

        // This connection splits hosts into read/write arrays
        // (config/database.php); there is no top-level 'host' key.
        $host = $connection['host']
            ?? $connection['write']['host'][0]
            ?? $connection['read']['host'][0]
            ?? '127.0.0.1';

        try {
            $pdo = new \PDO(
                "mysql:host={$host};port={$connection['port']};dbname={$connection['database']};charset=utf8mb4",
                $connection['username'],
                $connection['password'],
                [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
            );
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Backup failed: could not connect to the database.',
            ], 500);
        }

        $tables = $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_COLUMN);
        $dump = "-- PixelGo backup " . now()->toDateTimeString() . "\n"
            . "-- Database: {$connection['database']}\n\n";

        foreach ($tables as $table) {
            $create = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(\PDO::FETCH_ASSOC);
            $dump .= "DROP TABLE IF EXISTS `{$table}`;\n" . $create['Create Table'] . ";\n\n";

            $stmt = $pdo->query("SELECT * FROM `{$table}`");
            while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
                $values = array_map(
                    fn ($value) => $value === null ? 'NULL' : $pdo->quote((string) $value),
                    array_values($row)
                );
                $columns = implode('`, `', array_keys($row));
                $dump .= "INSERT INTO `{$table}` (`{$columns}`) VALUES (" . implode(', ', $values) . ");\n";
            }
            $dump .= "\n";
        }

        $dir = storage_path('app/backups');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $filename = 'backup_' . now()->format('Ymd_His') . '.sql';
        $path = $dir . '/' . $filename;
        file_put_contents($path, $dump);

        return response()->json([
            'status' => 'success',
            'backup' => [
                'file' => 'storage/app/backups/' . $filename,
                'size_bytes' => filesize($path),
                'tables' => count($tables),
                'created_at' => now()->toDateTimeString(),
            ],
        ]);
    }


}