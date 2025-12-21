<!DOCTYPE html>
<html>
  <head> 
    @include('admin.css')
     <style type="text/css">

    .table_deg{
        border: 2px solid white;
        margin: auto;
        width: 100%;
        text-align: center;
        margin-top: 40px
    }
    .th_deg{
        background-color: skyblue;
        padding: 8px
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
      <!-- Sidebar Navigation end-->
      
      


      <div class="page-content">
        <div class="page-header">
          <div class="container-fluid">


            
            <table class="table_deg">
                <tr>
                    <th class="th_deg">Room_id</th>
                    <th class="th_deg">Customer name</th>
                    <th class="th_deg">Email</th>
                    <th class="th_deg">Phone</th>
                    <th class="th_deg">Arrival Date</th>
                    <th class="th_deg">Leaving Date</th>
                    <th class="th_deg">Status</th>
                    <th class="th_deg">Room Title</th>
                    <th class="th_deg">Price</th>
                    <th class="th_deg">Image</th>
                    <th class="th_deg">Delete</th>
                    <th class="th_deg">Status Update</th>
                    
                </tr>

                @foreach ($data as $datas)
                    
                
                    
                <tr>
                <td>{{ $datas->room_id }}</td>
                <td>{{ $datas->name }}</td>
                <td>{{ $datas->email }}</td>
                <td>{{ $datas->phone }}</td>
                <td>{{ $datas->start_date }}</td>
                <td>{{ $datas->end_date }}</td>
                <td>
                  @if ($datas->status == 'approve')

                  <span style="color: skyblue;">Approved</span>
                    
                  @endif
                  
                  @if ($datas->status == 'rejected')

                  <span style="color: red;">Rejected</span>
                    
                  @endif
                  @if ($datas->status == 'waiting')

                  <span style="color: yellow;">Waiting</span>
                    
                  @endif
                  
                </td>
                <td>{{ $datas->room->room_title ?? '_' }}</td>
                <td>{{ $datas->room->price ?? '_' }}</td>
                <td><img style="width:200 !important" src="/storage/{{ $datas->room->image ?? '_'  }}" alt=""></td>
                <td>
                  <a onclick="return confirm('Are you sure to delete this')" class="btn btn-danger" href="{{ url('delete_booking',$datas->id) }}">Delete</a>
                </td>

                <td>
                  <span style="padding-bottom:10px;">
                  <a class="btn btn-success" href="{{ url('approve_book',$datas->id) }}">Approve</a>
                  </span>
                  <a class="btn btn-warning" href="{{ url('reject_book',$datas->id) }}">Rejected</a>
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