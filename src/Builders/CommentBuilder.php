<?php
/**
 * Copyright © Dimitri BOUTEILLE (https://github.com/dimitriBouteille)
 * See LICENSE.txt for license details.
 */

namespace Dbout\WpOrm\Builders;

use Dbout\WpOrm\Models\Comment;
use Illuminate\Database\Eloquent\Collection;

/**
 * @template TModel of Comment = Comment
 *
 * @extends AbstractBuilder<TModel>
 */
class CommentBuilder extends AbstractBuilder
{
    /**
     * @param string $type
     * @return Collection<int, TModel>
     */
    public function findAllByType(string $type): Collection
    {
        return $this
            ->whereTypes([$type])
            ->get();
    }

    /**
     * @param mixed ...$types
     * @return $this
     */
    public function whereTypes(...$types): self
    {
        return $this->_whereOrIn(Comment::TYPE, $types);
    }
}
