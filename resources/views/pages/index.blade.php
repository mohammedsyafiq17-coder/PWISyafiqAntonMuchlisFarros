@foreach($products as $index => $item)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $item->name_product }}</td>
        <td>{{ $item->stock_product }}</td>
        <td>Rp. {{ number_format($item->price_product, 0, ',', '.') }}</td>
        <td>{{ $item->desc_product }}</td>
        <td>
            <!-- Your Action buttons (Edit/Delete) -->
        </td>
    </tr>
@endforeach