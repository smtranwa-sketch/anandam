@props(['name', 'label' => null, 'id' => null])

<div>
    @if($label)
        <label for="{{ $id ?? $name }}">{{ $label }}</label>
    @endif

    <textarea id="{{ $id ?? $name }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'form-control']) }}>
        {!! $slot ?? old($name) ?? '' !!}
    </textarea>

    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create(document.querySelector('#{{ $id ?? $name }}'))
            .catch(error => {
                console.error(error);
            });
    </script>
</div>
