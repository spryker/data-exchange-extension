<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\DataExchangeExtension\Dependency\Plugin;

/**
 * Describes the import side of one job type: the steps that process its rows. Registered in
 * `DataExchangeDependencyProvider::getImportSchemaPlugins()`; the template download and job creation use the schema
 * and placeholders of this plugin.
 */
interface ImportSchemaPluginInterface extends SchemaPluginInterface
{
    /**
     * Specification:
     * - Returns the ordered import steps that process rows for this schema's job type.
     * - The engine runs the steps in this order for every batch; see `ImportStepInterface` for the step contract.
     *
     * @api
     *
     * @return array<\Spryker\Zed\DataExchangeExtension\Dependency\Plugin\ImportStepInterface>
     */
    public function getImportSteps(): array;
}
