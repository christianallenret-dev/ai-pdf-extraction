<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('case_document_texts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('case_document_id')->constrained('case_documents')->cascadeOnDelete();
            $table->text('raw_text')->nullable();
            $table->string('extraction_method', 20)->nullable(); // 'pdf_text' | 'ocr'
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_document_texts');
    }
};
