<?php
/**
 * Copyright © Dimitri BOUTEILLE (https://github.com/dimitriBouteille)
 * See LICENSE.txt for license details.
 */

namespace Dbout\WpOrm\Tests\Unit\PHPStan\data;

use Dbout\WpOrm\Models\Comment;
use Dbout\WpOrm\Models\Option;
use Dbout\WpOrm\Models\Post;
use Dbout\WpOrm\Models\Term;
use Dbout\WpOrm\Models\User;
use Dbout\WpOrm\Tests\Unit\PHPStan\Fixtures\Faq;

use function PHPStan\Testing\assertType;

assertType('Dbout\WpOrm\Builders\PostBuilder<Dbout\WpOrm\Models\Post>', Post::query());
assertType('Dbout\WpOrm\Builders\PostBuilder<Dbout\WpOrm\Tests\Unit\PHPStan\Fixtures\Faq>', Faq::query());
assertType('Dbout\WpOrm\Builders\CommentBuilder<Dbout\WpOrm\Models\Comment>', Comment::query());
assertType('Dbout\WpOrm\Builders\TermBuilder<Dbout\WpOrm\Models\Term>', Term::query());
assertType('Dbout\WpOrm\Builders\UserBuilder<Dbout\WpOrm\Models\User>', User::query());
assertType('Dbout\WpOrm\Builders\OptionBuilder<Dbout\WpOrm\Models\Option>', Option::query());

// Methods declared on the wp-orm builders
assertType('Dbout\WpOrm\Builders\PostBuilder<Dbout\WpOrm\Tests\Unit\PHPStan\Fixtures\Faq>', Faq::query()->whereStatus('publish'));
assertType('Illuminate\Database\Eloquent\Collection<int, Dbout\WpOrm\Tests\Unit\PHPStan\Fixtures\Faq>', Faq::query()->whereStatus('publish')->get());
assertType('Dbout\WpOrm\Tests\Unit\PHPStan\Fixtures\Faq|null', Faq::query()->whereAuthor(1)->first());
assertType('Dbout\WpOrm\Builders\PostBuilder<Dbout\WpOrm\Tests\Unit\PHPStan\Fixtures\Faq>', Faq::query()->addMetaToFilter('color', 'red'));
assertType('Dbout\WpOrm\Builders\UserBuilder<Dbout\WpOrm\Models\User>', User::query()->whereEmail('a@b.c')->addMetaToSelect('color'));

// Methods forwarded to the query builder
assertType('Dbout\WpOrm\Builders\PostBuilder<Dbout\WpOrm\Tests\Unit\PHPStan\Fixtures\Faq>', Faq::query()->orderBy('menu_order'));
assertType('Illuminate\Database\Eloquent\Collection<int, Dbout\WpOrm\Tests\Unit\PHPStan\Fixtures\Faq>', Faq::query()->whereStatus('publish')->orderBy('menu_order')->get());
assertType('Dbout\WpOrm\Tests\Unit\PHPStan\Fixtures\Faq|null', Faq::query()->whereStatus('publish')->whereIn('ID', [1])->first());
assertType('Dbout\WpOrm\Builders\PostBuilder<Dbout\WpOrm\Tests\Unit\PHPStan\Fixtures\Faq>', Faq::query()->select('ID')->limit(10)->whereStatus('publish'));
assertType('Dbout\WpOrm\Builders\OptionBuilder<Dbout\WpOrm\Models\Option>', Option::query()->whereNull('autoload')->whereName('home'));
assertType('Dbout\WpOrm\Builders\CommentBuilder<Dbout\WpOrm\Models\Comment>', Comment::query()->join('posts', 'posts.ID', '=', 'comments.comment_post_ID')->whereBetween('comment_karma', [1, 5])->orderByDesc('comment_date'));
assertType('Illuminate\Database\Eloquent\Collection<int, Dbout\WpOrm\Models\User>', User::query()->whereNotIn('ID', [1, 2])->groupBy('user_email')->offset(10)->get());

// Methods that return the result of the query builder keep their own type
assertType('bool', Faq::query()->whereStatus('publish')->exists());
assertType('string', Faq::query()->orderBy('menu_order')->toSql());

// Typed helpers
assertType('Illuminate\Database\Eloquent\Collection<int, Dbout\WpOrm\Tests\Unit\PHPStan\Fixtures\Faq>', Faq::query()->findAllByType('faq'));
assertType('Illuminate\Database\Eloquent\Collection<int, Dbout\WpOrm\Models\Comment>', Comment::query()->findAllByType('review'));
assertType('Illuminate\Database\Eloquent\Collection<int, Dbout\WpOrm\Models\Term>', Term::query()->findAllByTaxonomy('category'));
assertType('Dbout\WpOrm\Models\Post|null', Post::findOneByName('hello'));
assertType('Dbout\WpOrm\Models\Post|null', Post::findOneByGuid('guid'));
assertType('Dbout\WpOrm\Models\User|null', User::findOneByEmail('a@b.c'));
assertType('Dbout\WpOrm\Models\User|null', User::findOneByLogin('admin'));
assertType('Dbout\WpOrm\Models\Option|null', Option::findOneByName('home'));

// Static calls forwarded to the builder of the model
assertType('Dbout\WpOrm\Builders\UserBuilder<Dbout\WpOrm\Models\User>', User::where('ID', 1)->whereEmail('a@b.c')->orderBy('ID'));
assertType('Dbout\WpOrm\Tests\Unit\PHPStan\Fixtures\Faq|null', Faq::find(1));
assertType('Dbout\WpOrm\Builders\PostBuilder<Dbout\WpOrm\Tests\Unit\PHPStan\Fixtures\Faq>', Faq::where('ID', 1)->whereStatus('publish'));
