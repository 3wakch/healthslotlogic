<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasColumn('appointments', 'patient_name')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->dropColumn(['patient_name', 'is_first_visit', 'appointment_type']);
            });
            Schema::table('appointments', function (Blueprint $table) {
                $table->enum('appointment_type', ['general', 'specialist']);
                $table->enum('consultation_type', ['first', 'followup'])->after('appointment_type');
            });
        }

        if (Schema::hasColumn('inference_results', 'trace')) {
            Schema::table('inference_results', function (Blueprint $table) { $table->dropColumn('trace'); });
            Schema::table('inference_results', function (Blueprint $table) {
                $table->json('activated_rules')->after('appointment_id');
                $table->text('explanation')->nullable()->after('deductions');
            });
        }
    }

    public function down(): void {}
};
