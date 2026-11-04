<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\DataExchangeExtension\Dependency\Plugin;

/**
 * Optional contract for an import step that keeps lookup caches (for example `sku => id` maps) across the rows of a
 * batch. Implemented next to `ImportStepInterface`; a step without caches does not implement it and runs unchanged.
 */
interface CacheResettableImportStepInterface
{
    /**
     * Specification:
     * - Clears every lookup cache the step accumulated while processing the previous batch.
     * - Called by the import engine once after every batch has passed through all steps, so memory stays bounded per batch
     *   and a value cached as missing in one batch cannot shadow an entity created by a later batch.
     *
     * @api
     */
    public function resetCache(): void;
}
