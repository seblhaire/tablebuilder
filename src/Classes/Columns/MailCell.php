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
final class MailCell extends AbstractTableColumn {

    protected string $name = 'TableBuilderMailCell';
    protected string $type = ColumnType::Mail->value;

    /**
     * constructor
     *
     * @param string $sDataBindTo
     *            field name that contains column content
     * @param array $aOptions
     */
    public function __construct(string $sDataBindTo, array $aOptions) {
        $this->dataBindTo = $sDataBindTo;
        $this->aOptions = array_replace(config('tablebuilder.mail'), $aOptions);
    }

    /**
     * prints column options
     *
     * @return string
     */
    public function printOptions(): string {
        $sStr = $this->_options();
        if (isset($this->aOptions['copycell'])) {
            if (strlen($sStr) > 0)
                $sStr .= ',';
            $sStr .= "copycell : '" . (string) $this->aOptions['copycell'] . "'";
        }
        if (isset($this->aOptions['copytext'])) {
            if (strlen($sStr) > 0)
                $sStr .= ',';
            $sStr .= "copytext : '" . $this->translateOrPrint($this->aOptions['copytext']) . "'";
        }
        return "{" . $sStr . '}';
    }
}
