<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\DataExchangeExtension\Dependency\Plugin;

use Generated\Shared\Transfer\ImportJobRunTransfer;

/**
 * Executed after import processing of a job run finished.
 */
interface ImportPostProcessorPluginInterface
{
    /**
     * Specification:
     * - Runs once after the rows of the given job run were processed.
     *
     * @api
     */
    public function postProcess(ImportJobRunTransfer $importJobRunTransfer): void;
}
