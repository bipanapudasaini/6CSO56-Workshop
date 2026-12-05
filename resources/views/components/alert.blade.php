@if ($slot->isNotEmpty())
    <div style="padding: 10px; margin: 10px 0; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px;">
        {{ $slot }}
    </div>
@endif