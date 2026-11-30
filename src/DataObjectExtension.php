<?php

namespace Sunnysideup\HasOneEdit;

use SilverStripe\Core\Config\Config;
use SilverStripe\Core\Extension;
use SilverStripe\ORM\DataObject;

class DataObjectExtension extends Extension
{
    /**
     * @see \SilverStripe\ORM\DataObject::onBeforeWrite()
     */
    public function onBeforeWrite()
    {
        $changed = $this->getOwner()->getChangedFields();
        $toWrite = [];

        foreach ($changed as $name => $value) {
            if (!HasOneEdit::isHasOneEditField($name)) {
                continue;
            }

            [$relationName, $fieldOnRelation] = HasOneEdit::getRelationNameAndField($name);
            $relatedObject = HasOneEdit::getRelationRecord($this->getOwner(), $relationName);
            if ($relatedObject === null) {
                continue;
            }

            if ($relatedObject->exists() ? !$relatedObject->canEdit() : !$relatedObject->canCreate()) {
                continue;
            }

            $changed = $this->checkIfFieldHasChangeForHasOnedEdit($relatedObject, $fieldOnRelation, $value);

            if ($changed) {
                $toWrite[$relationName] = $relatedObject;
            }
        }

        foreach ($toWrite as $relationName => $obj) {
            $obj->write();
            $this->getOwner()->setField("{$relationName}ID", $obj->ID);
        }
    }

    private function checkIfFieldHasChangeForHasOnedEdit($relatedObject, $fieldOnRelation, $value)
    {
        $relatedObject->setCastedField($fieldOnRelation, $value['after']);
        $dbs = Config::inst()->get($relatedObject->ClassName, 'db');
        $type = $dbs[$fieldOnRelation] ?? '';

        // special case for Enum
        if($type && stripos($type, 'Enum') === 0) {
            $dbFieldObject = $relatedObject->dbObject($fieldOnRelation);
            return $dbFieldObject->getDefault() !== $value['after'];
        }
        return ! empty($value['after']) && $relatedObject->isChanged($fieldOnRelation, DataObject::CHANGE_VALUE);
    }


}
