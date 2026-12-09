<?php

namespace Seblhaire\TableBuilder\Contracts;

use Seblhaire\TableBuilder\Enums\ColumnType;

use Illuminate\Http\Request;

interface TableBuilderHelperServiceContract {

    public function initTable(string $element, string $url, array $options = [], ?Request $request = null);

    public function initColumn(ColumnType $type, string $dataBindTo, array $options = []);

    public function initDataBuilder(Request $request, array $othervalidationrules = []);
}
