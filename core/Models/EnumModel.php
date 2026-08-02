<?php

namespace Core\Models;

use Core\Exceptions\EnumModelNotFoundKeyException;

class EnumModel {

    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function get(array $only = [], string $sort = 'ASC') 
    {
        $data = $this->data;

        if ($only) {
            $data = array_intersect_key($data, array_flip($only));
        }

        if ($sort != 'ASC') {
            $data = collect($data)->sortKeysDesc();
        }

        return $data;
    }

    public function getExcept(array $except)
    {
        $data = $this->data;
        return array_diff($data, $except);
    }

    public function search($search, $source = [])
    {
        if (empty($source)) {
            $source = $this->get();
        }
        $matches = array_filter($source, function ($item) use ($search) {
            $item = str_replace(' ', '', strtolower($item));
            $search = str_replace(' ', '', strtolower($search));
            return stripos($item, $search) !== false;
        });

        $result = null;
        
        foreach ($matches as $key => $value) {
            $result[] = $key;
        }

        return $result;
    }

    public function find($key) 
    {
        return $this->data[$key] ?? null;
    }

    public function findOrFail($key) 
    {
        $result = $this->find($key);
        
        if (!$result) {
            throw new EnumModelNotFoundKeyException($this, $key);
        }
        
        return $result;
    }

    public function findKey($value, $caseSensitivity = true) 
    {
        $data = $this->data;
        
        if (!$caseSensitivity) {
            $data = array_map('strtolower', $data);
            $value = strtolower($value);
        }
        
        $key = array_search($value, $data);
        
        return ($key) ? $key : null;
    }

    public function findKeyOrFail($value, $caseSensitivity = true) 
    {
        $key = $this->findKey($value);

        if ($key === false) {
            throw new EnumModelNotFoundKeyException($this, $value);
        }

        return $key;
    }
}