@extends('admin.admin-dashboard')
@section('admin')
    <div class="page-content">
        <div class="row profile-body">
            <!-- left wrapper start -->
    
            <!-- left wrapper end -->
            <!-- middle wrapper start -->
            <div class="col-md-8 col-xl-8 middle-wrapper">
                <div class="row">
                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">

                                <h6 class="card-title">Edit Amenities</h6>

                                <form class="forms-sample" method="POST" action="{{ route('update.amenities') }}"
                                    >
                                    @csrf
                                    <div>
                                        <input type="hidden" name="id" value="{{ $item->id }}"/>
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleInputUsername1" class="form-label">Amenities Name</label>
                                        <input type="text"
                                            class="form-control @error('amenities_name') is-invalid @enderror"
                                             autocomplete="off" name="amenities_name" value="{{ $item->amenities_name }}">
                                        @error('amenities_name')
                                            <span class="text-danger"> {{ $message }}</span>
                                        @enderror
                                    </div>
                                    <button type="submit" class="btn btn-primary me-2">Save Changes</button>

                                </form>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!-- middle wrapper end -->
            <!-- right wrapper start -->

            <!-- right wrapper end -->
        </div>

    </div>
    @endsection
