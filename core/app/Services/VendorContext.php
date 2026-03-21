<?php

namespace App\Services;

use App\Models\VendorWebsite;
use App\Models\Owner;
use App\Models\Hotel;
use Illuminate\Support\Facades\Request;

class VendorContext
{
    protected $website;
    protected $owner;
    protected $hotel;
    protected $isVendorSite = false;

    /**
     * Set the current vendor context based on the website model.
     *
     * @param VendorWebsite $website
     */
    public function setContext(VendorWebsite $website)
    {
        $this->website = $website;
        $this->owner = $website->owner;
        $this->hotel = $website->hotel;
        $this->isVendorSite = true;
    }

    /**
     * Check if the current request is for a vendor site.
     *
     * @return bool
     */
    public function isVendorSite(): bool
    {
        return $this->isVendorSite;
    }

    /**
     * Get the current vendor website model.
     *
     * @return VendorWebsite|null
     */
    public function getWebsite()
    {
        return $this->website;
    }

    /**
     * Get the current owner model.
     *
     * @return Owner|null
     */
    public function getOwner()
    {
        return $this->owner;
    }

    /**
     * Get the current hotel model.
     *
     * @return Hotel|null
     */
    public function getHotel()
    {
        return $this->hotel;
    }

    /**
     * Get the current owner ID.
     *
     * @return int|null
     */
    public function getOwnerId()
    {
        return $this->owner ? $this->owner->id : null;
    }

    /**
     * Get the current hotel ID.
     *
     * @return int|null
     */
    public function getHotelId()
    {
        return $this->hotel ? $this->hotel->id : null;
    }
}
