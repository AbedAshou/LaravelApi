@extends('master')

@section('title')
الطلاب   
@endsection

@section('content')

          <div class="col-12" >
            <div class="card">
              <div class="card-header">
                <h3 class="card-title" style="text-align: center ; float: none;">بيانات الطلاب   
                    <a href="{{route('students.create')}}" class="btn btn-sm btn-info">اضافة جديد </a>
                </h3>
                 @if(Session::has('success'))
                 <div class="alert alert-success" role="alert">
                  {{   Session::get('success')}}
                  </div>
                 @endif

                 @if(Session::has('error'))
                 <div class="alert alert-error" role="alert">
                  {{   Session::get('error')}}
                  </div>
                 @endif
               
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0" style="height: 300px;">
                @if(@isset($data) and !@empty($data) and count($data)> 0)
                
                <table id="example2" class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>الاسم الطلاب</th>
                      <th> رقم الجوال</th>
                      <th> دولة </th>
                      <th> عنوان </th>
                      <th>صور  </th>
                      <th>ملاحظات  </th>
                      <th> تفعيل </th>
                      <th> الاضافة</th>
                      <th> تحديث</th>
                      <th>التحكم</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($data as $info)
                        <tr>
                          <td>{{$info->name}}</td>
                          <td>{{$info->phones}}</td>
                          <td>{{$info->address}}</td>
                          <td><img style="width: 70px; height: 70px;" src="{{asset('uploads/'.$info->image)}}" ></td>
                          <td>{{$info->nationalID}}</td>
                          <td>{{$info->notes}}</td>
                          <td>@if($info->active==1) مفعل @else معطل @endif</td>
                          <td>{{$info->created_at}}</td>
                          <td>{{$info->updated_at}}</td>
                          <td style="width: 15%">
                            <a href="{{route('students.edit', $info->id)}}" class="button" style="background-color:  #04AA6D ; color: white ;padding: 5px">تعديل</a>
                            <a href="{{route('students.destroy', $info->id)}}" class="button" style="background-color:  #aa0704 ; color: white ;padding: 5px">حذف نهائي</a>
                           
                          </td>
                        </tr>
                    @endforeach
                 
                    
                  </tbody>
                </table>
                @else
                <p style="text-align: center ; color: brown ; margin-top:  30px">عفوا لا يوجد بيانات لعرضها</p>
                @endif
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
   
    
@endsection