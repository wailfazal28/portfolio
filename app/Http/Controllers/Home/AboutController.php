<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\About;
use Intervention\Image\ImageManager; // if using Intervention
use Intervention\Image\Drivers\Gd\Driver;
use Carbon\Carbon;
use App\Models\MultiImage;

class AboutController extends Controller
{
    public function AboutPage(){
        $aboutpage = optional(About::find(1));
        return view('admin.about_page.about_page_all', compact('aboutpage'));
    } // end method

    public function UpdateAbout(Request $request){
        $about_id = $request->id;

       if ($request->file('about_image')) {
         $manager = new ImageManager(new Driver());
         $name_gen = hexdec(uniqid()).'.'.$request->file('about_image')->getClientOriginalExtension();
         $img = $manager->read($request->file('about_image'));
         $img = $img->resize(523,605);

         $img-> toJpeg(80)->save(base_path('public/upload/home_about/'.$name_gen));
         $save_url = 'upload/home_about/'.$name_gen;
    //    }   



    //     if($request->file('home_slide')) {
    //         $image = $request->file('home_slide');
    //         $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension(); // Generates Unique id for image.
    //         Image::make($image)->resize(636,852)->save('upload/home_slide/'.$name_gen); 
    //         $save_url = 'upload/home_slide/'.$name_gen;

            About::findOrFail($about_id)->update([
                'title' => $request->title,
                'short_title' => $request->short_title,
                'short_description' => $request->short_description,
                'long_description' => $request->long_description,
                'about_image' => $save_url,
            ]);

            $notification = array(
                'message' => 'About Page Updated with Image Successfully', 
                'alert-type' => 'success'
            );
    
            return redirect()->back()->with($notification);
        } else{
            About::findOrFail($about_id)->update([
                'title' => $request->title,
                'short_title' => $request->short_title,
                'short_description' => $request->short_description,
                'long_description' => $request->long_description,
            ]);

            $notification = array(
                'message' => 'About Page Updated without Image Successfully', 
                'alert-type' => 'success'
            );
    
            return redirect()->back()->with($notification);
        } //end else
        
    } // end method


    public function HomeAbout(){
        $aboutpage = optional(About::find(1));
        return view('frontend/about_page', compact('aboutpage'));
    }// end method


    public function AboutMultiImage(){
        return view('admin.about_page.multimage');
    }// end method

    public function StoreMultiImage(Request $request){
        $images = $request->file('multi_image');
        $manager = new ImageManager(new Driver());
        foreach($images as $multi_image){
         $name_gen = hexdec(uniqid()).'.'.($multi_image)->getClientOriginalExtension();
         $img = $manager->read($multi_image);
         $img = $img->resize(220,220);

         $img->toJpeg(80)->save(public_path('upload/multi/'.$name_gen));
         $save_url = 'upload/multi/'.$name_gen; 
         
         
          MultiImage::insert([

                'multi_image' => $save_url,
                'created_at' => Carbon::now(),
            ]);

        }    
            $notification = array(
                'message' => 'Multi Image Inserted Successfully', 
                'alert-type' => 'success'
            );
    
        

     return redirect()->route('all.multi.image')->with($notification);

    }// end method


    public function AllMultiImage(){
        $allMultiImage = MultiImage::all();
        return view('admin.about_page.all_multiimage',compact('allMultiImage'));
    }

    public function EditMultiImage($id){
        $multiImage = MultiImage::findOrfail($id);
        return view('admin.about_page.edit_multi_image', compact('multiImage'));
    } // end method



    public function UpdateMultiImage(Request $request){

    $multi_image_id = $request->id;

         if ($request->file('multi_image')) {
         $manager = new ImageManager(new Driver());
         $name_gen = hexdec(uniqid()).'.'.$request->file('multi_image')->getClientOriginalExtension();
         $img = $manager->read($request->file('multi_image'));
         $img = $img->resize(220,220);

         $img-> toJpeg(80)->save(base_path('public/upload/multi/'.$name_gen));
         $save_url = 'upload/multi/'.$name_gen;


            MultiImage::findOrFail($multi_image_id)->update([
                'multi_image' => $save_url,
            ]);

            $notification = array(
                'message' => 'Image Updated Successfully', 
                'alert-type' => 'success'
            );
    
            return redirect()->route('all.multi.image')->with($notification);
        }
    } // end method



    public function DeleteMultiImage($id){
        $multi = MultiImage::findOrfail($id);
        $img = $multi->multi_image;
        unlink($img);

        MultiImage::findOrfail($id)->delete();

         $notification = array(
                'message' => 'Image Deleted Successfully', 
                'alert-type' => 'success'
            );
    
            return redirect()->back()->with($notification);

    }

}
