<?php

namespace Sunnysideup\HasOneEdit;

use SilverStripe\ORM\DataObject;
use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\FormField;

/**
 * Trait ProvidesHasOneInlineFields
 * @package Sunnysideup\HasOneEdit
 * @mixin DataObject
 */
trait ProvidesHasOneInlineFields
{
    /**
     * @param string $relationName
     * @param array $fieldsToShow
     *               If nothing is provided, all getCMSFields dataFields will show.
     *               You can set fields to show by providing
     *               db, has_one, many_many, etc. OR
     *               You can also set the names of actual fields - e.g. MyTitle, Notes, etc.
     * @return FieldList|FormField[]
     */
    public function provideHasOneInlineFields(string $relationName, ?array $fieldsToShow = [])
    {
        // work out which fields to show
        $finalFieldsToShow = [];
        if (count($fieldsToShow) > 0) {
            foreach ($fieldsToShow as $fieldsToShowEntry) {
                if(in_array($fieldsToShowEntry, ['db', 'has_one', 'has_many', 'many_many', 'belongs_to', 'belongs_many_many'])) {
                    $relList = $this->Config()->get($fieldsToShowEntry);
                    if(is_array($relList)) {
                        $fieldsToShowEntry = array_keys($relList);
                    } else {
                        $fieldsToShowEntry = [];
                    }
                }
                $fieldsToShowEntry = is_array($fieldsToShowEntry) ? $fieldsToShowEntry : [$fieldsToShowEntry];
                $finalFieldsToShow = array_merge(
                    $finalFieldsToShow,
                    $fieldsToShowEntry
                );
            }
        }

        // compile the form fields
        $fields = $this->getCMSFields()->dataFields();
        foreach ($fields as $name => $field) {
            if (count($finalFieldsToShow) === 0 || in_array($name, $finalFieldsToShow)) {
                $field->setName($relationName . HasOneEdit::FIELD_SEPARATOR . $field->getName());
            } else {
                unset($fields[$name]);
            }
        }

        return $fields;
    }
}
