@props(['type' => 'success'])

@if(session($type))
    <div class="mb-4 rounded-md border border-green-200 bg-green-50 p-4 text-green-800">
        {{ session($type) }}
    </div>
@endif
