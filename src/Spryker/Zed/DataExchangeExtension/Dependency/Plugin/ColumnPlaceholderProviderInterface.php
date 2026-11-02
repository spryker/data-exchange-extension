<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\DataExchangeExtension\Dependency\Plugin;

/**
 * Supplies the possible values of the placeholders used in schema column patterns
 * (e.g. 'locale' => ['de_DE', 'en_US']), so that column patterns like 'name.{locale}'
 * expand into concrete column headers for templates and exports.
 */
interface ColumnPlaceholderProviderInterface
{
    /**
     * Specification:
     * - Returns placeholder values keyed by placeholder name.
     * - Each value is the list of possible values for that placeholder.
     * - A placeholder with no values removes every column pattern that uses it.
     *
     * @api
     *
     * @return array<string, array<string>>
     */
    public function getPlaceholderValues(): array;
}
