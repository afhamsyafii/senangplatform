@props(['name'=>'password','label'=>'Password','new'=>false])
<label for="{{ $name }}">{{ $label }}</label>
<div class="credential">
    <input type="password" id="{{ $name }}" name="{{ $name }}" autocomplete="{{ $new?'new-password':'current-password' }}" required>
    <button type="button" hidden aria-controls="{{ $name }}" aria-pressed="false">Show</button>
</div>
