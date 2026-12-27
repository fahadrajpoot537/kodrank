<?php

use App\Support\HomepageDesignDefaults;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        HomepageDesignDefaults::mergeIntoDatabase(false);
    }

    public function down(): void
    {
        // Hero video fields stay in CMS so uploaded homepage media is not removed.
    }
};
