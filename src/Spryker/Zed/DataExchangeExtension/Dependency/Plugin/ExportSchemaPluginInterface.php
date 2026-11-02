<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\DataExchangeExtension\Dependency\Plugin;

/**
 * Describes the export side of one job type: the data provider that pages through the entities and the steps that fill
 * the columns. Registered in `DataExchangeDependencyProvider::getExportSchemaPlugins()`; the export with data uses the
 * schema and placeholders of this plugin.
 */
interface ExportSchemaPluginInterface extends SchemaPluginInterface
{
    /**
     * Specification:
     * - Returns the export steps that read data from the database.
     * - Each step handles a specific data domain (prices, stock, images, etc.).
     *
     * @api
     *
     * @return array<\Spryker\Zed\DataExchangeExtension\Dependency\Plugin\ExportStepInterface>
     */
    public function getExportSteps(): array;

    /**
     * Specification:
     * - Returns a data provider that supplies batches of seed rows for export.
     * - Seed rows are pre-seeded with key identifiers (e.g. an abstract SKU).
     *
     * @api
     */
    public function getExportDataProvider(): ExportDataProviderInterface;
}
