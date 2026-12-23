<?php

/*
 * Copyright (C) 2025 European Union
 * This program is free software: you can redistribute it and/or modify it under the terms of the
 * EUROPEAN UNION PUBLIC LICENCE v. 1.2 as published by the European Union.
 * This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied
 * warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the EUROPEAN UNION PUBLIC LICENCE v. 1.2 for
 * further details. You should have received a copy of the EUROPEAN UNION PUBLIC LICENCE v. 1.2. along with this program.
 * If not, see <https://joinup.ec.europa.eu/collection/eupl/eupl-text-eupl-12 >.
 */

namespace ImetCore\Models\Imet\ImetV2\Modules\Context;

use Illuminate\Database\Eloquent\Collection;
use ImetCore\Models\Imet\ImetV2\Modules;
use ImetCore\Models\User\Role;
use ModularForms\Enums\ModuleTypes;
use ModularForms\Models\Module;

/**
 * @property string $Currency
 */
final class FinancialResourcesPartners extends Modules\Component\ImetModule
{
    protected $table = 'context_financial_resources_partners';

    public const int REQUIRED_ACCESS_LEVEL = Role::ACCESS_LEVEL_HIGH;

    public const string BODY_EDIT_BLADE_VIEW = 'imet-core::v2.context.edit.modules.financial_resources_partners';

    public function __construct(array $attributes = [])
    {

        $this->module_type = ModuleTypes::TABLE;
        $this->module_code = 'CTX 3.2.4';
        $this->module_title = trans('imet-core::v2_context.FinancialResourcesPartners.title');
        $this->module_fields = [
            ['name' => 'Partner',  'type' => 'text-area',   'label' => trans('imet-core::v2_context.FinancialResourcesPartners.fields.Partner')],
            ['name' => 'Funding',  'type' => 'text-area',   'label' => trans('imet-core::v2_context.FinancialResourcesPartners.fields.Funding')],
            ['name' => 'Contribution',  'type' => 'integer',   'label' => trans('imet-core::v2_context.FinancialResourcesPartners.fields.Contribution')],
            ['name' => 'StartDate',  'type' => 'date',   'label' => trans('imet-core::v2_context.FinancialResourcesPartners.fields.StartDate')],
            ['name' => 'EndDate',  'type' => 'date',   'label' => trans('imet-core::v2_context.FinancialResourcesPartners.fields.EndDate')],
            ['name' => 'Observations',  'type' => 'text-area',   'label' => trans('imet-core::v2_context.FinancialResourcesPartners.fields.Observations')],
        ];

        $this->module_info = trans('imet-core::v2_context.FinancialResourcesPartners.module_info');

        $this->module_common_fields = [
            ['name' => 'Currency', 'type' => 'disabled', 'label' => trans('imet-core::v2_context.FinancialResources.fields.Currency')],
        ];

        parent::__construct($attributes);
    }

    /**
     * Override: force Currency from CTX 3.2.1
     */
    #[\Override]
    public static function getModule(?int $form_id = null): Collection
    {
        return parent::getModule($form_id)
            ->map(
                function (self $item) use ($form_id): Module {
                    $item->Currency ??= FinancialResources::getCurrency($form_id);

                    return $item;
                }
            );
    }

    /**
     * Copy currency from CTX 3.2.1
     */
    public static function copyCurrencyFromCTX213(array $data): array
    {
        if (filled($data['FinancialResources'])) {
            $currency = $data['FinancialResources'][0]['Currency'] ?? null;
            if ($currency !== null) {
                foreach (array_keys($data[self::getShortClassName()] ?? []) as $i) {
                    $data[self::getShortClassName()][$i]['Currency'] = $currency;
                }
            }
        }

        return $data;
    }
}
