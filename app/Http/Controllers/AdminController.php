<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Notification;

use Illuminate\Support\Facades\Auth;
use App\Models\Room;
use App\Models\Booking;
use App\Models\Gallary;
use App\Models\Contact;
use App\Notifications\SendEmailNotification;

class AdminController extends Controller
{
    public function index(){
        if(Auth::id()){
            $usertype = Auth()->user()->usertype;
            if($usertype == 'user'){
                $room = Room::all();
                $gallary = Gallary::all();
                return view('home.index' ,compact('room','gallary'));
            }
            if($usertype == 'admin'){
                return view('admin.index');
            }
            else
            {
                return redirect()->back();
            }
        }
    }
    public function home(){
        $room = Room::all();
        $gallary = Gallary::all();
        return view('home.index',compact('room','gallary'));
    }

    public function create_room(){
        return view('admin.create_room');
    }
   public function add_room(Request $request)
    {
    
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'nullable|numeric',
        'wifi' => 'required|in:yes,no',
        'type' => 'nullable|string|max:100',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    
    $path = null;
    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs('rooms', $filename, 'public');
    }

    
    Room::create([
        'room_title' => $validated['title'],
        'description' => $validated['description'] ?? null,
        'price' => $validated['price'] ?? null,
        'wifi' => $validated['wifi'],
        'room_type' => $validated['type'] ?? null,
        'image' => $path,
    ]);

    
    return redirect()->back()->with('success','Room created successfully');
    }

    public function view_room(){

        $data = Room::all();
        return view('admin.view_room',compact('data'));
    }

    public function room_delete($id){
        $data = Room::find($id);
        $data->delete();
        return redirect()->back();
    }

   public function room_update($id)
{
    $data = Room::findOrFail($id);
    return view('admin.room_update', compact('data'));
}

public function edit_room(Request $request, $id)
{
    // 1. Validate
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'nullable|numeric',
        'wifi' => 'required|in:yes,no',
        'type' => 'nullable|string|max:100',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // 2. Get room
    $data = Room::findOrFail($id);

    // 3. Update basic fields
    $data->room_title = $validated['title'];
    $data->description = $validated['description'] ?? $data->description;
    $data->price = $validated['price'] ?? $data->price;
    $data->wifi = $validated['wifi'];
    $data->room_type = $validated['type'] ?? $data->room_type;

    // 4. Handle new image
    if ($request->hasFile('image')) {
        // حذف الصورة القديمة إن وجدت
        if ($data->image && file_exists(public_path('storage/' . $data->image))) {
            unlink(public_path('storage/' . $data->image));
        }

        // رفع الجديدة
        $file = $request->file('image');
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('rooms', $filename, 'public');
        $data->image = $path;
    }

    // 5. Save
    $data->save();

    return redirect()->back()->with('success', 'Room updated successfully');

    
}

    public function bookings(){
        $data = Booking::all();
        return view('admin.bookings',compact('data'));
    }

    public function delete_booking($id){
        $data = Booking::find($id);
        $data->delete();
        return redirect()->back();
    }

    public function approve_book($id){
        $booking = Booking::find($id);
        $booking->status='approve';
        $booking->save();
        return redirect()->back();
    }
    public function reject_book($id){
        $booking = Booking::find($id);
        $booking->status='rejected';
        $booking->save();
        return redirect()->back();
    }

    public function view_gallary()
    {
        $gallary = Gallary::all();
    return view('admin.gallary',compact('gallary'));
    }

    public function upload_gallary(Request $request){
        $data = new Gallary;
        $image = $request->image;

        if($image){
            $imagename=time().'.'.$image->getClientOriginalExtension();
            $request->image->move('gallary',$imagename);
            $data->image = $imagename;
            $data->save();
            return redirect()->back();
        }
    }
    public function delete_gallary($id){
        $data = Gallary::find($id);
        $data->delete();
        return redirect()->back();
    }

    public function all_messages(){
        $data = Contact::all();
        return view('admin.all_messages',compact('data'));
    }

    public function send_mail($id){
        $data = Contact::find($id);
        
        return view('admin.send_mail',compact('data'));
    }

    public function mail(Request $request, $id){
        $data = Contact::find($id);

        $details = [
            'greeting' => $request->greeting ,
            'body' => $request->body ,
            'action_text' => $request->action_text ,
            'action_url' => $request->action_url ,
            'endline' => $request->endline ,
        ];
        Notification::send($data,new SendEmailNotification($details));

        return redirect()->back();
    }


}
