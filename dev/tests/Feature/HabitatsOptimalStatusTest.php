<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use ImetCore\Helpers\Database;
use ImetCore\Models\Imet\Imet;
use ImetCore\Models\Imet\ImetV1;
use ImetCore\Models\Imet\ImetV2;

uses(RefreshDatabase::class);

function habitatsTable(): string
{
    return Database::getTable(Database::IMET_SCHEMA, 'context_habitats');
}

function createHabitatsForm(string $version): int
{
    return (int) DB::table(Database::getTable(Database::IMET_SCHEMA, 'forms'))
        ->insertGetId(['version' => $version, 'Year' => 2026], 'FormID');
}

function splitStatusMigration(): object
{
    $path = dirname((string) new ReflectionClass(Database::class)->getFileName(), 2);

    return require $path.'/database/migrations/imet/2026_12_16_110000_split_desired_conservation_status_in_context_habitats_table.php';
}

test('the migration moves existing values only for v2 assessments', function (): void {
    $v1 = createHabitatsForm(Imet::IMET_V1);
    $v2 = createHabitatsForm(Imet::IMET_V2);
    $migration = splitStatusMigration();

    $migration->down();
    DB::table(habitatsTable())->insert([
        ['FormID' => $v1, 'DesiredConservationStatus' => 3],
        ['FormID' => $v2, 'DesiredConservationStatus' => 12.5],
        ['FormID' => $v2, 'DesiredConservationStatus' => null],
        ['FormID' => null, 'DesiredConservationStatus' => 7],
    ]);
    $migration->up();

    $records = DB::table(habitatsTable())->orderBy('id')->get();

    expect($records)->toHaveCount(4)
        ->and((float) $records[0]->DesiredConservationStatus)->toBe(3.0)
        ->and($records[0]->DescriptionOptimalStatus)->toBeNull()
        ->and($records[1]->DesiredConservationStatus)->toBeNull()
        ->and((float) $records[1]->DescriptionOptimalStatus)->toBe(12.5)
        ->and($records[2]->DesiredConservationStatus)->toBeNull()
        ->and($records[2]->DescriptionOptimalStatus)->toBeNull()
        ->and((float) $records[3]->DesiredConservationStatus)->toBe(7.0);
});

test('the rollback never loses free text', function (): void {
    DB::table(habitatsTable())->insert([
        'FormID' => createHabitatsForm(Imet::IMET_V2),
        'DescriptionOptimalStatus' => 'Forêt intacte',
    ]);

    if (DB::getDriverName() === Database::DRIVER_SQLITE) {
        splitStatusMigration()->down();
        expect(DB::table(habitatsTable())->value('DesiredConservationStatus'))->toBe('Forêt intacte');
    } else {
        expect(fn () => splitStatusMigration()->down())->toThrow(RuntimeException::class)
            ->and(Schema::hasColumn(habitatsTable(), 'DescriptionOptimalStatus'))->toBeTrue()
            ->and(DB::table(habitatsTable())->value('DescriptionOptimalStatus'))->toBe('Forêt intacte');
    }
});

test('upgradeModule renames the field of older v2 exports', function (): void {
    $record = ImetV2\Modules\Context\Habitats::upgradeModule([
        'EcosystemType' => 'desert',
        'DesiredConservationStatus' => 'Old description',
    ]);

    expect($record)->toHaveKey('DescriptionOptimalStatus', 'Old description')
        ->not->toHaveKey('DesiredConservationStatus');
});

test('v2 text survives an export and import', function (): void {
    $source = createHabitatsForm(Imet::IMET_V2);
    $destination = createHabitatsForm(Imet::IMET_V2);
    ImetV2\Modules\Context\Habitats::importModule($source, [
        'EcosystemType' => 'desert',
        'DescriptionOptimalStatus' => 'Forêt intacte',
    ]);

    $exported = ImetV2\Modules\Context\Habitats::exportModule($source);
    ImetV2\Imet::importModules(['Habitats' => $exported], $destination);

    expect($exported[0])->not->toHaveKey('DesiredConservationStatus')
        ->and(DB::table(habitatsTable())->where('FormID', $destination)->value('DescriptionOptimalStatus'))->toBe('Forêt intacte');
});

test('the LandCover merged by older v2 exports is kept as description', function (): void {
    $form_id = createHabitatsForm(Imet::IMET_V2);
    ImetV2\Imet::importModules(['LandCover' => [[
        'UpdateDate' => null,
        'UpdateBy' => null,
        'CoverType' => 'desert',
        'HistoricalArea' => 10,
        'ConservationStatusArea' => 25,
        'Notes' => null,
    ]]], $form_id);

    expect(DB::table(habitatsTable())->where('FormID', $form_id)->value('DescriptionOptimalStatus'))->toBe('25');
});

test('v1 keeps the numeric field', function (): void {
    $form_id = createHabitatsForm(Imet::IMET_V1);
    ImetV1\Imet::importModules(['Habitats' => [['EcosystemType' => 'Forest', 'DesiredConservationStatus' => 7]]], $form_id);

    $record = DB::table(habitatsTable())->where('FormID', $form_id)->first();

    expect((float) $record->DesiredConservationStatus)->toBe(7.0)
        ->and($record->DescriptionOptimalStatus)->toBeNull();
});
