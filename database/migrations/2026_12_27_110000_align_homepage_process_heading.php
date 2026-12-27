<?php

use App\Support\HomepageDesignDefaults;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        HomepageDesignDefaults::cleanupDatabase();
    }

    public function down(): void
    {
        // Process heading stays aligned with the homepage design.
    }
};
