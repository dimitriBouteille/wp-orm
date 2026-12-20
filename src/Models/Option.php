<?php
/**
 * Copyright © Dimitri BOUTEILLE (https://github.com/dimitriBouteille)
 * See LICENSE.txt for license details.
 */

namespace Dbout\WpOrm\Models;

use Dbout\WpOrm\Builders\OptionBuilder;
use Dbout\WpOrm\Casts\WpSerializedCast;
use Dbout\WpOrm\Enums\YesNo;
use Dbout\WpOrm\Orm\AbstractModel;

/**
 * @method Option setOptionName(string $name)
 * @method string getOptionName()
 * @method Option setOptionValue($value)
 * @method mixed getOptionValue()
 * @method Option setAutoload(string|YesNo $autoload)
 * @method string getAutoload()
 * @method static OptionBuilder<static> query()
 * @method static OptionBuilder<static> where($column, $operator = null, $value = null, $boolean = 'and') Add a basic where clause to the query.
 */
class Option extends AbstractModel
{
    final public const OPTION_ID = 'option_id';
    final public const NAME = 'option_name';
    final public const VALUE = 'option_value';
    final public const AUTOLOAD = 'autoload';

    /**
     * @inheritDoc
     */
    protected $primaryKey = self::OPTION_ID;

    /**
     * @inheritDoc
     */
    protected $table = 'options';

    /**
     * @inheritDoc
     */
    public $timestamps = false;

    /**
     * @inheritDoc
     */
    protected function casts(): array
    {
        return [
            self::VALUE => WpSerializedCast::class,
        ];
    }

    /**
     * @inheritDoc
     * @return OptionBuilder<static>
     */
    public function newEloquentBuilder($query): OptionBuilder
    {
        /** @var OptionBuilder<static> $builder */
        $builder = new OptionBuilder($query);
        return $builder;
    }

    /**
     * @param string $optionName
     * @return self|null
     */
    public static function findOneByName(string $optionName): ?self
    {
        /** @var self|null $result */
        $result = self::query()->firstWhere(self::NAME, $optionName);
        return $result;
    }
}
