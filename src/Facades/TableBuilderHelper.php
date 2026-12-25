<?php

namespace Seblhaire\TableBuilder\Facades;

use Illuminate\Support\Facades\Facade;

final class TableBuilderHelper extends Facade {

    /**
     * Builds a facade
     *
     * @return string
     */
    protected static function getFacadeAccessor(): string {
        return 'TableBuilderHelperService';
    }
}
