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
final class CheckboxCell extends AbstractTableColumn {

    protected string $name = 'TableBuilderCheckboxCell';
    protected string $type = ColumnType::Checkbox->value;

    /**
     * constructor
     *
     * @param string $sDataBindTo
     *            field name that contains column content
     * @param array $aOptions
     */
    public function __construct(string $sDataBindTo, array $aOptions) {
        $this->dataBindTo = $sDataBindTo;
        $this->aOptions = array_replace(config('tablebuilder.checkbox'), $aOptions);
    }

    /**
     * prints column options
     *
     * @return string
     */
    public function printOptions(): string {
        $sStr = $this->_options();
        if (isset($this->aOptions['action'])) {
            if (strlen($sStr) > 0)
                $sStr .= ',';
            $sStr .= 'action : ' . $this->aOptions['action'];
        }
        if (isset($this->aOptions['isEnabledCallback'])) {
            if (strlen($sStr) > 0)
                $sStr .= ',';
            $sStr .= 'isEnabledCallback : ' . $this->aOptions['isEnabledCallback'];
        }
        return '{' . $sStr . '}';
    }
}
