<div style="border: 1px solid #ccc; padding: 15px; margin: 10px 0;">

    <h3>{{ $name }}</h3>

    <p>Model: {{ $model }}</p>

    <p>Manufacturer: {{ $manufacturer }}</p>

    <p>Year: {{ $year }}</p>

    <p>Price: {{ $price }}</p>
   @switch($availability)

   @case('available')
     <p style="color: green;">available</p>
   @break
   @case('maintenance')
     <p style="color: orange;">Under maintentce</p>
   @break
    @case('sold out')
     <p style="color: red;">sold out</p>
   @break
   @default
   <p>noting available</p>
  @endswitch
    <div>{{$note}}</div>
</div>