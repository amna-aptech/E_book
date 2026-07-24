 @extends('weblayout.authorlayout')
 @section('content2')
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
                                            <th scope="col">Price</th>
                                            <th scope="col">CoverImage</th>
                                            <th scope="col">BookPdf</th>
                                           
                                        </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($book as $b)
                                    @if($b -> author == Auth::user()->name)
                                       
                                    <tr>
                                        <td>{{$b->id}}</td>
                                        <td>{{$b->name}}</td>
                                        <td>{{$b->price}}</td>
                                        <td>
                                            <img style="height:50px" src="{{url('CoverImage' , $b->CoverImage)}}" alt="">
                                           
                                        </td>
                                        <td>
                                            
                                                <a target="_blank" href="{{url('BookPdf' , $b->BookPdf)}}" class="btn btn-success">Download</a>
                                            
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