<?php

use App\Support\HomepageDesignDefaults;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        HomepageDesignDefaults::mergeIntoDatabase(false);
        HomepageDesignDefaults::cleanupDatabase();
    }

    public function down(): void
    {
        // Duplicate editor fields stay removed so homepage content is not split again.
    }
};
