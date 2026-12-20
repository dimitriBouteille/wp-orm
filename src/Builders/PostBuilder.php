<?php
/**
 * Copyright © Dimitri BOUTEILLE (https://github.com/dimitriBouteille)
 * See LICENSE.txt for license details.
 */

namespace Dbout\WpOrm\Builders;

use Dbout\WpOrm\Models\Post;
use Illuminate\Database\Eloquent\Collection;

/**
 * @template TModel of Post = Post
 *
 * @extends AbstractWithMetaBuilder<TModel>
 */
class PostBuilder extends AbstractWithMetaBuilder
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
        return $this->_whereOrIn(Post::TYPE, $types);
    }

    /**
     * @param $author
     * @return $this
     */
    public function whereAuthor($author): self
    {
        $this->where(Post::AUTHOR, $author);
        return $this;
    }

    /**
     * @param mixed ...$status
     * @return $this
     */
    public function whereStatus(...$status): self
    {
        return $this->_whereOrIn(Post::STATUS, $status);
    }
}
