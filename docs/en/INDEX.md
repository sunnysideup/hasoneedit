# SilverStripe Has One Edit Module Examples

Based on the module documentation, here are examples demonstrating how to use the `HasOneEdit` module in a SilverStripe project.

## Example 1: Basic Manual Usage

If you want to manually add a specific field from a `has_one` relationship to your main object's CMS fields, you use the `HasOneName-_1_-FieldName` naming convention.

Here is what that looks like in code based on the `Show` and `Title` example from the text:

```php
use SilverStripe\CMS\Model\SiteTree;
use SilverStripe\Forms\TextField;

class EventPage extends SiteTree
{
    private static $has_one = [
        'Show' => Show::class
    ];

    public function getCMSFields()
    {
        $fields = parent::getCMSFields();

        // Adding the related 'Show' object's 'Title' field directly to this page
        // using the required HasOneName-_1_-FieldName syntax
        $fields->addFieldToTab(
            'Root.Main',
            TextField::create('Show-_1_-Title', 'Show Title')
        );

        return $fields;
    }
}
```

## Example 2: Using the `ProvidesHasOneInlineFields` Trait

If you don't want to type out every single field manually and just want to pull in the fields from the related object, you can use the trait and the `getInlineFields` method.

**1. The Related Object (The `has_one`):**

```php
use SilverStripe\ORM\DataObject;
use Sunnysideup\HasOneEdit\ProvidesHasOneInlineFields; // Assuming this namespace

class RelatedObject extends DataObject
{
    // Add the trait to the related object as instructed
    use ProvidesHasOneInlineFields;

    private static $db = [
        'Title' => 'Varchar',
        'Description' => 'Text'
    ];
}
```

**2. The Owning Object (Where you want to edit the fields):**

```php
use SilverStripe\ORM\DataObject;
use Sunnysideup\HasOneEdit\HasOneEdit;

class MyMainObject extends DataObject
{
    private static $has_one = [
        'Relation' => RelatedObject::class
    ];

    public function getCMSFields()
    {
        $fields = parent::getCMSFields();

        // Automatically fetches the fields from RelatedObject and formats their names correctly
        $fields->addFieldsToTab(
            'Root.RelatedObject',
            HasOneEdit::getInlineFields($this, 'Relation', ['db'])
        );

        return $fields;
    }
}
```

## Example 3: Supporting your own Custom Form

If you are building your own frontend form (not in the standard CMS), the documentation notes you must apply the extension to your controller and call `extend`:

```php
class MyCustomController extends Controller
{
    public function MyEditForm()
    {
        $form = Form::create($this, 'MyEditForm', $fields, $actions);

        // You must call this extension hook before returning the form
        // so that the has_one fields populate correctly
        $this->extend('updateEditForm', $form);

        return $form;
    }
}
```
