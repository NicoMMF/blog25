<x-layout meta-title="Blog" meta-description="Blog Description">
<h1>Blog</h1>
    @foreach($post as $posts)
        <h2>{{$posts->title}}</h2>

    @endforeach
</x-layout>
