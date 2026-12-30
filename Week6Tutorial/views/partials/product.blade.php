
<tr>
    <td>
        @if($product['ProductImage'])
            <img src="uploads/{{ $product['ProductImage'] }}"
                 alt="{{ $product['ProductName'] }}" width="80">
        @endif
    </td>
    <td>{{ $product['ProductName'] }}</td>
    <td>{{ $product['Price'] }}</td>
</tr>
