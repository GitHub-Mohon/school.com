

@extends('admin.layouts')

@section('form-content')
<div class="content-wrapper">

  <section class="content-header">
  <div class="container-fluid">
  <div class="row mb-2">
  <div class="col-sm-6">
  <h1>Update Teacher</h1>
  </div>
  <div class="col-sm-6">
  <ol class="breadcrumb float-sm-right">
  <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
  <li class="breadcrumb-item active">Update Teacher</li>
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
  <div class="card-header">
  <h3 class="card-title">Update Teacher</h3>
  </div>


  <form action="{{route('teacher.update',$teacher->id)}}" method="POST">
    @csrf
  <div class="card-body">
    <div class="row">

  <div class="form-group col-md-4" >
  <label for="exampleInputAcademic1"> Teacher Name</label>
  <input type="text" name="name" class="form-control" id="exampleInputAcademic1" placeholder="Enter Teacher Name " value="{{old('name', $teacher->name)}}">
  @error('name')
   <p class="text-danger">{{ $message }}</p>
   @enderror
  </div>
  <div class="form-group col-md-4" >
  <label for="exampleInputAcademic1">Father's Name</label>
  <input type="text" name="father_name" class="form-control" id="exampleInputAcademic1" placeholder="Enter Teacher Father Name "  value="{{old('father_name', $teacher->father_name)}}">
  @error('father_name')
   <p class="text-danger">{{ $message }}</p>
   @enderror
  </div>
  <div class="form-group col-md-4" >
  <label for="exampleInputAcademic1">Mother's Name</label>
  <input type="text" name="mother_name" class="form-control" id="exampleInputAcademic1" placeholder="Enter Teacher Mother Name " value="{{old('mother_name', $teacher->mother_name)}}">
  @error('mother_name')
   <p class="text-danger">{{ $message }}</p>
   @enderror
  </div>
  <div class="form-group col-md-4" >
  <label for="exampleInputAcademic1">Phone Number</label>
  <input type="text" name="phone_number" class="form-control" id="exampleInputAcademic1" placeholder="Enter Phone Number"  value="{{old('phone_number', $teacher->phone_number)}}">
  @error('phone_number')
   <p class="text-danger">{{ $message }}</p>
   @enderror
  </div>
  <div class="form-group col-md-4" >
    <label for="exampleInputAcademic1">Date of Birth</label>
    <input type="date" name="dob" class="form-control" id="exampleInputAcademic1" placeholder="Enter Date of Birth "  value="{{old('dob', $teacher->dob)}}">
    @error('dob')
     <p class="text-danger">{{ $message }}</p>
     @enderror
    </div>
  <div class="form-group col-md-4" >

    </div>

   <div class="form-group col-md-4" >
    <label for="exampleInputAcademic1">Email Address</label>
    <input type="email" name="email" class="form-control" id="exampleInputAcademic1" placeholder="Enter Email Address"  value="{{old('email', $teacher->email)}}">
    @error('email')
     <p class="text-danger">{{ $message }}</p>
     @enderror
    </div>
  </div>
  </div>

  <div class="card-footer">
  <button type="submit" class="btn btn-primary">Save Change</button>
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
