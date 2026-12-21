<?php

namespace Seblhaire\TableBuilder\Contracts;

use Seblhaire\TableBuilder\Enums\ColumnType;
use Seblhaire\TableBuilder\Classes\TableDefinition;
use Seblhaire\TableBuilder\Classes\TableDataBuilder;
use Seblhaire\TableBuilder\Classes\Columns\AbstractTableColumn;

use Seblhaire\TableBuilder\Requests\TableDataBuilderGetRequest;
use Seblhaire\TableBuilder\Requests\TableDataBuilderRequest;

interface TableBuilderHelperServiceContract {

    public function initTable(string $element, string $url, array $options = [], ?TableDataBuilderGetRequest $request = null): TableDefinition;

    public function initColumn(ColumnType $type, string $dataBindTo, array $options = []): AbstractTableColumn;

    public function initDataBuilder(TableDataBuilderRequest $request, array $othervalidationrules = []): TableDataBuilder;
}
