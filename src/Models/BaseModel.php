<?php

namespace Gsi\Models;

abstract class BaseModel
{
    public function update(array $data)
    {
        foreach ($data as $field) {
            $this->$field = $data[$field];
        }
    }

    public function serialize(): array
    {
        $result = [];

        $reflectionClass = new \ReflectionClass($this);
        $properties = $reflectionClass->getProperties();

        array_walk($properties, function ($reflectionProperty) use (&$result) {
            $propertyName = $reflectionProperty->name;
            $result[$reflectionProperty->name] = $this->$propertyName;
        });

        return $result;
    }
}