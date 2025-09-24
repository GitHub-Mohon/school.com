

@extends('admin.layouts')

@section('form-content')
<div class="content-wrapper">

  <section class="content-header">
  <div class="container-fluid">
  <div class="row mb-2">
  <div class="col-sm-6">
  <h1>Assign To Teacher</h1>
  </div>
  <div class="col-sm-6">
  <ol class="breadcrumb float-sm-right">
  <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Home</a></li>
  <li class="breadcrumb-item active">Assign To Teacher</li>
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
  <h3 class="card-title">Add Assign To Teacher</h3>
  </div>


  <form action="{{route('assign-teacher.store')}}" method="POST">
    @csrf
  <div class="card-body">
    <div class="form-group">
        <select name="class_id" id="class_id" class="form-control" >
            <option disabled selected> Select Class</option>
            @foreach ($classes as $items)
                <option value="{{$items->id}}">{{$items->name}}</option>
            @endforeach
        </select>
        <br>
        <select name="subject_id" id="subject_id" class="form-control" >
            <option disabled selected> Select Subject</option>
            @foreach ($subjects as $items)
                <option value="{{$items->id}}">{{$items->name}}</option>
            @endforeach
        </select>
        <br>
        <select name="teacher_id" class="form-control" >
            <option disabled selected> Select Teacher</option>
            @foreach ($teacher as $items)
                <option value="{{$items->id}}">{{$items->name}}</option>
            @endforeach
        </select>
    </div>
  </div>

  <div class="card-footer">
  <button type="submit" class="btn btn-primary">Add Assign To Teacher</button>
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

<script>
    $('#class_id').change(function(){
        const class_id = $(this).val();
        $.ajax({
            url: "{{route('subjectFind')}}";
            type:"get",
            data:{class_id},
            dataType:'json',
            success:function(response){
                console.log('response',response);
                $.each(response['subjects'],(key,item)=>{
                    $.("#subject_id").append(
                        // <option value="${item.subject_id}" >${item.subject.name} </option>
                        `<option value="${item.id}" >${item.name} </option>`
                    )
                })
                // alert(class_id);
            }
        });

    });
</script>


@endsection


@section('customJs')
    <script>
        $('#class_id').change(function(){
            const class_id = $(this).val();
            // $.ajax({
            //     url: "{{route('subjectFind')}}";
            //     type:"get",
            //     data:(class_id),
            //     dataType:'json',
            //     success:function(response){
            //         // console.log('response',response);
            //         $.each(response['subjects'],(key,item)=>{
            //             $.("#subject_id").append(
            //                 <option value="${item.subject_id}" >${item.subject.name} </option>
            //             )
            //         })
            //     }
            // });
            alert(class_id);
        });
    </script>
@endsection
