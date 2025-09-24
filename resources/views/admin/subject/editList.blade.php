

@extends('admin.layouts')

@section('form-content')
<div class="content-wrapper">

  <section class="content-header">
  <div class="container-fluid">
  <div class="row mb-2">
  <div class="col-sm-6">
  <h1>Update Subject Management</h1>
  </div>
  <div class="col-sm-6">
  <ol class="breadcrumb float-sm-right">
  <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
  <li class="breadcrumb-item active">Update Subject Management</li>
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
  <h3 class="card-title">Update Subject</h3>
  </div>


  <form action="{{route('subject.update',$subject->id)}}" method="POST">
    @csrf
  <div class="card-body">
  <div class="form-group">
  <label for="exampleInputAcademic1">Subject Name</label>
  <input type="text" name="name" class="form-control" id="exampleInputAcademic1" placeholder="Write Your Message" value="{{$subject->name}}">
  @error('name')
  <p class="text-danger">{{$message}}</p>
  @enderror
  </div>
  <div class="form-group">
    <label for="exampleInputAcademic1">Subject Type</label>
    <select name="type" id="" class="form-control">
        <option value="" disabled selected> Select List</option>
        <option value="practical" {{$subject->type == "practical" ? "selected" : ''}}>Practical</option>
        <option value="theory"  {{$subject->type == "theory" ? "selected" : ''}}>Theory</option>
    </select>
    @error('type')
    <p class="text-danger">{{$message}}</p>
    @enderror
  </div>
  </div>

  <div class="card-footer">
  <button type="submit" class="btn btn-primary">Update Subject</button>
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
