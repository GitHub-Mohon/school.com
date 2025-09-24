

@extends('admin.layouts')

@section('form-content')
<div class="content-wrapper">

  <section class="content-header">
  <div class="container-fluid">
  <div class="row mb-2">
  <div class="col-sm-6">
  <h1>Create Timetable</h1>
  </div>
  <div class="col-sm-6">
  <ol class="breadcrumb float-sm-right">
  <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
  <li class="breadcrumb-item active">Timetable</li>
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
  <h3 class="card-title">Add Timetable</h3>
  </div>


  <form action="{{route('timetable.store')}}" method="POST">
    @csrf
  <div class="card-body">

    <div class="form-group">
        <select name="class_id" class="form-control" >
        <option disabled selected> Select Class</option>
        @foreach ($classes as $items)
            <option value="{{$items->id}}">{{$items->name}}</option>
        @endforeach
        </select>
    </div>
    <div class="form-group">
        <select name="subject_id" class="form-control" >
        <option disabled selected> Select subject</option>
        @foreach ($subjects as $items)
            <option value="{{$items->id}}">{{$items->name}}</option>
        @endforeach
        </select>
    </div>

    {{-- <div class="form-group">
    @foreach ($subjects as $items)
    <div class="row">
    <div class="col-md-4">
    <div class="form-check">
        <input type="checkbox" id="subject-{{$items->id}}" name="subject_id[]" value="{{$items->id}}">
        <label for="subject-{{$items->id}}">{{$items->name}}</label>
    </div>
    </div>
    </div>
    @endforeach
    </div> --}}
    <table class="table">
        <thead>
            <tr>
                <th>Day</th>
                <th>Start Time</th>
                <th>End Time</th>
                <th>Room Number</th>
            </tr>
        </thead>
        <tbody>
            @php
            $i=1;
            @endphp
            @foreach ($days as $day)
            <tr>
                <td>{{$day->name}}</td>
                <input type="hidden" name="timetable[{{$i}}][day_id]" value="{{$day->id}}">
                <td><input type="time" name="timetable[{{$i}}][start_time]"></td>
                <td><input type="time" name="timetable[{{$i}}][end_time]"></td>
                <td><input type="number" name="timetable[{{$i}}][room_no]" placeholder=" Room Number"></td>
            @php
            $i++;
            @endphp
            </tr>
            @endforeach

        </tbody>
    </table>
  </div>

  <div class="card-footer">
  <button type="submit" class="btn btn-primary">Add Timetable</button>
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
