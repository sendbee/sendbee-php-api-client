<?php


namespace Sendbee\Api\Support;


/**
 * Model field that can be null
 *
 * Unlike FieldModel (which always holds a model instance), the value is null
 * until a model is set, and setting null (or a non-object value) clears it.
 */
class FieldNullableModel
{
    protected $value;
    protected $modelClass;

    public function __construct($modelClass, $defaultValue = null)
    {
        $this->modelClass = $modelClass;
        $this->set($defaultValue);
    }

    public function get(){
        return $this->value;
    }
    public function set($value = null){
        if ($value instanceof $this->modelClass) {
            $this->value = $value;
        } elseif (is_array($value) || is_object($value)) {
            $this->value = new $this->modelClass($value);
        } else {
            $this->value = null;
        }
    }
    public function isValid(){
        if (is_null($this->value)) {
            return true;
        }

        foreach ($this->value->getAttributes() as $field)
        {
            if(!$field->isValid())
            {
                return false;
            }
        }

        return true;
    }
}
