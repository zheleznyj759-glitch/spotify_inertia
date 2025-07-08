@php
    $url = asset('storage/' . $getState());
@endphp

<audio controls style="width: 300px; padding-left:4px; padding-right:4px">
    <source src="{{ $url }}" type="audio/mpeg">
    Your browser does not support the audio element.
</audio>