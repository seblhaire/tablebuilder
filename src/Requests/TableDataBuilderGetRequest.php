<?php

namespace Seblhaire\TableBuilder\Requests;

use Illuminate\Validation\Rule;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

use Seblhaire\TableBuilder\Enums\TableParams;
use Seblhaire\TableBuilder\Rules\AllowedKeys;

/**
 * validates a get parameter like tables={
    "tabtest": {
        "p" : {
            "itemsperpage": 5,
            "sortBy": "lastname:desc;firstname:desc",
            "start": 0,
            "searchTerm": ""
        },
        "m": "table"
    }
    p = parameters
    m = table mode (card or table)
 */
class TableDataBuilderGetRequest extends FormRequest {
	
	protected array $mandatoryParams =  [
	    TableParams::Itemsperpage->value => 'numeric',
	    TableParams::Sortby->value => 'string|nullable',
	    TableParams::Start->value => 'numeric',
	    TableParams::Searchterm->value => 'string|nullable', 
    ];

    protected string $modes =  'string|in:card,table';

    public array $tableNames = [];

    public array $additionalParams = [];

    /* transforms json into flat array
    tables.tabtest.p.itemsperpage = 5
    ....
    tables.tabtest.m = table
    */
    protected function prepareForValidation(): void
    {
        if ($this->filled(config('tablebuilder.table.getattribute'))) {
        	$data = json_decode($this->input(config('tablebuilder.table.getattribute')), true);
            if (count($data) > 0){
                $merge = [];
                foreach ($data as $table => $params){
                    foreach ($params as $key => $value){
                        if (is_array($value)){
                            foreach($value as $k => $v){
                                $merge[config('tablebuilder.table.getattribute'). ".{$table}.{$key}.{$k}"] = $v;
                            }
                        } else {
                            $merge[config('tablebuilder.table.getattribute'). ".{$table}.{$key}"] = $value;
                        }
                    }
                }
            }
            $this->merge($merge);
        }
    }

    public function rules() : array{
    	$rules = [];
        // check if tables.* contains valid table id(s) 
    	$rules[config('tablebuilder.table.getattribute')] = ['sometimes', 'array', new AllowedKeys($this->tableNames)];
    	$subfield = config('tablebuilder.table.getattribute') . '.*.p';
    	foreach ($this->mandatoryParams as $key => $values){
    		$rules[$subfield . '.' . $key] = $values;
    	}
    	if (count($this->additionalParams)){
    		foreach ($this->additionalParams as $key => $values){
                $rules[$subfield . '.' . $key] = $values;
    		}
    	}
        $rules[config('tablebuilder.table.getattribute') .'.*.m'] = $this->modes;
    	return $rules;
    }

}

