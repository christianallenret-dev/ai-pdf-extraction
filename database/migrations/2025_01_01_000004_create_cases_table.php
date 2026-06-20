<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_document_id')->nullable()->constrained('case_documents');
            $table->foreignId('case_extraction_id')->nullable()->constrained('case_extractions');
            $table->string('case_number', 100)->unique();
            $table->string('case_type', 20);
            $table->string('court_branch', 150)->nullable();
            $table->string('judge', 150)->nullable();
            $table->string('plaintiff')->nullable();
            $table->string('defendant')->nullable();
            $table->date('filing_date')->nullable();
            $table->jsonb('hearing_dates')->nullable();
            $table->text('case_summary')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamps();

            $table->index('case_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};
