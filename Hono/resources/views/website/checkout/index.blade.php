@extends('website.master')
@section('body')
    <!-- ...:::: Start Breadcrumb Section:::... -->
    <div class="breadcrumb-section breadcrumb-bg-color--golden">
        <div class="breadcrumb-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h3 class="breadcrumb-title">Checkout</h3>
                        <div class="breadcrumb-nav breadcrumb-nav-color--black breadcrumb-nav-hover-color--golden">
                            <nav aria-label="breadcrumb">
                                <ul>
                                    <li><a href="index.html">Home</a></li>
                                    <li><a href="shop-grid-sidebar-left.html">Shop</a></li>
                                    <li class="active" aria-current="page">Checkout</li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- ...:::: End Breadcrumb Section:::... -->

    <!-- ...:::: Start Checkout Section:::... -->
    <div class="checkout-section mb-3">
        <div class="container">
            <form action="{{route('website.checkout.new-order')}}" method="post">
                @csrf
            <!-- Start User Details Checkout Form -->
                <div class="checkout_form" data-aos="fade-up" data-aos-delay="400">
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <h3>Billing Details</h3>
                            <div class="row">
                                <div class="col-12">
                                    <div class="default-form-box" id="delivery">
                                        <label>Delivery address <span>*</span></label>
                                        <textarea  class="form-control" id="delivery" name="delivery_address" placeholder="House number and street name" type="text"></textarea>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-6 col-md-6">
                            <h3>Your order</h3>
                            <div class="order_table table-responsive">
                                <table>
                                    <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Total</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @php($sum = 0)
                                    @foreach(Cart::Content() as $cartProduct)
                                    <tr>
                                        <td> {{$cartProduct->name}} <strong>  X {{$cartProduct->qty}}</strong></td>
                                        <td> {{$cartProduct->price * $cartProduct->qty}}</td>
                                    </tr>
                                        @php($sum = $sum +($cartProduct->price * $cartProduct->qty))
                                    @endforeach
                                    </tbody>
                                    <tfoot>
                                    <tr>
                                        <th>Cart Subtotal</th>
                                        <td>{{$sum}}</td>
                                    </tr>
                                    <tr>
                                        <th>Shipping</th>
                                        <td><strong>{{$shipping = 100}}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Order Tax</th>
                                        <td><strong>{{$tax = round($sum * 0.15)}}</strong></td>
                                    </tr>
                                    <tr class="order_total">
                                        <th>Order Total</th>
                                        <td><strong>{{$Payable = $sum + $shipping + $tax}}</strong></td>
                                    </tr>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="payment_method">
                                <div class="col-md-6">
                                    <label class="mt-3">Payment Method</label>

                                    <div class="single-checkbox checkbox-style-3 d-flex align-items-center gap-3 mt-2">

                                        <label class="d-flex align-items-center gap-1 m-0">
                                            <input type="radio" name="payment_method" value="cash" checked>
                                            COD
                                        </label>

                                        <label class="d-flex align-items-center gap-1 m-0">
                                            <input type="radio" name="payment_method" value="online">
                                            Online
                                        </label>

                                    </div>
                                </div>
                                <input type="hidden" name="order_total" value="{{$Payable}}">
                                <input type="hidden" name="shipping_total" value="{{$shipping}}">
                                <input type="hidden" name="tax_total" value="{{$tax}}">
                                <div class="order_button pt-3">
                                    <button class="btn btn-md btn-black-default-hover" type="submit">Proceed to
                                        Payment</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form><!-- Start User Details Checkout Form -->
        </div>
    </div><!-- ...:::: End Checkout Section:::... -->
@endsection
