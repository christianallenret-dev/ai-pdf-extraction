<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('case_extractions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_document_id')->constrained('case_documents')->cascadeOnDelete();
            $table->string('ai_model', 100)->nullable();
            $table->jsonb('raw_response')->nullable();
            $table->jsonb('extracted_fields')->nullable();
            $table->jsonb('confidence_scores')->nullable();
            $table->decimal('overall_confidence', 4, 3)->nullable();
            $table->string('status', 20)->default('pending_review');
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_extractions');
    }
};
