<?php
namespace Seblhaire\TableBuilder\Enums;

enum ColumnType: string { 
	case Action = 'action';
    case Checkbox = 'checkbox';
    case Data = 'data';
    case Date = 'date';
    case Image = 'image';
    case Link = 'link';
    case Mail = 'mail';
    case Numeric = 'numeric';
    case Status = 'status';
}