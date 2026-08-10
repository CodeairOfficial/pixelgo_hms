<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $this->addIndexSafe('deposits', ['user_id', 'status'], 'idx_deposits_user_status');
        $this->addIndexSafe('deposits', ['owner_id', 'status'], 'idx_deposits_owner_status');
        $this->addIndexSafe('withdrawals', ['user_id', 'status'], 'idx_withdrawals_user_status');
        $this->addIndexSafe('withdrawals', ['owner_id', 'status'], 'idx_withdrawals_owner_status');
        $this->addIndexSafe('users', ['status'], 'idx_users_status');
        $this->addIndexSafe('owners', ['status'], 'idx_owners_status');
        $this->addIndexSafe('admin_notifications', ['is_read', 'created_at'], 'idx_admin_notif_read_created');
        $this->addIndexSafe('support_tickets', ['status', 'created_at'], 'idx_tickets_status_created');
        $this->addIndexSafe('user_logins', ['user_id', 'created_at'], 'idx_user_logins_user_created');
    }

    /**
     * Helper to add indexes safely without throwing duplicate index exceptions.
     */
    protected function addIndexSafe($table, array $columns, $indexName)
    {
        if (!Schema::hasTable($table)) {
            return;
        }

        foreach ($columns as $col) {
            if (!Schema::hasColumn($table, $col)) {
                return;
            }
        }

        try {
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $indexes = $sm->listTableIndexes($table);
            
            if (array_key_exists(strtolower($indexName), array_change_key_case($indexes, CASE_LOWER))) {
                return;
            }
        } catch (\Exception $e) {
            // Fallback check via raw query if Doctrine DBAL is not available or errors
            try {
                $exists = DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$indexName]);
                if (!empty($exists)) {
                    return;
                }
            } catch (\Exception $ex) {
                return;
            }
        }

        Schema::table($table, function (Blueprint $tableBlueprint) use ($columns, $indexName) {
            try {
                $tableBlueprint->index($columns, $indexName);
            } catch (\Exception $e) {
                // Ignore duplicate index errors silently
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $this->dropIndexSafe('deposits', 'idx_deposits_user_status');
        $this->dropIndexSafe('deposits', 'idx_deposits_owner_status');
        $this->dropIndexSafe('withdrawals', 'idx_withdrawals_user_status');
        $this->dropIndexSafe('withdrawals', 'idx_withdrawals_owner_status');
        $this->dropIndexSafe('users', 'idx_users_status');
        $this->dropIndexSafe('owners', 'idx_owners_status');
        $this->dropIndexSafe('admin_notifications', 'idx_admin_notif_read_created');
        $this->dropIndexSafe('support_tickets', 'idx_tickets_status_created');
        $this->dropIndexSafe('user_logins', 'idx_user_logins_user_created');
    }

    protected function dropIndexSafe($table, $indexName)
    {
        if (!Schema::hasTable($table)) {
            return;
        }
        try {
            Schema::table($table, function (Blueprint $tableBlueprint) use ($indexName) {
                $tableBlueprint->dropIndex($indexName);
            });
        } catch (\Exception $e) {
            // Ignore if index doesn't exist
        }
    }
};
