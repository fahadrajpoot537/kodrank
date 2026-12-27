<?php

use App\Support\HomepageDesignDefaults;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        HomepageDesignDefaults::mergeIntoDatabase(true);
    }

    public function down(): void
    {
        // CMS JSON fields stay in place so editor content is not removed.
    }
};
