<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/cdn/bootstrap.min.css')}}"/>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/css/cdn/font-awesome.min.css')}}">
    <!-- Ionicons -->
    <link href="{{ asset('assets/css/cdn/ionicons.min.css')}}" rel="stylesheet">
    <style>
        .khmer {
            font-family: hanuman, DejaVu Sans;
            font-weight: 400;
            padding: 2px;
            margin: 0px;
        }

        .thd {
            background-color: #e6b239;
            font-weight: 400;
        }
    </style>
</head>
<body>
<p class="khmer">របាយការណ៍សង្ខេបព័ត៌មានប្រេងដែលបានទទួល</p>
<p class="khmer">ឈ្មោះអតិថិជន​                      {{(auth()->user()->customer_no) ?? ''}}:{{(auth()->user()->name) ?? ''}}</p>​
<p class="khmer"> {{$from_date ? 'ចាប់ពីថ្ងៃទី:'.$from_date : ''}} {{$to_date ? 'ដល់់ថ្ងៃទី'.$to_date :''}}</p>

<table class="table table-bordered text-center">
    <thead>
    <tr>
        <th style="background-color: #e6b239;" class="text-center khmer" rowspan="2">ថ្ងៃកក់</th>
        <th style="background-color: #e6b239;" class="text-center khmer" rowspan="2">ថ្ងៃទទួល</th>
        <th style="background-color: #e6b239;" class="text-center khmer" colspan="{{count($all_products)}}">
            បរិមាណទិញ(លីត្រ)
        </th>
        <th style="background-color: #e6b239;" class="text-center khmer" rowspan="2">សរុបបរិមាណ</th>
        <th style="background-color: #e6b239;" class="text-center khmer" colspan="{{count($all_products)}}">
            ចំនួនទឹកប្រាក់ជាដុល្លារ
        </th>
        <th style="background-color: #e6b239;" class="text-center khmer" rowspan="2">សរុបទឹកប្រាក់</th>
    </tr>
    <tr>
        @foreach($all_products as $id => $product)
            <th style="background-color: #e6b239;" class="text-center khmer">{{$product['name']}}</th>
        @endforeach
        @foreach($all_products as $id => $product)
            <th style="background-color: #e6b239;" class="text-center khmer">{{$product['name']}}</th>
        @endforeach
    </tr>
    </thead>
    <tbody>
    @php(  $products = [])
    @php($total_product_amounts=0)
    @php($total_product_price=0)
    @foreach($bookings as $booking)
        @foreach ($booking->orders as $order)
            @if(isset($products[$order->product_id]))
                @php($products[$order->product_id]['amount'] += $order->amount)
                @php($products[$order->product_id]['product_price'] +=$order->product->price)
            @else
                @php($products[$order->product_id] = [
                 'amount' => $order->amount,
                 'name' => $order->product->name,
                 'id' => $order->product_id,
                 'product_price' => $order->product->price
               ])
            @endif
        @endforeach
        @foreach ($booking->orders as $order)
            @php($total_product_amounts =($total_product_amounts ?? 0) + $order->amount)
            @php($total_product_price=($total_product_price ?? 0) + $order->product->price)
        @endforeach

        <tr>
            <td> {{formatDateBack($booking->created_at)}}</td>
            <td>null</td>
            @foreach($all_products as $id => $product)
                <td class="text-center">
                    @foreach ($booking->orders as $order)
                        @if($product->id == $order->product_id)
                            {{ $order->amount }}
                        @endif
                    @endforeach
                </td>
            @endforeach
            @php($product_amounts=[])
            @foreach ($booking->orders as $order)
                @if(isset($product_amounts[$booking->id]))
                    @php($product_amounts[$booking->id]['amount'] += $order->amount)
                      @php($product_amounts[$booking->id]['product_price'] += $order->product->price )
                @else
                    @php($product_amounts[$booking->id] = [
                     'amount' => $order->amount,
                     'product_price'=> $order->product->price,
                     'id'=> $booking->id
                   ])
                @endif
            @endforeach
            <td>
                @foreach($product_amounts as $amount)
                    @if($amount['id'] == $booking->id)
                        {{number_format($amount['amount'] , 2 , "." , "")}}
                    @endif
                @endforeach
            </td>
            @foreach($all_products as $id => $product)
                <td class="text-center">
                    @foreach ($booking->orders as $order)
                        @if($product->id == $order->product_id)
                            {{ number_format($order->product->price, 2 , "." , "") }}
                        @endif
                    @endforeach
                </td>
            @endforeach
            <td>
                @foreach($product_amounts as $amount)
                    @if($amount['id'] == $booking->id)
                        {{number_format($amount['product_price'] , 2 , "." , "")}}
                    @endif
                @endforeach
            </td>
        </tr>
    @endforeach
    <tr>
        <td colspan="2" class="khmer">សរុប</td>
        @foreach($all_products as $product)
            <td class="text-center">
                @foreach ($products as $p)
                    @if($p['id'] == $product->id)
                        {{number_format($p['amount'] , 2 , "." , "")}}
                    @endif
                @endforeach
            </td>
        @endforeach
{{--        number_format(number,decimals,decimalpoint,separator)--}}
        <td>{{number_format($total_product_amounts , 2 , "." , "")}}</td>
        @foreach($all_products as $product)
            <td class="text-center">
                @foreach ($products as $p)
                    @if($p['id'] == $product->id)
                        {{number_format($p['product_price'] , 2 , "." , "")}}
                    @endif
                @endforeach
            </td>
            @endforeach
        <td>{{number_format($total_product_price , 2 , "." , "")}}</td>
    </tr>
    </tbody>
</table>
</body>
</html>