<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\DataExchangeExtension\Dependency\Plugin;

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
 * - Every step receives every batch in full. A row that an earlier step rejected is still passed to the following
 *   steps, so a step validates before it persists and must not assume the row is valid.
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
     * - Returns a response containing validation errors and publish events.
     * - Each error carries `csvRowNumber`, the key of the failing row in `$rows`.
     * - Receives an optional reverse map (system name → file header) for error messages.
     *
     * @api
     *
     * @param array<int, array<string, string>> $rows Batch of rows indexed by row number
     * @param array<string, string> $propertyNamesInFile System property name → original file column name
     */
    public function executeBatch(array $rows, array $propertyNamesInFile = []): ImportStepResponseTransfer;
}
