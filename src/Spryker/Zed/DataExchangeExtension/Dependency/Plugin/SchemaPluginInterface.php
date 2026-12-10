<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\DataExchangeExtension\Dependency\Plugin;

/**
 * Describes one job type: the type key, the column schema used to map file headers and the placeholder values used
 * to expand schema column patterns into concrete column headers. `ImportSchemaPluginInterface` and
 * `ExportSchemaPluginInterface` extend it with the import and the export side; one class may implement both.
 */
interface SchemaPluginInterface
{
    /**
     * Specification:
     * - Returns the job type this schema handles (e.g. 'products-csv-import').
     * - Import jobs reference the schema by this type.
     * - The type must be unique among the registered schema plugins of a stack; when two plugins return the same type,
     *   the first registered plugin is used.
     *
     * @api
     */
    public function getType(): string;

    /**
     * Specification:
     * - Returns the column definitions for the file schema.
     * - Each entry maps a file column name pattern (placeholders in curly braces, e.g. 'name.{locale}')
     *   to a normalized system property name.
     * - An entry with the optional key 'is_required' => true names a column (an exact name, no placeholder) every
     *   import file must have. A file without it is rejected before any row is read.
     * - 'is_required' is used by the header check only. It does not make a cell value required, the import steps validate the cell values.
     *
     * @api
     *
     * @return array<int, array<string, mixed>>
     */
    public function getSchema(): array;

    /**
     * Specification:
     * - Returns the provider of placeholder values used to expand the schema column patterns
     *   into concrete column headers for templates and exports.
     *
     * @api
     */
    public function getPlaceholderProvider(): ColumnPlaceholderProviderInterface;
}
