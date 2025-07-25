
    @foreach ($products as $product)
        <option value="{{ $product->id_producto }}"
            data-kt-rich-content-subcontent="{{ \Illuminate\Support\Str::limit($product->descripcion, 10, '…') }}"
            data-kt-rich-content-icon="{{ asset('storage/' . $product->imagen) }}">
            {{ $product->nombre_producto }}
        </option>
    @endforeach

