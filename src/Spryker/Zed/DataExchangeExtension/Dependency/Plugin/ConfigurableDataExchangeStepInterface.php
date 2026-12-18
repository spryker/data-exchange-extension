<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

declare(strict_types=1);

namespace Spryker\Zed\DataExchangeExtension\Dependency\Plugin;

use Generated\Shared\Transfer\DataExchangeStepConfigurationCollectionTransfer;

/**
 * Implement on an import step whose behavior the job creator chooses when creating an import job.
 * The chosen values reach the step in `ImportStepRequestTransfer.importJobConfiguration[stepKey]`.
 */
interface ConfigurableDataExchangeStepInterface
{
    /**
     * Specification:
     * - Configuration type rendered as one radio button per configuration option.
     *
     * @api
     */
    public const string CONFIGURATION_TYPE_RADIO = 'radio';

    /**
     * Specification:
     * - Configuration type rendered as a searchable select that loads its options from `optionsDataSourceUrl`.
     *
     * @api
     */
    public const string CONFIGURATION_TYPE_AUTOCOMPLETE = 'autocomplete';

    /**
     * Specification:
     * - Configuration type rendered as one checkbox per configuration option.
     * - Its value is the list of the chosen option values.
     *
     * @api
     */
    public const string CONFIGURATION_TYPE_MULTISELECT = 'multiselect';

    /**
     * Specification:
     * - Configuration types a step can declare.
     *
     * @api
     *
     * @var array<string>
     */
    public const array SUPPORTED_CONFIGURATION_TYPES = [
        self::CONFIGURATION_TYPE_RADIO,
        self::CONFIGURATION_TYPE_AUTOCOMPLETE,
        self::CONFIGURATION_TYPE_MULTISELECT,
    ];

    /**
     * Specification:
     * - Returns the configurations the job creator can choose for this step.
     * - Returned `stepKey` MUST be unique within the import type.
     * - Each returned `configurationKey` MUST be unique within the step.
     * - Each returned `configurationType` MUST be one of `SUPPORTED_CONFIGURATION_TYPES`.
     * - A `CONFIGURATION_TYPE_RADIO` or `CONFIGURATION_TYPE_MULTISELECT` configuration MUST have at least one configuration option.
     * - A `CONFIGURATION_TYPE_MULTISELECT` configuration preselects `defaultConfigurationValues`, not `defaultConfigurationOption`.
     * - A `CONFIGURATION_TYPE_AUTOCOMPLETE` configuration MUST have an `optionsDataSourceUrl`.
     *
     * @api
     */
    public function getStepConfiguration(): DataExchangeStepConfigurationCollectionTransfer;
}
