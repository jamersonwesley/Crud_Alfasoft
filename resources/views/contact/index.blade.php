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
                <h2 class="mb-0">Users Listage</h2>
                @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-secondary">Logout</button>
                </form>
                @endauth
                @guest
                    <a href="/" class="btn btn-secondary">Return to Login Screen</a>
                @endguest
                @auth
                <a href="{{route('contact.create')}}" class="btn btn-primary">New Contact</a>
                @endauth
         </div>
        </div> 
        @if(session('success'))     
        <div class="alert alert-success" role="alert">
            {{session('success')}}
        </div>
        @endif
        @if(session('error')) 
        <div class="alert alert-danger" role="alert">
        {{session('error')}}
        </div>
        @endif
                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contacts as $contact)
                        <tr>
                            <td>{{$contact->name}}</td>
                            <td>{{$contact->contact}}</td>
                            <td>{{$contact->email}}</td>
                            @auth
                            <td class="d-flex justify-content-start gap2">
            
                            <a href="{{route('contact.edit', $contact->id)}}" class="btn btn-success">Edit</a>
                            <form action="{{route('contact.destroy' , $contact->id)}}" method="POST"> 
                                @csrf @method('DELETE')    
                            <button  class="btn btn-danger">Delete</button></form>
                           
                        </td>
                        @endauth
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
</body>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
</html>