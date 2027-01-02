<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'central';

    public function up(): void
    {
        Schema::connection('central')->dropIfExists('fiscal_year_registry');
    }

    public function down(): void
    {
        // The registry was duplicated metadata. The company fiscal_years table
        // is the single source of truth; no local restore is needed.
    }
};
