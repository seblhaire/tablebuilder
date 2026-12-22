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
final class DateCell extends AbstractTableColumn {

    protected string $name = 'TableBuilderDateCell';
    protected string $type = ColumnType::Date->value;

    /**
     * constructor
     *
     * @param string $sDataBindTo
     *            field name that contains column content
     * @param array $aOptions
     */
    public function __construct(string $sDataBindTo, array $aOptions) {
        $this->dataBindTo = $sDataBindTo;
        $this->aOptions = array_replace(config('tablebuilder.date'), $aOptions);
    }

    /**
     * prints column options
     *
     * @return string
     */
    public function printOptions(): string {
        $sStr = $this->_options();
        if (isset($this->aOptions['format'])) {
            if (strlen($sStr) > 0)
                $sStr .= ',';
            $sStr .= "format : '" . $this->aOptions['format'] . "'";
        }
        if (isset($this->aOptions['locale'])) {
            if (strlen($sStr) > 0)
                $sStr .= ',';
            $sStr .= "locale : '" . $this->aOptions['locale'] . "'";
        }
        return '{' . $sStr . '}';
    }
}
