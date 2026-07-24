 @extends('weblayout.adminlayout')
 @section('content1')
 <div class="container mt-5">
     <div class="col-12">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h2 class="mb-4 text-center">All Authors</h6>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Id</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Address</th>
                                            <th scope="col">Phone</th>
                                            <th scope="col">Image</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($user as $u)
                                        @if($u-> user_role == "1")
                                        <tr>
                                            <th scope="row">{{$u -> id}}</th>
                                            <td>{{$u -> name}}</td>
                                            <td>{{$u -> email}}</td>
                                            <td>{{$u -> address}}</td>
                                            <td>{{$u -> phone}}</td>
                                            <td>
                                                <img style="height:50px; width:50px " src="/upload/{{$u -> image}}" alt="">
                                            </td>
                                            <td>
                                                <button class="btn btn-danger"><a href="{{url('/delete_author' , $u->id)}}" class="text-dark">Delete</a></button>
                                                <button class="btn btn-warning"><a href="{{url('/edit_author' , $u -> id)}}" class="text-dark">Edit</a></button>
                                            </td>
                                           
                                        </tr>
                                        @endif
                                       @endforeach
                                       
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
 </div>

                    @endsection