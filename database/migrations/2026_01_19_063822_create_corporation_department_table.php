<?php

use App\Models\LgOrg\Corporation;
use App\Models\LgOrg\Department;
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
        Schema::create('corporation_department', function (Blueprint $table) {
            $table->foreignIdFor(Corporation::class);
            $table->foreignIdFor(Department::class);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('corporation_department');
    }
};
