{{--
    Class-component view for <x-form-generator /> (App\View\Components\FormGenerator).

    Renders the same form-builder UI that admin forms compose inline
    (see admin/withdraw/create.blade.php): the saved-field list
    (components.generated-form) plus the add-field modal
    (components.form-generator-modal). $formClassName is the CSS class
    applied to the modal form; it defaults to 'generate-form'.
--}}
<x-generated-form />
<x-form-generator-modal :form-class-name="$formClassName" />
