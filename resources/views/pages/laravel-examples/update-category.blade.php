<x-layout bodyClass="g-sidenav-show  bg-gray-200">

    <!-- <x-navbars.sidebar activePage="category-management"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
     Navbar -->
        <x-navbars.navs.auth titlePage="Category Management"></x-navbars.navs.auth>
        <!-- End Navbar -->
        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card my-4">
                        <div class="card-body px-0 pb-2" style="margin:2%">
                            <form method='POST' action="{{ route('save-categories') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Name</label>
                                        <input type="hidden" name="categoryid" value="{{$categories->id}}">
                                        <input type="text" name="name" class="form-control border border-2 p-2" value='{{ old('name', $categories->name) }}'>
                                        @error('name')
                                    <p class='text-danger inputerror'>{{ $message }} </p>
                                    @enderror
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" name="fullname" class="form-control border border-2 p-2" value='{{ old('fullname', $categories->fullname) }}'>
                                        @error('fullname')
                                    <p class='text-danger inputerror'>{{ $message }} </p>
                                    @enderror
                                    </div>
                                
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Icon</label>
                                        <input type="file" name="icon" class="form-control border border-2 p-2"><br/>
                                        @if(!empty($categories->icon))
                                        <!-- PRODUCTION -->
                                            <img src="{{ config('app.url_dev').'/storage/app/public/'.$categories->icon }}" class="avatar avatar-sm me-3 border-radius-lg" alt="user1">
                                        <!-- LOCAL 
                                            <img src="{{ config('app.url_dev').'/storage/'.$categories->icon }}" class="avatar avatar-sm me-3 border-radius-lg" alt="user1">-->
                                        @endif
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Image</label>
                                        <input type="file" name="images[]" class="form-control border border-2 p-2" multiple><br/>
                                        @if ($categories->catimages->isNotEmpty())
                                            @foreach ($categories->catimages as $image)
                                            <a href="{{ route('view-category-image.view',['id' => $categories->id, 'catImageId' => $image->id]) }}">
                                                <!-- PRODUCTION -->
                                                <img src="{{ config('app.url_dev').'/storage/app/public/'.$image->path }}" class="avatar avatar-sm me-3 border-radius-lg" alt="user1">
                                                <!-- LOCAL 
                                                    <img src="{{ config('app.url_dev').'/storage/'.$image->path }}" class="avatar avatar-sm me-3 border-radius-lg" alt="user1">-->
                                            </a>
                                            @endforeach
                                        @else
                                        <a href="{{ route('view-category-image.view',['id' => $categories->id]) }}">
                                            <img src="{{ asset('assets') }}/img/team-2.jpg" class="avatar avatar-sm me-3 border-radius-lg" alt="user1">
                                        </a>
                                        @endif
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label" style="margin-top: 2.5%;"></label>
                                        <select name="status" class="form-control border border-2 p-2 form-select" aria-label="Default select example">
                                            <option value="active" {{ old('status', $categories->status =='active') ? 'selected': '' }}>Active</option>
                                            <option value="inactive" {{ old('status', $categories->status =='inactive') ? 'selected': '' }}>InActive</option>
                                        </select>
                                    </div>

                                </div>
                                <button type="submit" class="btn bg-gradient-dark">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <x-footers.auth></x-footers.auth>
        </div>
    </main>
</x-layout>