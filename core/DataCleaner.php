<?php

namespace Core;

class DataCleaner 
{
    protected $data;
    
    public function __construct($data)
    {
        $this->data = $data;
    }

    protected function fields()
    {
        return null;
    }

    public function clean($action = 'default', $data = null)
    {
        $data ??= $this->data;
        $result = [];
        $fields = $this->fields();
        $fields = $fields[$action] ?? $fields;

        if (!$fields || $fields == '*') {
            return $data;
        }

        foreach ($fields as $field) {
            if (!empty($data[$field])) {
                $result[$field] = $data[$field];
            }
        }

        return $result;
    }

    public function cleaned($action = 'default', $data = null)
    {
        return $this->clean($action, $data);
    }
}