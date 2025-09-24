

@extends('student.layouts')

@section('form-content')
<div class="content-wrapper">

  <section class="content-header">
  <div class="container-fluid">
  <div class="row mb-2">
  <div class="col-sm-6">
  <h1>Change Password</h1>
  </div>
  <div class="col-sm-6">
  <ol class="breadcrumb float-sm-right">
  <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
  <li class="breadcrumb-item active">Change Password Form</li>
  </ol>
  </div>
  </div>
  </div>
  </section>

  <section class="content">
  <div class="container-fluid">
  <div class="row">

  <div class="col-md-12">
  <div class="card card-primary">
    @if (session('success'))
    <div class="alert alert-success">
      {{session('success')}}
    </div>

    @endif
    @if (session('errors'))
    <div class="alert alert-danger">
      {{session('errors')}}
    </div>

    @endif
  <div class="card-header">
  <h3 class="card-title">Update Password</h3>
  </div>


  <form action="{{route('student.updatePassword')}}" method="POST">
    @csrf
  <div class="card-body">
   <div class="row">
  <div class="form-group col-md-4">
  <label for="exampleInputAcademic1">Old Password</label>
  <input type="password" name="old_password" class="form-control" id="exampleInputAcademic1" placeholder="Enter old Password">
  {{-- @error('old_password')
  <p class="text-danger">{{$message}}</p>
  @enderror --}}
  </div>
  <div class="form-group col-md-4">
    <label for="exampleInputAcademic1">New Password</label>
    <input type="password" name="new_password" class="form-control" id="exampleInputAcademic1" placeholder="Enter New Password">
  </div>
  <div class="form-group col-md-4">
    <label for="exampleInputAcademic1">Confirm Password</label>
    <input type="password" name="password_confirmation" class="form-control" id="exampleInputAcademic1" placeholder="Enter Confirm Password">
  </div>
   </div>
  </div>

  <div class="card-footer">
  <button type="submit" class="btn btn-primary">Change Password</button>
  </div>
  </form>
  </div>

  </div>

  </div>

  </div>
  </section>

  </div>
@endsection

@section('customJs')


<script src="plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>

<script>
$(function () {
  bsCustomFileInput.init();
});
</script>

@endsection
