<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="{{$metaDescription ?? 'Default Description'}} ">
    <title>{{$metaTitle ?? 'Default title'}}</title>
</head>
<body>
@include('partials.navigation')
{{ $slot }}

@if(isset($sidebar))

<div id="sidebar">

    <h3>Sidebar</h3>
    <div>{{$sidebar}}</div>

</div>
@endif
</body>
</html>
