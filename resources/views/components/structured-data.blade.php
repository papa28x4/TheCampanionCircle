@props(['path'])

@if(File::exists(resource_path('json/schemas/' . $path)))
    <script type="application/ld+json">
        {!! File::get(resource_path('json/schemas/' . $path)) !!}
    </script>
@endif