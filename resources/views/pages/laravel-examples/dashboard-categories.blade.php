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
                        <!-- <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                            <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                                <h6 class="text-white mx-3"><strong> Add, Edit, Delete features are not
                                        functional!</strong> This is a<strong> PRO</strong> feature! Click
                                    <strong><a
                                            href="https://www.creative-tim.com/product/material-dashboard-pro-laravel"
                                            target="_blank" class="text-white"><u>here</u> </a></strong>to see
                                    the PRO product!</h6>
                            </div>
                        </div> -->
                        <div class=" me-3 my-3 text-end">
                            <a class="btn bg-gradient-dark mb-0" href="{{ route('add-category') }}"><i
                                    class="material-icons text-sm">add</i>&nbsp;&nbsp;New
                                Category</a>
                        </div>
                        <div class="card-body px-0 pb-2">
                            <div class="table-responsive p-0">
                                <table class="table align-items-center mb-0">
                                    <thead>
                                        <tr>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                ID
                                            </th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                                                PHOTO</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                NAME</th>
                                            <th
                                                class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                                STATUS</th>
                                            <th class="text-secondary opacity-7"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @forelse ($categories as $category)
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <p class="mb-0 text-sm">{{$category->id}}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div>

                                                    @if ($category->catimages->isNotEmpty())
                                                            @foreach ($category->catimages as $image)
                                                            <a href="{{ route('view-category-image.view',['id' => $category->id, 'catImageId' => $image->id]) }}">
                                                                <!-- PRODUCTION -->
                                                                <img src="{{ config('app.url_dev').'/storage/app/public/'.$image->path }}" class="avatar avatar-sm me-3 border-radius-lg" alt="user1">
                                                                 <!-- LOCAL 
                                                                 <img src="{{ config('app.url_dev').'/storage/'.$image->path }}" class="avatar avatar-sm me-3 border-radius-lg" alt="user1">
                                                                 -->
                                                            </a>
                                                            @endforeach
                                                    @else
                                                    <a href="{{ route('view-category-image.view',['id' => $category->id]) }}">
                                                        <img src="{{ asset('assets') }}/img/team-2.jpg" class="avatar avatar-sm me-3 border-radius-lg" alt="user1">
                                                    </a>
                                                    @endif
                                                    </div>

                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column justify-content-center">
                                                    @if(!empty($category->icon))
                                                        <!-- PRODUCTION -->
                                                        <img src="{{ config('app.url_dev').'/storage/app/public/'.$category->icon }}" class="avatar avatar-sm me-3 border-radius-lg" alt="user1">
                                                        <!-- LOCAL 
                                                        <img src="{{ config('app.url_dev').'/storage/'.$category->icon }}" class="avatar avatar-sm me-3 border-radius-lg" alt="user1">
                                                        -->
                                                    @endif
                                                    <a href="{{ route('view-category-image.view',['id' => $category->id]) }}">
                                                        <h6 class="mb-0 text-sm">{{$category->name}}</h6>
                                                    </a>

                                                </div>
                                            </td>
                                            <td>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" {{$category->status=='active' ? "checked": ""}}>
                                                    <label class="form-check-label" for="flexSwitchCheckChecked">{{$category->status}}</label>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <a rel="tooltip" class="btn btn-success btn-link"
                                                    href="{{ route('update-category.view', $category->id) }}" data-original-title=""
                                                    title="">
                                                    <i class="material-icons">edit</i>
                                                    <div class="ripple-container"></div>
                                                </a>
                                                
                                                <a href="{{ route('delete-category.destroy', $category->id) }}" type="button" class="btn btn-danger btn-link"
                                                data-original-title="" title="">
                                                <i class="material-icons">close</i>
                                                <div class="ripple-container"></div></a>
                                            </td>
                                        </tr>
                                        @empty
                                            <li>No categories available.</li>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <x-footers.auth></x-footers.auth>
        </div>
    </main>
</x-layout>
