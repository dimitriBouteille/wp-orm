<?php
/**
 * Copyright © Dimitri BOUTEILLE (https://github.com/dimitriBouteille)
 * See LICENSE.txt for license details.
 */

namespace Dbout\WpOrm\Models;

use Dbout\WpOrm\Builders\TermBuilder;
use Dbout\WpOrm\Orm\AbstractModel;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @method string|null getName()
 * @method Term setName(?string $name);
 * @method string|null getSlug()
 * @method Term setSlug(?string $slug)
 * @method int|null getTermGroup()
 * @method Term setTermGroup(?int $group)
 * @method static TermBuilder<static> query()
 * @method static TermBuilder<static> where($column, $operator = null, $value = null, $boolean = 'and') Add a basic where clause to the query.
 *
 * @property-read TermTaxonomy|null $termTaxonomy
 */
class Term extends AbstractModel
{
    final public const TERM_ID = 'term_id';
    final public const NAME = 'name';
    final public const SLUG = 'slug';
    final public const TERM_GROUP = 'term_group';

    /**
     * @inheritDoc
     */
    protected $table = 'terms';

    /**
     * @inheritDoc
     */
    protected $primaryKey = self::TERM_ID;

    /**
     * @inheritDoc
     */
    public $timestamps = false;

    /**
     * @inheritDoc
     */
    protected $casts = [
        self::TERM_GROUP => 'integer',
    ];

    /**
     * @return HasOne
     */
    public function termTaxonomy(): HasOne
    {
        return $this->hasOne(
            TermTaxonomy::class,
            TermTaxonomy::TERM_ID,
            self::TERM_ID
        );
    }

    /**
     * @inheritDoc
     * @return TermBuilder<static>
     */
    public function newEloquentBuilder($query): TermBuilder
    {
        /** @var TermBuilder<static> $builder */
        $builder = new TermBuilder($query);
        return $builder;
    }
}
