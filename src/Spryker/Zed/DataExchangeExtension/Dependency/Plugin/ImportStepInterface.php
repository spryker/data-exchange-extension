<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\DataExchangeExtension\Dependency\Plugin;

use Generated\Shared\Transfer\ImportStepRequestTransfer;
use Generated\Shared\Transfer\ImportStepResponseTransfer;

/**
 * Provides a single step in the import pipeline for processing a batch of rows.
 *
 * Use this plugin to implement domain-specific validation, transformation, and persistence
 * for one aspect of an import (e.g. prices, stock, images, URLs).
 * Each step receives the full batch of rows and returns validation errors and publish events.
 *
 * Engine contract:
 * - The steps run in the order returned by `ImportSchemaPluginInterface::getImportSteps()`. A step that needs
 *   entities another step creates (e.g. the concrete product after the abstract product) must be registered after it.
 * - Every step of a batch receives the same step request. A row that an earlier step rejected is still passed to the
 *   following steps, so a step validates before it persists and must not assume the row is valid. A step that must
 *   keep its rejected rows from the following steps removes them from the request (`setRows()`); the engine counts
 *   the batch as read from the file, so a removed row is reported and counted as a failed line like any other.
 * - Entity events (`EventBehaviorConfig`) are disabled for the whole run. A step must not re-enable them; it reports
 *   publish events in its response instead, and the engine triggers them once the batch has run through every step,
 *   before the next batch is read. A step must not assume that rows of later batches exist when its events are
 *   published, and an entity touched by several batches is published once per batch.
 * - There is no per-run setup or tear-down hook on a step. Use `ImportPreProcessorPluginInterface` and
 *   `ImportPostProcessorPluginInterface` for work that runs once per run.
 * - Steps must be stateless and idempotent: no state from a previous batch or from another step, and processing
 *   the same row twice must leave the same result. The only state a step may keep is a lookup cache scoped to one
 *   batch; such a step also implements `CacheResettableImportStepInterface` and clears it there. A run whose worker
 *   stopped is claimed again and its file is imported again from the first row, so a step updates the data an
 *   earlier attempt persisted instead of inserting it a second time.
 */
interface ImportStepInterface
{
    /**
     * Specification:
     * - Processes a batch of rows for one import step.
     * - `ImportStepRequestTransfer.rows` is the batch indexed by data row number,
     *   `ImportStepRequestTransfer.importType` the type of the import job being run,
     *   `ImportStepRequestTransfer.propertyNamesInFile` the reverse map (system name → file header) for error messages.
     * - The data row number counts the CSV records after the header row, blank records included. The first record after
     *   the header is `1`. The header and the blank records before it are not counted.
     * - Returns a response containing validation errors and publish events.
     * - Each error carries `csvRowNumber`, the data row number of the failing row
     *   (its key in `ImportStepRequestTransfer.rows`).
     *
     * @api
     */
    public function executeBatch(ImportStepRequestTransfer $importStepRequestTransfer): ImportStepResponseTransfer;
}
