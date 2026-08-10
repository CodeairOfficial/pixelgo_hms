<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class MigrateKycFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'kyc:migrate-to-hotel-folders {--dry-run : Run without making actual changes} {--force : Force migration without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate existing KYC files from global folder to hotel-specific folders';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $force = $this->option('force');

        $this->info('KYC File Migration Tool');
        $this->info('=======================');

        if ($dryRun) {
            $this->warn('DRY RUN MODE - No actual changes will be made');
        }

        // Get statistics first
        $stats = $this->getStatistics();
        
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total guests with KYC images', $stats['total_guests']],
                ['Unique hotels affected', $stats['unique_hotels']],
                ['Total image files to migrate', $stats['total_files']],
                ['Estimated disk space', $this->formatBytes($stats['total_size'])]
            ]
        );

        if ($stats['total_guests'] === 0) {
            $this->info('No KYC files found to migrate.');
            return 0;
        }

        if (!$force && !$dryRun) {
            if (!$this->confirm('Do you want to proceed with the migration?')) {
                $this->info('Migration cancelled.');
                return 0;
            }
        }

        return $this->performMigration($dryRun);
    }

    /**
     * Get migration statistics
     */
    private function getStatistics()
    {
        $guests = DB::table('guests')
            ->join('bookings', 'guests.id', '=', 'bookings.guest_id')
            ->join('owners', 'bookings.owner_id', '=', 'owners.id')
            ->select(
                'guests.id as guest_id',
                'guests.id_proof_front_image',
                'guests.id_proof_back_image',
                'bookings.booking_number',
                'owners.id as owner_id'
            )
            ->where(function($query) {
                $query->whereNotNull('guests.id_proof_front_image')
                      ->orWhereNotNull('guests.id_proof_back_image');
            })
            ->get();

        $totalFiles = 0;
        $totalSize = 0;
        $uniqueHotels = [];

        foreach ($guests as $guest) {
            $uniqueHotels[$guest->owner_id] = true;

            if ($guest->id_proof_front_image) {
                $filePath = $this->findExistingFile($guest->id_proof_front_image, $guest->booking_number);
                if ($filePath && File::exists($filePath)) {
                    $totalFiles++;
                    $totalSize += File::size($filePath);
                }
            }

            if ($guest->id_proof_back_image) {
                $filePath = $this->findExistingFile($guest->id_proof_back_image, $guest->booking_number);
                if ($filePath && File::exists($filePath)) {
                    $totalFiles++;
                    $totalSize += File::size($filePath);
                }
            }
        }

        return [
            'total_guests' => $guests->count(),
            'unique_hotels' => count($uniqueHotels),
            'total_files' => $totalFiles,
            'total_size' => $totalSize
        ];
    }

    /**
     * Perform the actual migration
     */
    private function performMigration($dryRun)
    {
        $migratedCount = 0;
        $errorCount = 0;
        $skippedCount = 0;

        $guests = DB::table('guests')
            ->join('bookings', 'guests.id', '=', 'bookings.guest_id')
            ->join('owners', 'bookings.owner_id', '=', 'owners.id')
            ->select(
                'guests.id as guest_id',
                'guests.id_proof_front_image',
                'guests.id_proof_back_image',
                'bookings.booking_number',
                'owners.id as owner_id'
            )
            ->where(function($query) {
                $query->whereNotNull('guests.id_proof_front_image')
                      ->orWhereNotNull('guests.id_proof_back_image');
            })
            ->get();

        $progressBar = $this->output->createProgressBar($guests->count());
        $progressBar->start();

        foreach ($guests as $guest) {
            try {
                $result = $this->migrateGuestKycFiles($guest, $dryRun);
                
                if ($result['migrated']) {
                    $migratedCount++;
                } elseif ($result['skipped']) {
                    $skippedCount++;
                } else {
                    $errorCount++;
                }

            } catch (\Exception $e) {
                $errorCount++;
                $this->error("\nError migrating guest {$guest->guest_id}: " . $e->getMessage());
                Log::error("KYC Migration Error for guest {$guest->guest_id}: " . $e->getMessage());
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine(2);

        // Display results
        $this->table(
            ['Result', 'Count'],
            [
                ['Successfully migrated', $migratedCount],
                ['Skipped (already migrated/not found)', $skippedCount],
                ['Errors', $errorCount]
            ]
        );

        if ($dryRun) {
            $this->info('DRY RUN completed. No actual changes were made.');
        } else {
            $this->info('Migration completed successfully!');
        }

        return $errorCount > 0 ? 1 : 0;
    }

    /**
     * Migrate KYC files for a specific guest
     */
    private function migrateGuestKycFiles($guest, $dryRun)
    {
        $newBasePath = public_path("assets/images/{$guest->owner_id}/guest_identity");
        $updates = [];
        $filesToMove = [];

        // Process front image
        if ($guest->id_proof_front_image) {
            $result = $this->processImageFile(
                $guest->id_proof_front_image,
                $guest->booking_number,
                $newBasePath,
                $guest->owner_id,
                'front'
            );

            if ($result['success']) {
                $updates['id_proof_front_image'] = $result['newPath'];
                $filesToMove[] = $result['moveOperation'];
            } elseif ($result['skip']) {
                return ['migrated' => false, 'skipped' => true, 'error' => false];
            } else {
                return ['migrated' => false, 'skipped' => false, 'error' => true];
            }
        }

        // Process back image
        if ($guest->id_proof_back_image) {
            $result = $this->processImageFile(
                $guest->id_proof_back_image,
                $guest->booking_number,
                $newBasePath,
                $guest->owner_id,
                'back'
            );

            if ($result['success']) {
                $updates['id_proof_back_image'] = $result['newPath'];
                $filesToMove[] = $result['moveOperation'];
            } elseif ($result['skip']) {
                return ['migrated' => false, 'skipped' => true, 'error' => false];
            } else {
                return ['migrated' => false, 'skipped' => false, 'error' => true];
            }
        }

        // Perform actual migration if not dry run
        if (!empty($updates) && !$dryRun) {
            // Create directory structure
            if (!File::exists($newBasePath)) {
                File::makeDirectory($newBasePath, 0755, true);
            }

            $newBookingPath = "{$newBasePath}/{$guest->booking_number}";
            if (!File::exists($newBookingPath)) {
                File::makeDirectory($newBookingPath, 0755, true);
            }

            // Move files
            foreach ($filesToMove as $moveOp) {
                if (!File::move($moveOp['from'], $moveOp['to'])) {
                    throw new \Exception("Failed to move file from {$moveOp['from']} to {$moveOp['to']}");
                }
            }

            // Update database
            DB::table('guests')
                ->where('id', $guest->guest_id)
                ->update($updates);
        }

        return ['migrated' => !empty($updates), 'skipped' => false, 'error' => false];
    }

    /**
     * Process a single image file for migration
     */
    private function processImageFile($imagePath, $bookingNumber, $newBasePath, $ownerId, $type)
    {
        // Check if already in hotel-specific structure
        if (strpos($imagePath, "assets/images/{$ownerId}/guest_identity") !== false) {
            return ['success' => false, 'skip' => true];
        }

        $oldFilePath = $this->findExistingFile($imagePath, $bookingNumber);
        
        if (!$oldFilePath || !File::exists($oldFilePath)) {
            return ['success' => false, 'skip' => true];
        }

        $filename = basename($imagePath);
        $newFilePath = "{$newBasePath}/{$bookingNumber}/{$filename}";
        $newRelativePath = "assets/images/{$ownerId}/guest_identity/{$bookingNumber}/{$filename}";

        if (File::exists($newFilePath)) {
            return ['success' => false, 'skip' => true];
        }

        return [
            'success' => true,
            'skip' => false,
            'newPath' => $newRelativePath,
            'moveOperation' => [
                'from' => $oldFilePath,
                'to' => $newFilePath
            ]
        ];
    }

    /**
     * Find existing file in various possible locations
     */
    private function findExistingFile($imagePath, $bookingNumber)
    {
        $filename = basename($imagePath);
        $oldBasePath = public_path('assets/images/guest_identity');

        $possiblePaths = [
            "{$oldBasePath}/{$bookingNumber}/{$filename}",
            "{$oldBasePath}/{$filename}",
            public_path($imagePath)
        ];

        foreach ($possiblePaths as $path) {
            if (File::exists($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }
}