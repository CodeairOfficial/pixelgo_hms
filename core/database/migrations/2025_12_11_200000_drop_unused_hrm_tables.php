<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('hrm_job_advertisements');
        Schema::dropIfExists('hrm_candidate_education_info');
        Schema::dropIfExists('hrm_candidate_work_experience');
        Schema::dropIfExists('hrm_candidate_basic_info');
        Schema::dropIfExists('hrm_candidate_selection');
        Schema::dropIfExists('hrm_candidate_interviews');
        Schema::dropIfExists('hrm_candidate_shortlist');
        Schema::dropIfExists('hrm_awards');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // We are not recreating them as they are unused and removed features.
    }
};
