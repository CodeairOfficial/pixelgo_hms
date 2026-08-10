<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $this->migrateKycFilesToHotelSpecificFolders();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Note: This migration is not easily reversible as it involves file system changes
        // Manual intervention would be required to move files back to the global folder
        Log::warning('KYC file migration reversal requires manual intervention');
    }

    /**
     * Migrate existing KYC files to hotel-specific folders
     */
    private function migrateKycFilesToHotelSpecificFolders()
    {
        $migratedCount = 0;
        $errorCount = 0;
        $skippedCount = 0;

        Log::info('Starting KYC file migration to hotel-specific folders');

        // Get all guests with KYC images and their associated booking/owner information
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
            ->whereNotNull('guests.id_proof_front_image')
            ->orWhereNotNull('guests.id_proof_back_image')
            ->get();

        foreach ($guests as $guest) {
            try {
                $this->migrateGuestKycFiles($guest, $migratedCount, $errorCount, $skippedCount);
            } catch (\Exception $e) {
                $errorCount++;
                Log::error("Error migrating KYC files for guest {$guest->guest_id}: " . $e->getMessage());
            }
        }

        Log::info("KYC file migration completed. Migrated: {$migratedCount}, Errors: {$errorCount}, Skipped: {$skippedCount}");
    }

    /**
     * Migrate KYC files for a specific guest
     */
    private function migrateGuestKycFiles($guest, &$migratedCount, &$errorCount, &$skippedCount)
    {
        $oldBasePath = public_path('assets/images/guest_identity');
        $newBasePath = public_path("assets/images/{$guest->owner_id}/guest_identity");

        // Create new hotel-specific directory if it doesn't exist
        if (!File::exists($newBasePath)) {
            File::makeDirectory($newBasePath, 0755, true);
        }

        $updates = [];
        $filesToMove = [];

        // Process front image
        if ($guest->id_proof_front_image) {
            $result = $this->processImageFile(
                $guest->id_proof_front_image,
                $guest->booking_number,
                $oldBasePath,
                $newBasePath,
                $guest->owner_id,
                'front'
            );

            if ($result['success']) {
                $updates['id_proof_front_image'] = $result['newPath'];
                $filesToMove[] = $result['moveOperation'];
            } elseif ($result['skip']) {
                $skippedCount++;
            } else {
                $errorCount++;
                return;
            }
        }

        // Process back image
        if ($guest->id_proof_back_image) {
            $result = $this->processImageFile(
                $guest->id_proof_back_image,
                $guest->booking_number,
                $oldBasePath,
                $newBasePath,
                $guest->owner_id,
                'back'
            );

            if ($result['success']) {
                $updates['id_proof_back_image'] = $result['newPath'];
                $filesToMove[] = $result['moveOperation'];
            } elseif ($result['skip']) {
                $skippedCount++;
            } else {
                $errorCount++;
                return;
            }
        }

        // Move files and update database if we have updates
        if (!empty($updates)) {
            // Move the actual files
            foreach ($filesToMove as $moveOp) {
                if (!File::move($moveOp['from'], $moveOp['to'])) {
                    throw new \Exception("Failed to move file from {$moveOp['from']} to {$moveOp['to']}");
                }
            }

            // Update database with new paths
            DB::table('guests')
                ->where('id', $guest->guest_id)
                ->update($updates);

            $migratedCount++;
            Log::info("Successfully migrated KYC files for guest {$guest->guest_id} to hotel {$guest->owner_id}");
        }
    }

    /**
     * Process a single image file for migration
     */
    private function processImageFile($imagePath, $bookingNumber, $oldBasePath, $newBasePath, $ownerId, $type)
    {
        // Check if the path already contains hotel-specific structure
        if (strpos($imagePath, "assets/images/{$ownerId}/guest_identity") !== false) {
            return ['success' => false, 'skip' => true, 'reason' => 'Already in hotel-specific folder'];
        }

        // Determine the old file path
        $oldFilePath = null;
        $filename = basename($imagePath);

        // Try different possible old path structures
        $possibleOldPaths = [
            "{$oldBasePath}/{$bookingNumber}/{$filename}",
            "{$oldBasePath}/{$filename}",
            public_path($imagePath)
        ];

        foreach ($possibleOldPaths as $path) {
            if (File::exists($path)) {
                $oldFilePath = $path;
                break;
            }
        }

        if (!$oldFilePath) {
            Log::warning("Original file not found for guest image: {$imagePath}");
            return ['success' => false, 'skip' => true, 'reason' => 'Original file not found'];
        }

        // Create booking-specific directory in new location
        $newBookingPath = "{$newBasePath}/{$bookingNumber}";
        if (!File::exists($newBookingPath)) {
            File::makeDirectory($newBookingPath, 0755, true);
        }

        $newFilePath = "{$newBookingPath}/{$filename}";
        $newRelativePath = "assets/images/{$ownerId}/guest_identity/{$bookingNumber}/{$filename}";

        // Check if destination file already exists
        if (File::exists($newFilePath)) {
            Log::warning("Destination file already exists: {$newFilePath}");
            return ['success' => false, 'skip' => true, 'reason' => 'Destination file exists'];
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
};