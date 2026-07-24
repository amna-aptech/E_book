 @extends('weblayout.authorlayout')
 @section('content2')

 <div class="container mt-5">
    <h1 class="text-center">Add_Book</h1>
 <div class="col-sm-12 col-xl-6">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Add Book</h6>
                            <form method="post" action="add_book_data" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label for="" class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control" id=""
                                        aria-describedby="">
                                    
                                </div>





                              
                                        <div class="mb-3">
                                    <label for="" class="form-label">Price</label>
                                    <input type="text" name="price" class="form-control" id=""
                                        aria-describedby="">
                                    
                                </div>

                               


                                <div class="mb-3">
                                    <label for="" class="form-label">CoverImage</label>
                                    <input type="file" name="CoverImage" class="form-control" id=""
                                        aria-describedby="">
                                    
                                </div>


                                <div class="mb-3">
                                    <label for="" class="form-label">BookPdf</label>
                                    <input type="file" name="BookPdf" class="form-control" id=""
                                        aria-describedby="">
                                    
                                </div>

                              
                              
                                <button class="btn btn-primary">Add_Book</button>
                            </form>
                        </div>
                    </div>
 </div>
 


                    @endsection