<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Document</title>
</head>
<body> 
    <div class="container">
        <div class="row">
        <div class="col-12 my-5 mb-5">
         <div class="border-bottom d-flex justify-content-between align-items-center">
                <h2 class="mb-0">Users Edit</h2>
                <a href="{{route('contact.index')}}" class="btn btn-primary">Return to List Contact</a>
         </div>
        </div>      
        @if($errors->any())

        <ul>
            @foreach($errors->all() as $error)
                <li>{{$error}}</li>
            @endforeach
        </ul>


        @endif
               <form action="{{route('contact.update', $contact->id)}}" method="POST">
                    @csrf @method('PUT')
                <div class="form-group mt-3">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ $contact->name}}" />
                </div>
                <div class="form-group mt-3">
                    <label for="name">Contact</label>
                    <input type="text" id="contact" name="contact" class="form-control" value="{{ $contact->contact}}" >
                </div>
                <div class="form-group mt-3">
                    <label for="name">Email</label>
                    <input type="email" id="Email" name="email" class="form-control" value="{{ $contact->email}}"/>
                </div>
                <div class="form-group mt-3">
                    <button class="btn btn-primary">Edit Contact Now</button>
                </div>
               </form>
            </div>
        </div>
    </div>
    
</body>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
</html>