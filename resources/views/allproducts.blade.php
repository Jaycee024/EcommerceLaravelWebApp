@extends('maindesign')

@section('all_products')
 <section class="shop_section layout_padding">
    <div class="container">
      <div class="row">
        @foreach($products as $product)
        <div class="col-sm-6 col-md-4 col-lg-3">
          <div class="box">
            <a href="{{route('product_details',$product->id)}}">
              <div class="img-box">
                <img src="{{ asset('products/' .$product->product_image)}}" alt="">
              </div>
              <div class="detail-box">
                <h6>
                  {{$product->product_title}}
                </h6>
                <h6>
                  Price
                  <span>
                    ₱{{$product->product_price}}
                  </span>
                </h6>
              </div>
              <div class="new">
                <span>
                  New
                </span>
              </div>
            </a>
            <a href="{{ route('add_to_cart', $product->id) }}"
            style="background: #2a5885; color: white; border: none; padding: 2px 5px; font-size: 15px; border-radius: 4px; cursor: pointer;">
                Add to Cart
                </a>
          </div>
        </div>

        @endforeach
      </div>
      <div class="btn-box">
        </a>
      </div>
    </div>
@endsection
