# Breaking changes: 5 -> main

Compared: `5` (4fac344) -> `main` (8a70bb6), generated 2026-12-07.

## Summary

The `main` branch only works with Silverstripe framework 6 and asset-admin 3, and now enforces `canEdit()`/`canCreate()` permission checks when saving has_one edit fields.

## Breaking changes

### PHP

- `Sunnysideup\HasOneEdit\DataObjectExtension` now extends `SilverStripe\Core\Extension` instead of `SilverStripe\ORM\DataExtension`. Any subclass or code relying on `DataExtension` behaviour (e.g. `instanceof DataExtension`, `updateCMSFields`-style DataExtension methods) may break. Fix: adjust subclasses to extend `Extension` and use `getOwner()`.
- Changed behaviour in `DataObjectExtension::onBeforeWrite()`: related has_one records are no longer written if the current user cannot edit them (`canEdit()`) or, for new records, create them (`canCreate()`). Changes that were previously saved silently are now skipped. Fix: grant the needed permissions on the related object.
- Changed behaviour in `HasOneUploadField::saveInto()`: it now returns early without saving when the related record is missing or fails `canEdit()`/`canCreate()`. Previously it would proceed (and could error on a null record).
- `HasOneUploadField`: multi-upload guess changed. When no related object is found, multi-upload is now `true`; before it was also `true`, but the logic was rewritten (unconfirmed for edge cases).
- `UpdateFormExtension::updateEditForm()` now uses `FieldList::getDataFields()` and `FormField::getValue()` (framework 6 API). It no longer works on framework 4/5.

### Composer

- `silverstripe/framework` constraint changed from `~4.0 || ~5.0` to `^6.3.10`. Silverstripe 4 and 5 sites can no longer install this branch. Upgrade the site to framework 6.3.10 or later first.
- `silverstripe/asset-admin` constraint changed from `~1.0 || ~2.0` to `^3.0`. Upgrade asset-admin accordingly.
