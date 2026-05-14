<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Query Builder - Them</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="container">
<h1 class="text-center">Them Mon Hoc</h1>
<form action="{{route('luumonhoc')}}" method="post">
@csrf
<div class="mb-3">
<label class="form-label">Ten Mon Hoc</label>
<input type="text" class="form-control" name="tenmh" placeholder="nhap ten monhoc">
@error("tenmh")
<div class="text-danger">{{$message}}</div>
@enderror
</div>
<div class="mb-3">
<label class="form-label">So tin chi</label>
<input type="text" class="form-control" name="sotinchi" placeholder="nhap so tin chi">
@error("sotinchi")
<div class="text-danger">{{$message}}</div>
@enderror
</div>
<div>
<input type="submit" name="luutru" class="btn btn-primary" value="Luu Lai">
</div>
</form>
</div>
</body>
</html>