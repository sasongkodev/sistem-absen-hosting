<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role', 20)->default('karyawan')->after('password')->index();
            $table->string('nik', 32)->nullable()->unique()->after('role');
            $table->foreignId('division_id')->nullable()->after('nik')->constrained('divisions')->nullOnDelete();
            $table->foreignId('office_location_id')->nullable()->after('division_id')->constrained('office_locations')->nullOnDelete();
            $table->string('job_title')->nullable()->after('office_location_id');
            $table->string('status', 20)->default('aktif')->after('job_title')->index();
            $table->date('joined_at')->nullable()->after('status');
            $table->unsignedSmallInteger('leave_balance')->default(12)->after('joined_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('office_location_id');
            $table->dropConstrainedForeignId('division_id');
            $table->dropColumn([
                'role',
                'nik',
                'job_title',
                'status',
                'joined_at',
                'leave_balance',
            ]);
        });
    }
};
