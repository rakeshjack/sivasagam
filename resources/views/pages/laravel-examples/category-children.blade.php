<x-layout bodyClass="g-sidenav-show  bg-gray-200">

    <!-- <x-navbars.sidebar activePage="category-management"></x-navbars.sidebar>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    Navbar -->
        <x-navbars.navs.auth titlePage="Child Category"></x-navbars.navs.auth>
        <!-- End Navbar -->
        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-12">
                    <div class="card my-4">
                        <div class=" me-3 my-3 text-end">

                            @if(!$catChildren)
                            <a class="btn bg-gradient-dark mb-0" href="{{ route('add-category-children.add',['catImageId'=>$image->id]) }}"><i
                                class="material-icons text-sm">add</i>&nbsp;&nbsp;
                                Add Child Category
                            </a>
                            @endif

                        </div>
                        <div class="card-body px-0 pb-2" style="margin:2%">
                            <form method='POST' action="{{ route('save-image-children') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Name</label>
                                        <input type="hidden" name="catChildren" value="{{$catChildren ? $catChildren->id:0}}">
                                        
                                        <input type="hidden" name="catImageId" value="{{$image ? $image->id : null}}">
                                        <input type="text" name="name" class="form-control border border-2 p-2" value='{{ old('name', $catChildren? $catChildren?->name:"") }}'>
                                        @error('name')
                                            <p class='text-danger inputerror'>{{ $message }} </p>
                                         @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Description</label>
                                        <input type="text" name="description" class="form-control border border-2 p-2" value='{{ old('description', $catChildren?$catChildren?->description:"") }}'>
                                        @error('description')
                                            <p class='text-danger inputerror'>{{ $message }} </p>
                                         @enderror
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Address</label>
                                        <input type="text" name="address" class="form-control border border-2 p-2" value='{{ old('address', $catChildren?$catChildren?->address:"") }}'>
                                        @error('address')
                                            <p class='text-danger inputerror'>{{ $message }} </p>
                                         @enderror
                                    </div>
                                
                                    <div class="mb-3 col-md-6">
                                        <label class="form-label">Image</label>
                                        <input type="file" name="images" class="form-control border border-2 p-2"><br/>
                                        <a href="{{ route('view-category-image.view',['id' => $category->id, 'catImageId' => $image?->id]) }}">
                                            @if($catChildren && $catChildren->path != NULL)
                                            <!-- PRODUCTION -->
                                            <!-- <img src="{{ config('app.url_dev').'/storage/app/public/'.$catChildren->path }}" class="avatar avatar-sm me-3 border-radius-lg" alt="Children image"> -->
                                             <!-- LOCAL -->
                                            <img src="{{ config('app.url_dev').'/storage/'.$catChildren->path }}" class="avatar avatar-sm me-3 border-radius-lg" alt="Children image">
                                            @endif
                                        </a>
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <label class="form-label"></label>
                                        <select name="status" class="form-control border border-2 p-2 form-select" aria-label="Default select example">
                                            <option value="active" {{ old('status', $catChildren? $catChildren?->status =='active' ? 'selected': '' :"") }}>Active</option>
                                            <option value="inactive" {{ old('status', $catChildren? $catChildren?->status =='inactive' ? 'selected': '' :"") }}>InActive</option>
                                        </select>
                                    </div>
                                </div><br/>
                                <button type="submit" class="btn bg-gradient-dark">
                                    {{(!$catChildren)? 'Submit' :'Update Child Category' }}
                                </button>
                            </form>
                        </div>
                        <div class="card-body px-0 pb-2" style="margin:2%">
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
                                            <th class="text-secondary opacity-7">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($image->catChildren as $child)
                                        <tr>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        <p class="mb-0 text-sm">{{$child->id}}</p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex px-2 py-1">
                                                    <div class="d-flex flex-column justify-content-center">
                                                        @if ($child->path != NULL)
                                                        <!-- PRODUCTION
                                                        <img src="{{ config('app.url_dev').'/storage/app/public/'.$child->path }}" class="avatar avatar-sm me-3 border-radius-lg" alt="user1"> -->
                                                        <!-- LOCAL -->
                                                        <img src="{{ config('app.url_dev').'/storage/'.$child->path }}" class="avatar avatar-sm me-3 border-radius-lg" alt="user1">
                                                        @else
                                                        <img src="{{ asset('assets') }}/img/team-2.jpg"
                                                        class="avatar avatar-sm me-3 border-radius-lg" alt="user1">
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                             <td>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <h6 class="mb-0 text-sm">{{$child->name}}</h6>

                                                </div>
                                            </td>
                                             <td>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" {{$child->status=='active' ? "checked": ""}}>
                                                    <label class="form-check-label" for="flexSwitchCheckChecked">{{$child->status}}</label>
                                                </div>
                                            </td>
                                            <td class="align-middle">
                                                <a rel="tooltip" class="btn btn-success btn-link"
                                                    href="{{ route('add-category-children.add',['catImageId'=>$image->id,'catChildId' => $child ? $child->id:null]) }}" data-original-title=""
                                                    title="">
                                                    <i class="material-icons">edit</i>
                                                    <div class="ripple-container"></div>
                                                </a>
                                                
                                                <a href="{{ route('delete-category-children.delete',['catImageId' => $image->id, 'catChildId' =>$child? $child->id:null]) }}" type="button" class="btn btn-danger btn-link"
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
            <x-footers.auth></x-footers.auth>
        </div>
    </main>
</x-layout>