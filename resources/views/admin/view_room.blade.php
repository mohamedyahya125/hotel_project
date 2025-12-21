<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')

    <style type="text/css">

    .table_deg{
        border: 2px solid white;
        margin: auto;
        width: 80%;
        text-align: center;
        margin-top: 40px
    }
    .th_deg{
        background-color: skyblue;
        padding: 15px
    }
    tr{
        border: 3px solid white;
    }
    td{
        padding: 10px
    }

    </style>
  </head>
  <body>
     @include('admin.header')
     @include('admin.sidebar')
      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">


            <table class="table_deg">
                <tr>
                    <th class="th_deg">room_title</th>
                    <th class="th_deg">image</th>
                    <th class="th_deg">description</th>
                    <th class="th_deg">price</th>
                    <th class="th_deg">wifi</th>
                    <th class="th_deg">room_type</th>
                    <th class="th_deg">delete</th>
                    <th class="th_deg">ubdate</th>
                </tr>

                @foreach ($data as $datas)
                    
                <tr>
                <td>{{ $datas->room_title }}</td>
                <td>
                    <img src="{{ asset('storage/' . $datas->image) }}" width="100">

                </td>
                <td>{!! Str::limit($datas->description,150) !!}</td>
                <td>{{ $datas->price }}$</td>
                <td>{{ $datas->wifi }}</td>
                <td>{{ $datas->room_type }}</td>
                <td>
                    <a onclick="return confirm ('Are you sure to delete this')" class="btn btn-danger" href="{{ url('room_delete',$datas->id) }}">delete</a>
                </td>
                <td>
                    <a  class="btn btn-warning" href="{{ url('room_update',$datas->id) }}">ubdate</a>
                </td>
                
                </tr>
                @endforeach
            </table>


     </div>
      </div>
         </div>
      
      
        @include('admin.footer')

  </body>
</html>