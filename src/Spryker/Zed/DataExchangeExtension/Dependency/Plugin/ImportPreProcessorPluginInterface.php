<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\DataExchangeExtension\Dependency\Plugin;

use Generated\Shared\Transfer\ImportJobRunTransfer;

/**
 * Executed before import processing of a job run starts.
 */
interface ImportPreProcessorPluginInterface
{
    /**
     * Specification:
     * - Runs once before the rows of the given job run are processed.
     *
     * @api
     */
    public function preProcess(ImportJobRunTransfer $importJobRunTransfer): void;
}
