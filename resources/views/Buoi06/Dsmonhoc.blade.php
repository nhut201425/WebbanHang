<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Query Builder</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="container">
<h1 class="text-center">Danh Sach Mon Hoc</h1>
<div>
<a href="{{route('themmonhoc')}}" class="btn btn-success mb-3">Them mon hoc moi</a>
</div>
<table class="table table-bordered">
<thead>
<tr>
<th>Ma Mon Hoc</th>
<th>Ten Mon Hoc</th>
<th>So tin chi </th>
<th>Thao Tac</th>
</tr>
</thead>
<tbody>
@foreach($dsmonhoc as $mh)
<tr>
<td>{{$mh->mamh}}</td>
<td>{{$mh->tenmh}}</td>
<td>{{$mh->sotinchi}}</td>
<td>

<a href="{{route('suamonhoc', $mh->mamh)}}" class="btn btn-primary">Sua</a>

<a href="{{route('xoamonhoc', $mh->mamh)}}" class="btn btn-warning">Xoa</a>

</td>
</tr>
@endforeach
</tbody>
<tfoot>
<tr>
<th colspan="3" class="text-center">
Tong So mon hoc : {{$dsmonhoc->count()}}<br/>
So tin chi nhieu: {{$dsmonhoc->max('sotinchi')}}<br/>
So tin chi trung binh: {{number_format($dsmonhoc->avg('sotinchi'),2)}}<br/>
Tong so tin chi:{{$dsmonhoc->sum("sotinchi")}}

</th>
</tr>
</tfoot>
</table>
</div>
</body>
</html>