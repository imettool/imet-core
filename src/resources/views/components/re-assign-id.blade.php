<?php
/** @var \ImetCore\Models\Imet\ImetV2\Imet|\ImetCore\Models\Imet\ImetV2\Imet|\ImetCore\Models\Imet\ImetOecm\Imet $item */

$formerSiteId = $item->former_wdpa_id

?>

<re-assign-id-dialog
    former_site_id="{!! $formerSiteId !!}"
    search-url="{{ route('imet-core::selector.pas.search') }}"
    apply-url="{{ route('refresh_site_id', ['item' => $item->FormID, 'new_site_id' => '___id___']) }}"
></re-assign-id-dialog>

