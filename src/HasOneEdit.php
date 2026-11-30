<?php

namespace Sunnysideup\HasOneEdit;

use SilverStripe\Forms\FormField;
use SilverStripe\Forms\FieldList;
use SilverStripe\ORM\DataObject;

/**
 * Class HasOneEdit
 * @package Sunnysideup\HasOneEdit
 */
class HasOneEdit
{
    /**
     *
     */
    public const FIELD_SEPARATOR = '-_1_-';

    /**
     *
     */
    public const SUPPORTED_SEPARATORS = [
        self::FIELD_SEPARATOR,
        ':',
        '/',
    ];

    /**
     * @param FormField|string $field
     * @return string[] Array of [relation name, field on relation]
     */
    public static function getRelationNameAndField($field)
    {
        if (!is_string($field)) {
            $field = $field->getName();
        }

        return explode(static::FIELD_SEPARATOR, $field, 2);
    }

    /**
     * @param DataObject $parent
     * @param string $relationName
     * @return DataObject|null
     */
    public static function getRelationRecord(DataObject $parent, $relationName)
    {
        return array_key_exists($relationName, $parent->hasOne()) || array_key_exists($relationName, $parent->belongsTo(false))
            ? $parent->getComponent($relationName)
            : null;
    }

    /**
     * @param FormField|string $field
     * @return bool
     */
    public static function isHasOneEditField($field)
    {
        if (!is_string($field)) {
            $field = $field->getName();
        }

        return boolval(strpos($field, (string) static::FIELD_SEPARATOR));
    }

    /**
     * @param string $fieldName
     * @return string
     */
    public static function normaliseSeparator(string $fieldName): string
    {
        return str_replace(static::SUPPORTED_SEPARATORS, static::FIELD_SEPARATOR, (string) $fieldName);
    }

    /**
     * @param DataObject $parent
     * @param string $relation
     * @param array $fieldsToShow
     *               If nothing is provided, all getCMSFields dataFields will show.
     *               You can set fields to show by providing
     *               db, has_one, many_many, etc. OR
     *               You can also set the names of actual fields - e.g. MyTitle, Notes, etc.
     * @return FieldList|FormField[]
     */
    public static function getInlineFields(DataObject $parent, string $relation, ?array $fieldsToShow = [])
    {
        /** @var DataObject|ProvidesHasOneInlineFields $relatedObject */
        $relatedObject = static::getRelationRecord($parent, $relation);

        return $relatedObject->provideHasOneInlineFields($relation, $fieldsToShow);
    }
}
