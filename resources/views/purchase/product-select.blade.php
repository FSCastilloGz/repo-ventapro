
    @foreach ($products as $product)
        <option value="{{ $product->id_producto }}"
            data-kt-rich-content-subcontent="{{ $product->sku}}"
            data-kt-rich-content-icon-symbol="{{ substr($product->nombre_producto, 0, 1) }}"
            data-kt-rich-content-icon="{{ asset('storage/' . $product->imagen) }}">
            {{ $product->nombre_producto }}
        </option>
    @endforeach


