@props([
    'id' => 'rating-' . uniqid(),
    'max' => 5,
    'value' => 0,
    'readonly' => false,
    'name' => null,
])

<div class="rating" id="{{ $id }}" {{ $attributes }}>
    @for($i = 1; $i <= $max; $i++)
        <i class="fa fa-star{{ $i <= $value ? ' text-warning' : '-o text-muted' }}" 
           data-value="{{ $i }}"
           @if(!$readonly) style="cursor: pointer;" @endif
        ></i>
    @endfor
    
    @if($name && !$readonly)
        <input type="hidden" name="{{ $name }}" value="{{ $value }}" />
    @endif
</div>

@if(!$readonly)
@push('scripts')
<script>
(function() {
    const rating = document.getElementById('{{ $id }}');
    const input = rating.querySelector('input[type="hidden"]');
    const stars = rating.querySelectorAll('i');
    
    stars.forEach((star, index) => {
        star.addEventListener('click', function() {
            const value = parseInt(this.getAttribute('data-value'));
            
            // Update input value
            if (input) {
                input.value = value;
            }
            
            // Update stars
            stars.forEach((s, i) => {
                if (i < value) {
                    s.className = 'fa fa-star text-warning';
                } else {
                    s.className = 'fa fa-star-o text-muted';
                }
            });
        });
    });
})();
</script>
@endpush
@endif
