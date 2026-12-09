<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form action="{{route('test.store')}}" method="POST">

    @csrf
 <input type="text" placeholder="enter name" name="name" ><br>
<input type="text" placeholder="enter name" name="name" ><br>
<input type="text" placeholder="enter color" name="color" ><br>
<input type="number" placeholder="enter model" name="model" ><br>
<button type="submit">Submit</button>

</form>


</body>
</html>
