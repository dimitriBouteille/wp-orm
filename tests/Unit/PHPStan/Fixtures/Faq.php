<?php
/**
 * Copyright © Dimitri BOUTEILLE (https://github.com/dimitriBouteille)
 * See LICENSE.txt for license details.
 */

namespace Dbout\WpOrm\Tests\Unit\PHPStan\Fixtures;

use Dbout\WpOrm\Models\CustomPost;

class Faq extends CustomPost
{
    /**
     * @inheritDoc
     */
    protected string $_type = 'faq';
}
