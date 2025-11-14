<?php 

declare(strict_types=1);

namespace AssigmentApp\Helper;

use AssigmentApp\Exception\ValidateException;

class Validator
{
    /**
     * @param array|null $jsonArray - array from a json string
     * @param string $entryName - entry name to be processed: employee, task, etc
     * @param array $keys - list of keys all entries should contain
     * @throws ValidateException
     */
    public static function validateJson(array|null $jsonArray, string $entryName, array $keys) : void
    {
        if (empty($jsonArray)) {
            throw new ValidateException("Please provide an " . $entryName . " list in json format with the following elements: " . implode(", ", $keys));
        }
        foreach ($jsonArray as $element) {
            foreach ($keys as $key) {
                if (empty($element[$key])) {
                    throw new ValidateException("All " . $entryName . " entries must have the following elements: " . implode(", ", $keys));
                }
            }
        }
    }
}
