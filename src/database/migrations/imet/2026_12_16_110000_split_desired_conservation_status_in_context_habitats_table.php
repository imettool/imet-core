<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use ImetCore\Helpers\Database;

return new class extends Migration
{
    private const string NUMERIC_PATTERN = '^-{0,1}[0-9]{1,6}([.][0-9]{1,2}){0,1}$';

    /**
     * Run the migrations.
     *
     * "DesiredConservationStatus" (decimal) is kept for ImetV1, "DescriptionOptimalStatus" (text) is added for ImetV2.
     */
    public function up(): void
    {
        $habitats_table = Database::getTable(Database::IMET_SCHEMA, 'context_habitats');
        $forms_table = Database::getTable(Database::IMET_SCHEMA, 'forms');

        // 1. Create the new column
        Schema::table($habitats_table, function (Blueprint $table): void {
            $table->text('DescriptionOptimalStatus')->nullable();
        });

        // 2. Move existing values to the new column (only ImetV2 assessments)
        DB::table($habitats_table)
            ->whereNotNull('DesiredConservationStatus')
            ->whereIn('FormID', DB::table($forms_table)->select('FormID')->where('version', 'v2'))
            ->update([
                'DescriptionOptimalStatus' => DB::raw('CAST("DesiredConservationStatus" AS text)'),
                'DesiredConservationStatus' => null,
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $habitats_table = Database::getTable(Database::IMET_SCHEMA, 'context_habitats');
        $is_sqlite = DB::getDriverName() === Database::DRIVER_SQLITE;

        // 1. PostgreSQL cannot store free text in a decimal column: stop before any data is lost
        throw_if(! $is_sqlite && $this->hasNonNumericDescriptions($habitats_table), RuntimeException::class, 'Cannot rollback: "DescriptionOptimalStatus" in '.$habitats_table.' contains texts that would be lost.');

        // 2. Move values back to the original column
        DB::table($habitats_table)
            ->whereNotNull('DescriptionOptimalStatus')
            ->update([
                'DesiredConservationStatus' => DB::raw($is_sqlite
                    ? '"DescriptionOptimalStatus"'
                    : 'CAST(NULLIF("DescriptionOptimalStatus", \'\') AS decimal(8, 2))'),
            ]);

        // 3. Remove the new column
        Schema::table($habitats_table, function (Blueprint $table): void {
            $table->dropColumn('DescriptionOptimalStatus');
        });
    }

    /**
     * Check if there are descriptions which cannot be converted to decimal (PostgreSQL only)
     */
    private function hasNonNumericDescriptions(string $habitats_table): bool
    {
        return DB::table($habitats_table)
            ->where('DescriptionOptimalStatus', '<>', '')
            ->where('DescriptionOptimalStatus', '!~', self::NUMERIC_PATTERN)
            ->exists();
    }
};
