@props(['field'])

@error($field)
    <p class="text-red-600 font-semibold">{{ $message }}</p>
@enderror