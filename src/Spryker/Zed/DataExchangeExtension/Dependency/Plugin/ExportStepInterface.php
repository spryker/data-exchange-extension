<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\DataExchangeExtension\Dependency\Plugin;

use Generated\Shared\Transfer\ExportStepRequestTransfer;

interface ExportStepInterface
{
    /**
     * Specification:
     * - Receives a flat list of export rows (`ExportStepRequestTransfer.rows`) and the resolved column headers
     *   (`ExportStepRequestTransfer.columns`).
     * - Populates rows with data from a specific domain (e.g. prices, stock, images).
     * - The first step in the chain is responsible for initializing the row structure.
     * - Subsequent steps fill in columns relevant to their domain.
     * - Returns the populated rows.
     *
     * @api
     *
     * @return array<int, array<string, string>>
     */
    public function exportRows(ExportStepRequestTransfer $exportStepRequestTransfer): array;
}
