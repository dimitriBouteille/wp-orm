<?php
/**
 * Copyright © Dimitri BOUTEILLE (https://github.com/dimitriBouteille)
 * See LICENSE.txt for license details.
 */

namespace Dbout\WpOrm\Builders;

use Dbout\WpOrm\Models\Term;
use Dbout\WpOrm\Models\TermTaxonomy;
use Illuminate\Database\Eloquent\Collection;

/**
 * @template TModel of Term = Term
 *
 * @extends AbstractBuilder<TModel>
 */
class TermBuilder extends AbstractBuilder
{
    /**
     * @param string $taxonomy
     * @return Collection<int, TModel>
     */
    public function findAllByTaxonomy(string $taxonomy): Collection
    {
        return $this->whereHas('termTaxonomy', function ($query) use ($taxonomy) {
            return $query->where(TermTaxonomy::TAXONOMY, $taxonomy);
        })->get();
    }
}
