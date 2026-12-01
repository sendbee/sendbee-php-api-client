<?php


namespace Sendbee\Api\Support;


/**
 * Text field that keeps null as null
 *
 * FieldText converts null to an empty string; use this field when the API
 * can return null and the difference matters (for example an optional UUID).
 */
class FieldNullableText
{
    protected $value;
    public function __construct($defaultValue = null)
    {
        $this->set($defaultValue);
    }

    public function get(){
        return $this->value;
    }
    public function set($value){
        $this->value = is_null($value) ? null : strval($value);
    }
    public function isValid(){
        return is_string($this->value) || is_null($this->value);
    }
}
