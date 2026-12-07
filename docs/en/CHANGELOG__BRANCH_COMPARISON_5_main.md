# Breaking changes: 5 -> main

Compared: `5` (4fac344) -> `main` (a6e63b0), generated 2026-12-07.

## Summary

`main` only supports Silverstripe framework 6 and asset-admin 3, so it cannot be installed on Silverstripe 4 or 5 sites. It also adds permission checks that can silently skip saving related records.

## Breaking changes

### PHP

- `Sunnysideup\HasOneEdit\DataObjectExtension` now extends `SilverStripe\Core\Extension` instead of `SilverStripe\ORM\DataExtension`. Code that relies on the `DataExtension` parent (type checks, subclasses using `$this->owner` or `DataExtension` methods) may break. Fix: use `$this->getOwner()` and extend `Extension`.
- `DataObjectExtension::onBeforeWrite()` now skips a related record when the current user lacks permission (`canEdit()` for an existing record, `canCreate()` for a new one). Has-one inline field changes that used to be saved may now be silently ignored. Fix: make sure the user has the permissions on the related object, or adjust its `canEdit`/`canCreate`.
- `HasOneUploadField::saveInto()` now returns early, without saving, if the related record is missing or the same permission check fails. It previously failed or saved regardless. Fix: check permissions on the related object.
- `HasOneUploadField`: multi-upload detection changed. If the related object is missing, `hasOneMultiUpload` is now `true`. Previously it was `false` in that case. This may change the upload field's behaviour (unconfirmed).
- `UpdateFormExtension::updateEditForm()` now calls `FieldList::getDataFields()` and `FormField::getValue()`. These exist only in Silverstripe 6, so the class does not work on older versions.

### Composer

- `silverstripe/framework` constraint changed from `~4.0 || ~5.0` to `^6.3.10`. Silverstripe 4 and 5 sites cannot use this branch. Upgrade the site to Silverstripe 6 first.
- `silverstripe/asset-admin` constraint changed from `~1.0 || ~2.0` to `^3.0`. Upgrade asset-admin to 3.x. Any custom code that extends `UploadField` may need adapting.
