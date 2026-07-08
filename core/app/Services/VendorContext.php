<?php

namespace App\Services;

use App\Models\VendorWebsite;
use App\Models\VendorWebsiteModule;
use App\Models\Owner;
use App\Models\Hotel;
use Illuminate\Support\Facades\Request;

class VendorContext
{
    protected $website;
    protected $owner;
    protected $hotel;
    protected $activeModule;
    protected $isVendorSite = false;

    public function setContext(VendorWebsite $website, ?VendorWebsiteModule $module = null)
    {
        $this->website = $website;
        $this->owner = $website->owner;
        $this->activeModule = $module;

        if ($module && $module->hotel) {
            $this->hotel = $module->hotel;
        } elseif ($website->hotel) {
            $this->hotel = $website->hotel;
        } else {
            $firstModule = $website->activeModules()->whereNotNull('hotel_id')->first();
            $this->hotel = $firstModule?->hotel;
        }

        $this->isVendorSite = true;
    }

    public function isVendorSite(): bool
    {
        return $this->isVendorSite;
    }

    public function getWebsite(): ?VendorWebsite
    {
        return $this->website;
    }

    /**
     * Alias for getWebsite() - used by activeTemplateName helper
     */
    public function getVendor(): ?VendorWebsite
    {
        return $this->website;
    }

    public function getActiveModule(): ?VendorWebsiteModule
    {
        return $this->activeModule;
    }

    public function getOwner(): ?Owner
    {
        return $this->owner;
    }

    public function getHotel(): ?Hotel
    {
        return $this->hotel;
    }

    public function getOwnerId(): ?int
    {
        return $this->owner ? $this->owner->id : null;
    }

    public function getHotelId(): ?int
    {
        return $this->hotel ? $this->hotel->id : null;
    }

    /**
     * Get all business modules active on this website
     */
    public function getActiveModules()
    {
        if (!$this->website) return collect();
        return $this->website->activeModules;
    }

    /**
     * Get the outlet context for the current active module
     */
    public function getActiveOutlets()
    {
        if (!$this->activeModule) return collect();
        return $this->activeModule->outlet_list;
    }
}
