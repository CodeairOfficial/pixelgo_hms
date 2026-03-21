<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Room;
use App\Models\Owner;

class CheckOwnerData extends Command
{
    protected $signature = 'owner:debug-data {email}';
    protected $description = 'Debug data visibility for owner';

    public function handle()
    {
        $email = $this->argument('email');
        $owner = Owner::where('email', $email)->first();

        if (!$owner) {
            $this->error('Owner not found');
            return;
        }

        $this->info("Owner ID: " . $owner->id);
        
        // Mock session/auth for global scopes if needed, but we query directly
        // The CurrentOwner trait uses getOwnerParentId() helper.
        // We can manually check the counts.
        
        $rooms = Room::where('owner_id', $owner->id)->get();
        $this->info("Total Rooms for Owner ID {$owner->id}: " . $rooms->count());
        
        foreach ($rooms as $room) {
            $this->line("- Room: {$room->room_number} (ID: {$room->id}) | Hotel ID: {$room->hotel_id} | Status: {$room->status}");
        }

        // Check if hotel_id is set correctly on owner's context?
        // The trait uses getCurrentHotelId().
        // If the API relies on this, and the owner has multiple hotels or none selected, it might return 0.
        
        $this->info("Done.");
    }
}
