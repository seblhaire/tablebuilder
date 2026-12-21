<?php

namespace Seblhaire\TableBuilder\Facades;

use Illuminate\Support\Facades\Facade;

final class TableBuilderHelper extends Facade {

    /**
     * Builds a facade
     *
     * @return [type] [description]
     */
    protected static function getFacadeAccessor(): string {
        return 'TableBuilderHelperService';
    }
}
