<?php

namespace Seblhaire\TableBuilder\Contracts;

use Seblhaire\TableBuilder\Enums\ColumnType;
use Seblhaire\TableBuilder\Classes\TableDefinition;
use Seblhaire\TableBuilder\Classes\TableDataBuilder;
use Seblhaire\TableBuilder\Classes\Columns\AbstractTableColumn;

use Illuminate\Http\Request;

interface TableBuilderHelperServiceContract {

    public function initTable(string $element, string $url, array $options = [], ?Request $request = null): TableDefinition;

    public function initColumn(ColumnType $type, string $dataBindTo, array $options = []): AbstractTableColumn;

    public function initDataBuilder(Request $request, array $othervalidationrules = []): TableDataBuilder;
}
