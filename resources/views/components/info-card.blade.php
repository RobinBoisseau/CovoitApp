@props(['title'])
<div style="border: 1px dashed #333; padding: 15px; margin: 10px 0;">
    <h4 style="margin-top: 0; color: #333;">{{ $title }}</h4>
    {{ $slot }}
</div>