@props(['brand', 'eager' => false])
<img src="{{ \App\Support\Catalog::image($brand['name']) }}" alt="{{ $brand['name'] }} pack, {{ $brand['composition'] }}" width="900" height="900" loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async">
