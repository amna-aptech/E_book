 @extends('weblayout.adminlayout')
 @section('content1')

 <div class="container mt-5">
    <h1 class="text-center">AddAuthor</h1>
 <div class="col-sm-12 col-xl-6">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Add Author</h6>
                            <form method="post" action="add_author_data" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label for="" class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control" id=""
                                        aria-describedby="">
                                    
                                </div>





                                 <div class="mb-3">
                                    <label for="" class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" id=""
                                        aria-describedby="">
                                    
                                </div>

                                        <div class="mb-3">
                                    <label for="" class="form-label">Address</label>
                                    <input type="text" name="address" class="form-control" id=""
                                        aria-describedby="">
                                    
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Phone</label>
                                    <input type="text" name="phone" class="form-control" id=""
                                        aria-describedby="">
                                    
                                </div>


                                <div class="mb-3">
                                    <label for="" class="form-label">Image</label>
                                    <input type="file" name="image" class="form-control" id=""
                                        aria-describedby="">
                                    
                                </div>

                                <div class="mb-3">
                                    <label for="" class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" id=""
                                        aria-describedby="">
                                    
                                </div>
                              
                                <button class="btn btn-primary">Add_Author</button>
                            </form>
                        </div>
                    </div>
 </div>
 


                    @endsection