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
        // 1. Departments
        Schema::create('hrm_departments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('department_name', 100);
            $table->integer('status')->default(1);
            $table->timestamps();
        });

        // 2. Positions
        Schema::create('hrm_positions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('position_name', 255);
            $table->text('position_details')->nullable();
            $table->timestamps();
        });

        // 3. Employee Attendance
        Schema::create('hrm_emp_attendance', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->unsignedBigInteger('employee_id'); // Linked to Staff ID
            $table->date('date');
            $table->time('sign_in')->nullable();
            $table->time('sign_out')->nullable();
            $table->string('staytime')->nullable();
            $table->timestamps();
            
            // Optional: Foreign key if strict integrity is desired
            // $table->foreign('employee_id')->references('id')->on('staff')->onDelete('cascade');
        });

        // 4. Awards
        Schema::create('hrm_awards', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('award_name', 50);
            $table->string('aw_description', 200)->nullable();
            $table->string('awr_gift_item', 50)->nullable();
            $table->date('date');
            $table->unsignedBigInteger('employee_id');
            $table->string('awarded_by', 30)->nullable();
            $table->timestamps();
        });

        // 5. Candidate Basic Info
        Schema::create('hrm_candidate_basic_info', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('first_name', 30);
            $table->string('last_name', 30);
            $table->string('email', 50);
            $table->string('phone', 20);
            $table->string('alter_phone', 20)->nullable();
            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();
            $table->text('picture')->nullable();
            $table->timestamps();
        });

        // 6. Candidate Education Info
        Schema::create('hrm_candidate_education_info', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('candidate_id'); // Link to hrm_candidate_basic_info
            $table->string('degree_name', 30);
            $table->string('university_name', 50);
            $table->string('cgp', 30)->nullable();
            $table->string('comments', 50)->nullable();
            $table->string('sequence', 10)->nullable();
            $table->timestamps();
        });

        // 7. Candidate Work Experience
        Schema::create('hrm_candidate_work_experience', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('candidate_id'); // Link to hrm_candidate_basic_info
            $table->string('company_name', 50);
            $table->string('working_period', 50)->nullable();
            $table->string('duties', 30)->nullable();
            $table->string('supervisor', 50)->nullable();
            $table->string('sequence', 10)->nullable();
            $table->timestamps();
        });

        // 8. Job Advertisements
        Schema::create('hrm_job_advertisements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->unsignedBigInteger('position_id'); // Link to hrm_positions
            $table->date('adv_circular_date');
            $table->date('circular_deadline');
            $table->text('adv_file')->nullable();
            $table->text('adv_details')->nullable();
            $table->timestamps();
        });

        // 9. Candidate Shortlist
        Schema::create('hrm_candidate_shortlist', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('candidate_id');
            $table->unsignedBigInteger('job_adv_id');
            $table->date('date_of_shortlist');
            $table->date('interview_date');
            $table->timestamps();
        });

        // 10. Candidate Interviews
        Schema::create('hrm_candidate_interviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('candidate_id');
            $table->unsignedBigInteger('job_adv_id');
            $table->date('interview_date');
            $table->unsignedBigInteger('interviewer_id'); // Staff ID
            $table->string('interview_marks', 50)->nullable();
            $table->string('written_total_marks', 50)->nullable();
            $table->string('mcq_total_marks', 50)->nullable();
            $table->string('total_marks', 30)->nullable();
            $table->string('recommendation', 50)->nullable();
            $table->string('selection', 50)->nullable();
            $table->text('details')->nullable();
            $table->timestamps();
        });

        // 11. Candidate Selection
        Schema::create('hrm_candidate_selection', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('candidate_id');
            $table->unsignedBigInteger('employee_id')->nullable(); // If converted to employee
            $table->unsignedBigInteger('position_id');
            $table->string('selection_terms', 50)->nullable();
            $table->timestamps();
        });

        // 12. Employee Performance
        Schema::create('hrm_employee_performance', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->unsignedBigInteger('employee_id');
            $table->string('note', 50)->nullable();
            $table->date('date');
            $table->string('note_by', 50)->nullable();
            $table->integer('number_of_star')->default(0);
            $table->string('status', 50)->nullable();
            $table->string('updated_by', 50)->nullable();
            $table->timestamps();
        });

        // 13. Employee Salary Payment
        Schema::create('hrm_employee_salary_payment', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->unsignedBigInteger('employee_id');
            $table->decimal('total_salary', 10, 2)->default(0);
            $table->string('total_working_minutes', 50)->nullable();
            $table->string('working_period', 50)->nullable();
            $table->decimal('payment_due', 10, 2)->default(0);
            $table->date('payment_date');
            $table->string('paid_by', 50)->nullable();
            $table->timestamps();
        });

        // 14. Employee History
        Schema::create('hrm_employee_history', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->string('position', 30)->nullable();
            $table->string('first_name', 30)->nullable();
            $table->string('last_name', 30)->nullable();
            $table->string('email', 50)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('alter_phone', 30)->nullable();
            $table->text('present_address')->nullable();
            $table->text('permanent_address')->nullable();
            $table->text('picture')->nullable();
            $table->string('degree_name', 30)->nullable();
            $table->string('university_name', 50)->nullable();
            $table->string('cgp', 30)->nullable();
            $table->string('passing_year', 30)->nullable();
            $table->string('company_name', 30)->nullable();
            $table->string('working_period', 30)->nullable();
            $table->string('duties', 30)->nullable();
            $table->string('supervisor', 30)->nullable();
            $table->text('signature')->nullable();
            $table->timestamps();
        });

        // 15. Weekly Holidays
        Schema::create('hrm_weekly_holidays', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('dayname', 30);
            $table->timestamps();
        });

        // 16. Payroll Holidays
        Schema::create('hrm_payroll_holidays', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('holiday_name', 30);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('no_of_days', 30)->nullable();
            $table->string('created_by', 30)->nullable();
            $table->string('updated_by', 30)->nullable();
            $table->timestamps();
        });

        // 17. Leave Applications
        Schema::create('hrm_leave_applications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->unsignedBigInteger('employee_id');
            $table->date('apply_strt_date');
            $table->date('apply_end_date');
            $table->date('leave_aprv_strt_date')->nullable();
            $table->date('leave_aprv_end_date')->nullable();
            $table->string('num_aprv_day', 15)->nullable();
            $table->string('reason', 100)->nullable();
            $table->text('apply_hard_copy')->nullable();
            $table->date('apply_date');
            $table->date('approve_date')->nullable();
            $table->string('approved_by', 30)->nullable();
            $table->string('leave_type', 50)->nullable();
            $table->string('status')->default('pending'); // pending, approved, rejected
            $table->timestamps();
        });

        // 18. Grand Loans
        Schema::create('hrm_grand_loans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->unsignedBigInteger('employee_id');
            $table->string('permission_by', 30)->nullable();
            $table->string('loan_details', 255)->nullable();
            $table->decimal('amount', 10, 2);
            $table->decimal('interest_rate', 5, 2)->default(0);
            $table->decimal('installment', 10, 2);
            $table->string('installment_period', 30)->nullable();
            $table->decimal('repayment_amount', 10, 2);
            $table->date('date_of_approve')->nullable();
            $table->date('repayment_start_date')->nullable();
            $table->string('created_by', 30)->nullable();
            $table->string('updated_by', 30)->nullable();
            $table->string('loan_status', 30)->default('pending');
            $table->timestamps();
        });

        // 19. Loan Installments
        Schema::create('hrm_loan_installments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_id');
            $table->unsignedBigInteger('employee_id');
            $table->decimal('installment_amount', 10, 2);
            $table->decimal('payment', 10, 2)->default(0);
            $table->date('date');
            $table->string('received_by', 30)->nullable();
            $table->string('installment_no', 20)->nullable();
            $table->string('notes', 80)->nullable();
            $table->timestamps();
        });

        // 20. Salary Types
        Schema::create('hrm_salary_types', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->string('sal_name', 30);
            $table->string('salary_type', 30); // Monthly, Hourly, etc.
            $table->decimal('default_amount', 10, 2)->default(0);
            $table->string('status', 30)->default('active');
            $table->timestamps();
        });

        // 21. Salary Sheet Generate
        Schema::create('hrm_salary_sheet_generate', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_id')->default(0);
            $table->unsignedBigInteger('hotel_id')->default(0);
            $table->unsignedBigInteger('employee_id');
            $table->date('gdate');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('generate_by', 30)->nullable();
            $table->timestamps();
        });

        // 22. Employee Salary Setup
        Schema::create('hrm_employee_salary_setup', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->string('sal_type', 30)->nullable();
            $table->unsignedBigInteger('salary_type_id');
            $table->decimal('amount', 10, 2);
            $table->string('update_id', 30)->nullable();
            $table->timestamps();
        });

        // 23. Salary Setup Header
        Schema::create('hrm_salary_setup_header', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('salary_type_id');
            $table->string('salary_payable', 30)->nullable();
            $table->string('absent_deduct', 30)->nullable();
            $table->string('tax_manager', 30)->nullable();
            $table->string('status', 30)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hrm_salary_setup_header');
        Schema::dropIfExists('hrm_employee_salary_setup');
        Schema::dropIfExists('hrm_salary_sheet_generate');
        Schema::dropIfExists('hrm_salary_types');
        Schema::dropIfExists('hrm_loan_installments');
        Schema::dropIfExists('hrm_grand_loans');
        Schema::dropIfExists('hrm_leave_applications');
        Schema::dropIfExists('hrm_payroll_holidays');
        Schema::dropIfExists('hrm_weekly_holidays');
        Schema::dropIfExists('hrm_employee_history');
        Schema::dropIfExists('hrm_employee_salary_payment');
        Schema::dropIfExists('hrm_employee_performance');
        Schema::dropIfExists('hrm_candidate_selection');
        Schema::dropIfExists('hrm_candidate_interviews');
        Schema::dropIfExists('hrm_candidate_shortlist');
        Schema::dropIfExists('hrm_job_advertisements');
        Schema::dropIfExists('hrm_candidate_work_experience');
        Schema::dropIfExists('hrm_candidate_education_info');
        Schema::dropIfExists('hrm_candidate_basic_info');
        Schema::dropIfExists('hrm_awards');
        Schema::dropIfExists('hrm_emp_attendance');
        Schema::dropIfExists('hrm_positions');
        Schema::dropIfExists('hrm_departments');
    }
};
