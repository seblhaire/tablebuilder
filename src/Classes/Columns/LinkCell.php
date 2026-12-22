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
final class LinkCell extends AbstractTableColumn {

    protected string $name = 'TableBuilderLinkCell';
    protected string $type = ColumnType::Link->value;

    /**
     * constructor
     *
     * @param string $sDataBindTo
     *            field name that contains column content
     * @param array $aOptions
     */
    public function __construct(string $sDataBindTo, array $aOptions) {
        $this->dataBindTo = $sDataBindTo;
        $this->aOptions = array_replace(config('tablebuilder.link'), $aOptions);
    }

    /**
     * prints column options
     *
     * @return string
     */
    public function printOptions(): string {
        $sStr = $this->_options();
        if (isset($this->aOptions['shorten'])) {
            if (strlen($sStr) > 0)
                $sStr .= ',';
            $sStr .= "shorten : '" . (string) $this->aOptions['shorten'] . "'";
        }
        if (isset($this->aOptions['maxlength'])) {
            if (strlen($sStr) > 0)
                $sStr .= ',';
            $sStr .= "maxlength : '" . (int) $this->aOptions['maxlength'] . "'";
        }
        if (isset($this->aOptions['target'])) {
            if (strlen($sStr) > 0)
                $sStr .= ',';
            $sStr .= "target : '" . (int) $this->aOptions['target'] . "'";
        }
        return "{" . $sStr . '}';
    }
}
