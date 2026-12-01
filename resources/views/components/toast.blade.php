@props(['type' => 'info', 'duration' => 5000])
<div x-data="{show:true}" x-show="show" x-transition.duration.300ms class="fixed top-4 inset-x-0 flex justify-center z-50">
    <div class="bg-{{ $type }}-600 text-white px-4 py-2 rounded shadow-lg">
        {{ $slot }}
    </div>
</div>
<script>
    setTimeout(() => $el.__x.$data.show = false, {{ $duration }});
</script>
