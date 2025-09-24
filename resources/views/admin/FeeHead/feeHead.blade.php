

@extends('admin.layouts')

@section('form-content')
<div class="content-wrapper">

  <section class="content-header">
  <div class="container-fluid">
  <div class="row mb-2">
  <div class="col-sm-6">
  <h1>Fee Head Form</h1>
  </div>
  <div class="col-sm-6">
  <ol class="breadcrumb float-sm-right">
  <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
  <li class="breadcrumb-item active">Fee Head Form</li>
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
  <h3 class="card-title">Add Fee Head</h3>
  </div>
  
  
  <form action="{{route('fee-head.store')}}" method="POST">
    @csrf
  <div class="card-body">
  <div class="form-group">
  <label for="exampleInputClass1">Fee Head</label>
  <input type="text" name="name" class="form-control" id="exampleInputClass1" placeholder="Enter Fee Head">
  @error('name')
  <p class="text-danger">{{$message}}</p>
  @enderror
  </div>
  </div>
  
  <div class="card-footer">
  <button type="submit" class="btn btn-primary">Add Fee Head</button>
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