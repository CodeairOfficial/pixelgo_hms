<?php

namespace App\Services;

use Illuminate\Support\Facades\Schema;

/**
 * B4: Vendor audit log writer.
 *
 * Best-effort only: audit logging must never break the request it records.
 * Every failure path is swallowed after a single log line. The audit_logs
 * table is created by migration 2026_11_17_000006; if it does not exist
 * (e.g. a database migrated before that file), log() is a silent no-op.
 */
class AuditLogger
{
    public static function log(string $action, array $context = []): bool
    {
        try {
            if (!Schema::hasTable('audit_logs')) {
                return false;
            }

            $owner = authOwner();
            $vendorId = getOwnerParentId();

            $actorId = $owner?->id;
            $actorName = $owner
                ? trim(($owner->firstname ?? '') . ' ' . ($owner->lastname ?? '')) ?: ($owner->username ?? null)
                : null;
            $actorRole = ($owner && $owner->parent_id == 0)
                ? 'Owner'
                : ($owner?->role?->name ?? 'Staff');

            // Login-as: the acting token carries the impersonator in cache.
            $impersonatedBy = null;
            try {
                $tokenId = $owner ? $owner->currentAccessToken()?->id : null;
                if ($tokenId) {
                    $impersonatedBy = \Illuminate\Support\Facades\Cache::get('login_as:' . $tokenId)['by_owner_id'] ?? null;
                }
            } catch (\Throwable $e) {
            }

            \DB::table('audit_logs')->insert([
                'owner_id' => $vendorId ?: null,
                'actor_id' => $actorId,
                'actor_name' => $actorName,
                'actor_role' => $actorRole,
                'impersonated_by' => $impersonatedBy ?? ($context['impersonated_by'] ?? null),
                'action' => $action,
                'entity_type' => $context['entity_type'] ?? null,
                'entity_id' => $context['entity_id'] ?? null,
                'outlet_id' => $context['outlet_id'] ?? (getCurrentOutletId() ?: null),
                'property_id' => $context['property_id'] ?? ((int) (request()->header('X-Property-Id') ?: session()->get('active_property_id', 0)) ?: null),
                'scope_mode' => $context['scope_mode'] ?? (session()->get('active_scope_mode', 'single')),
                'details' => isset($context['details']) ? json_encode($context['details']) : null,
                'ip_address' => request()->ip(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return true;
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Audit log write failed: ' . $e->getMessage());
            return false;
        }
    }
}
