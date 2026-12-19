<?php

namespace Lapaliv\BulkUpsert\Collections;

use Illuminate\Support\Collection;

/**
 * The collection of the rows which the listeners of the package events get.
 *
 * @template TModel of \Illuminate\Database\Eloquent\Model
 * @template TOriginal of mixed
 *
 * @extends Collection<int, \Lapaliv\BulkUpsert\Entities\BulkRow<TModel, TOriginal>>
 */
class BulkRowCollection extends Collection
{
    /**
     * Push one or more rows onto the end of the collection.
     *
     * The annotation of the parent gives the key and the value to the templates of this
     * class, which are the model and the original row.
     *
     * @param \Lapaliv\BulkUpsert\Entities\BulkRow<TModel, TOriginal> ...$values
     *
     * @return $this
     *
     * @phpstan-this-out static<TModel, TOriginal>
     *
     * @psalm-api
     */
    public function push(...$values)
    {
        return parent::push(...$values);
    }
}
