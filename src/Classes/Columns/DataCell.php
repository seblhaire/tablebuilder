<?php

namespace Seblhaire\TableBuilder\Classes\Columns;

use Seblhaire\TableBuilder\Classes\Columns\AbstractTableColumn;
use Seblhaire\TableBuilder\Enums\ColumnType;

/*
 * @property string $name object name in JS
 * @property string $type column type
 * @property string $dataBindTo  column name
 * @property array $aOptions options array
 */
final class DataCell extends AbstractTableColumn {

    protected string $name = 'TableBuilderDataCell';
    protected string $type = ColumnType::Data->value;

    /**
     * constructor
     *
     * @param string $sDataBindTo
     *            field name that contains column content
     * @param array $aOptions
     */
    public function __construct(string $sDataBindTo, array $aOptions) {
        $this->dataBindTo = $sDataBindTo;
        $this->aOptions = array_replace(config('tablebuilder.data'), $aOptions);
    }

    /**
     * prints column options
     *
     * @return string
     */
    public function printOptions(): string {
        return "{" . $this->_options() . "}";
    }
}
