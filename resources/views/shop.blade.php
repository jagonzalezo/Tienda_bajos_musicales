@extends('layouts.app')

@section('content')

{{-- Sidebar del carrito --}}
@include('partials.cart')

<h1 class="mb-4">Bajos Musicales</h1>

<div class="row">

    {{-- Producto de ejemplo - esto luego vendrá de la BD --}}
    <div class="col-md-4">
        <div class="card product-item"
             data-id="1"
             data-name="Bajo Fender Precision"
             data-price="599.99"
             data-stock="10">

            <div class="card-body">
                <h5 class="card-title">Bajo Fender Precision</h5>
                <p>Precio: $599.99</p>
                <p>Stock: <span class="stock">10</span></p>

                <input type="number" class="form-control qty-input mb-2" min="1" value="1">
                <button class="btn btn-primary add-to-cart">Agregar al carrito</button>
            </div>
        </div>
    </div>

</div>

@endsection


@push('scripts')
<script>
$(document).ready(function(){

    let cart = {};

    function renderCart(){
        let html = '<ul class="list-group">';
        let subtotal = 0;

        Object.values(cart).forEach(item => {
            subtotal += item.price * item.qty;
            html += `<li class="list-group-item d-flex justify-content-between">
                        ${item.name} (x${item.qty})
                        <span>$${(item.price * item.qty).toFixed(2)}</span>
                    </li>`;
        });

        html += '</ul>';

        let iva = subtotal * 0.13;
        let total = subtotal + iva;

        html += `
        <div class="mt-2">
            Subtotal: $${subtotal.toFixed(2)}<br>
            IVA (13%): $${iva.toFixed(2)}<br>
            <strong>Total: $${total.toFixed(2)}</strong>
        </div>
        <div class="mt-2">
            <button id="checkout" class="btn btn-success btn-sm">Realizar Pago</button>
            <button id="clear-cart" class="btn btn-danger btn-sm">Limpiar carrito</button>
        </div>
        `;

        $('#cart-contents').html(html);
    }


    // Agregar producto al carrito
    $('.add-to-cart').click(function(){
        const card = $(this).closest('.product-item');
        const id = card.data('id');
        const name = card.data('name');
        const price = parseFloat(card.data('price'));
        const stock = parseInt(card.data('stock'));
        const qty = parseInt(card.find('.qty-input').val()) || 1;

        if(qty > stock){
            alert("Cantidad mayor al stock");
            return;
        }

        if(cart[id]){
            cart[id].qty += qty;
        } else {
            cart[id] = { id, name, price, qty };
        }

        // reduce stock visual
        const newStock = stock - qty;
        card.data('stock', newStock);
        card.find('.stock').text(newStock);

        renderCart();
    });


    // limpiar carrito
    $(document).on('click', '#clear-cart', function(){
        cart = {};
        location.reload();
    });


    // checkout
    $(document).on('click', '#checkout', function(){
        localStorage.setItem("cart", JSON.stringify(cart));
        window.location.href = "{{ route('checkout') }}";
    });

});
</script>
@endpush

