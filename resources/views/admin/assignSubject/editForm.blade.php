

@extends('admin.layouts')

@section('form-content')
<div class="content-wrapper">

  <section class="content-header">
  <div class="container-fluid">
  <div class="row mb-2">
  <div class="col-sm-6">
  <h1>Update Assign Subject</h1>
  </div>
  <div class="col-sm-6">
  <ol class="breadcrumb float-sm-right">
  <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
  <li class="breadcrumb-item active">Update Assign Subject</li>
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
  <h3 class="card-title">Update Assign Class To Subject</h3>
  </div>


  <form action="{{route('assign-subject.update',$assign_subject->id)}}" method="POST">
    @csrf
  <div class="card-body">

    <div class="row">
    <div class="col-md-12">
        <select name="class_id" class="form-control" >
            <option disabled selected> Select Class</option>
            @foreach ($classes as $items)
                <option value="{{$items->id}}" {{$items->id == $assign_subject->class_id ? "selected" : ''}}>{{$items->name}}</option>
            @endforeach
        </select>
    </div>
    </div>
    <br>
    <div class="row">
    <div class="col-md-12">
        <select name="subject_id" class="form-control" >
            <option disabled selected> Select Class</option>
            @foreach ($subjects as $items)
                <option value="{{$items->id}}" {{$items->id == $assign_subject->subject_id ? "selected" : ''}}>{{$items->name}}</option>
            @endforeach
        </select>
    </div>
    </div>
  </div>

  <div class="card-footer">
  <button type="submit" class="btn btn-primary">Add Assign Subject</button>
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
