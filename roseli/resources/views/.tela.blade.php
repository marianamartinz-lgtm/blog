<!DOCTYPE html>
<html>
<head>
    <title>Posts</title>
</head>
<body>
    <h1>Lista de Posts</h1>
    @foreach($posts as $post)
        <div>
            <h2>{{ $post['title'] }}</h2>
            <p>{{ $post['content'] }}</p>
        </div>
        <hr>
    @endforeach
</body>
</html>
