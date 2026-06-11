<!DOCTYPE html>
<html>

<body>

<h1>{{$name}}</h1>

@foreach($photos as $photo)

<div style="margin-bottom:40px">

<img
src="{{public_path('storage/photos/'.$photo->image)}}"
width="250">

<p>

Bib:
{{$photo->detected_number}}

</p>

</div>

@endforeach

</body>

</html>