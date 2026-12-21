<?php

namespace Seblhaire\TableBuilder\Services;

use Seblhaire\TableBuilder\Contracts\TableBuilderHelperServiceContract;
use Seblhaire\TableBuilder\Classes\TableDefinition;
use Seblhaire\TableBuilder\Classes\TableDataBuilder;
use Seblhaire\TableBuilder\Classes\Columns\AbstractTableColumn;
use Seblhaire\TableBuilder\Enums\ColumnType;

use Seblhaire\TableBuilder\Requests\TableDataBuilderGetRequest;
use Seblhaire\TableBuilder\Requests\TableDataBuilderRequest;

final class TableBuilderHelperService implements TableBuilderHelperServiceContract {

    /**
     * inits a table definition
     *
     * @param string $element
     *            table id
     * @param string $url
     *            route to get table data
     * @param array $options
     *            table options
     * @return Seblhaire\TableBuilder\TableDefinition definition object
     */
    public function initTable(string $element, string $url, array $options = [], ?TableDataBuilderGetRequest $request = null): TableDefinition {
        return new TableDefinition($element, $url, $options, $request);
    }

    /**
     * inits a new column
     *
     * @param ColumnType $type
     *            column type: 'action', 'checkbox', 'data', 'date', 'image', 'link', 'mail', 'numeric', 'status'
     * @param string $dataBindTo
     *            field in data that contains column content
     * @param array $options
     *            options list
     * @return Seblhaire\TableBuilder\AbstractTableColumn a column object to be added to table
     */
    public function initColumn(ColumnType $type, string $dataBindTo, array $options = []): AbstractTableColumn {
        $classname = "\Seblhaire\TableBuilder\Classes\Columns\\" . ucfirst($type->value) . 'Cell';
        return new $classname($dataBindTo, $options);
    }

    /**
     * inits a data builder that can be used by controller to send data to table
     *
     * @param Request $request
     *            parameters sent by table to controller
     * @param array $othervalidationrules
     *            validation rules for additional custom parameters sent by table
     * @return Seblhaire\TableBuilder\TableDataBuilder object that buidds data
     */
    public function initDataBuilder(TableDataBuilderRequest $request, array $othervalidationrules = []): TableDataBuilder {
        return new TableDataBuilder($request, $othervalidationrules);
    }
}
