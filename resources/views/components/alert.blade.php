@props(['type' => 'success'])

@if(session($type))
    <div class="mb-4 px-4 py-3 rounded-md border border-green-300 bg-green-100 text-green-800">
        {{ session($type) }}
    </div>
@endif
