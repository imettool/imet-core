<?php

declare(strict_types=1);

/*
 * Copyright (C) 2026 European Union
 * This program is free software: you can redistribute it and/or modify it under the terms of the
 * EUROPEAN UNION PUBLIC LICENCE v. 1.2 as published by the European Union.
 * This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied
 * warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the EUROPEAN UNION PUBLIC LICENCE v. 1.2 for
 * further details. You should have received a copy of the EUROPEAN UNION PUBLIC LICENCE v. 1.2. along with this program.
 * If not, see <https://joinup.ec.europa.eu/collection/eupl/eupl-text-eupl-12 >.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use ImetCore\Helpers\Database;

return new class extends Migration
{
    /**
     * Swap back the English and French names, inserted in the wrong columns by older versions of "insert_currencies".
     * Databases created with the corrected version are left untouched.
     */
    public function up(): void
    {
        $table = Database::getTable(Database::COMMON_SCHEMA, 'currencies');

        if (DB::table($table)->where('iso', 'USD')->value('name_fr') !== 'US Dollar') {
            return;
        }

        DB::table($table)->update([
            'name_en' => DB::raw('name_fr'),
            'name_fr' => DB::raw('name_en'),
        ]);
    }
};
