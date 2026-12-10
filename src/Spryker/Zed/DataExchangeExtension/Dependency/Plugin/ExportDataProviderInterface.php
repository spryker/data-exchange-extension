<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\DataExchangeExtension\Dependency\Plugin;

use Generated\Shared\Transfer\ExportDataProviderRequestTransfer;

interface ExportDataProviderInterface
{
    /**
     * Internal column key that every implementation MUST include in returned rows.
     * Used as a cursor by the exporter to fetch the next batch without OFFSET.
     * It never reaches the export file: the engine writes only the requested columns of every row.
     */
    public const string INTERNAL_COLUMN_CURSOR_ID = '_cursor_id';

    /**
     * Specification:
     * - Returns a batch of seed rows pre-seeded with key identifiers.
     * - Each row MUST include the INTERNAL_COLUMN_CURSOR_ID key set to the row's primary-key integer value.
     * - Returns only rows whose cursor value is greater than `ExportDataProviderRequestTransfer.cursor`, sorted by the
     *   cursor value in ascending order. The engine passes the cursor of the last returned row as `cursor` of the next
     *   call, so an unsorted batch skips rows.
     * - Returns at most `ExportDataProviderRequestTransfer.limit` rows.
     * - Returns an empty array when no more data is available. The engine stops at the first empty batch.
     *
     * @api
     *
     * @return array<int, array<string, string>>
     */
    public function getBatch(ExportDataProviderRequestTransfer $exportDataProviderRequestTransfer): array;
}
