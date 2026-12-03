<?php

use App\Enums\ScanAction;
use App\Enums\ScanSource;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_id')
                ->constrained('profiles')
                ->cascadeOnDelete();
            $table->string('source', 10)->default(ScanSource::LINK->value);
            $table->string('action', 20)->default(ScanAction::VIEW->value);
            $table->string('user_agent', 512)->nullable();
            $table->string('device_type', 20)->default('other');
            $table->char('country', 2)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();

            $table->index(['profile_id', 'created_at']);
            $table->index(['profile_id', 'source']);
            $table->index(['profile_id', 'action']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scans');
    }
};
