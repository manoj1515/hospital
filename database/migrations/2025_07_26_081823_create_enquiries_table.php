<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('enquiries', function (Blueprint $table) {
		$table->id();
		$table->unsignedBigInteger('lead_id');
		$table->enum('status', ['Pending', 'Contacted', 'Not Interested', 'Visit Scheduled'])->default('Pending');
		$table->text('remark')->nullable();
		$table->date('followup_date')->nullable();
		$table->unsignedBigInteger('created_by')->nullable(); // ID of team member
		$table->timestamps();

		$table->foreign('lead_id')->references('id')->on('leads')->onDelete('cascade');
	});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enquiries');
    }
};
