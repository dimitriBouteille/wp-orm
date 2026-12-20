<?php
/**
 * Copyright © Dimitri BOUTEILLE (https://github.com/dimitriBouteille)
 * See LICENSE.txt for license details.
 */

namespace Dbout\WpOrm\Builders;

use Dbout\WpOrm\Models\Option;

/**
 * @template TModel of Option = Option
 *
 * @extends AbstractBuilder<TModel>
 */
class OptionBuilder extends AbstractBuilder
{
    /**
     * @param string $optionName
     * @return $this
     */
    public function whereName(string $optionName): self
    {
        return $this->where(Option::NAME, $optionName);
    }
}
