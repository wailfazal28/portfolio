<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Portfolio;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Carbon;

class PortfolioController extends Controller
{
    public function AllPortfolio(){
        $portfolio = Portfolio::latest()->get();
        return view('admin.portfolio.portfolio_all', compact('portfolio'));
    } // end method

        public function AddPortfolio(){
        return view('admin.portfolio.portfolio_add');
    } // end method

    public function StorePortfolio(Request $request){
        $request->validate([
            'portfolio_name' => 'required',
            'portfolio_title' => 'required',
            'portfolio_image' => 'required',
        ],
        [
            'portfolio_name.required' => 'Portfolio Name is required',
            'portfolio_title.required' => 'Portfolio Title is required',
            // 'portfolio_image.required' => 'Portfolio Image is requierd',
        ]);

         $manager = new ImageManager(new Driver());
         $name_gen = hexdec(uniqid()).'.'.$request->file('portfolio_image')->getClientOriginalExtension();
         $img = $manager->read($request->file('portfolio_image'));
         $img = $img->resize(1020,519);

         $img-> toJpeg(80)->save(base_path('public/upload/portfolio/'.$name_gen));
         $save_url = 'upload/portfolio/'.$name_gen;
  
        Portfolio::insert([
            'portfolio_name' => $request->portfolio_name,
            'portfolio_title' => $request->portfolio_title,
            'portfolio_description' => $request->portfolio_description,
            'portfolio_image' => $save_url,
            'created_at' => Carbon::now(),
        ]);

        $notification = array(
            'message' => 'Portfolio Inserted with Image Successfully', 
            'alert-type' => 'success'
        );

        return redirect()->route('all.portfolio')->with($notification);



    } // end method

    public function EditPortfolio($id){
        $portfolio = Portfolio::findOrfail($id);
        return view('admin.portfolio.portfolio_edit', compact('portfolio'));
    } // end method


    public function UpdatePortfolio(Request $request){
        $portfolio_id = $request->id;

       if ($request->file('portfolio_image')) {
         $manager = new ImageManager(new Driver());
         $name_gen = hexdec(uniqid()).'.'.$request->file('portfolio_image')->getClientOriginalExtension();
         $img = $manager->read($request->file('portfolio_image'));
          $img = $img->resize(1020,519);

         $img-> toJpeg(80)->save(base_path('public/upload/portfolio/'.$name_gen));
         $save_url = 'upload/portfolio/'.$name_gen;
    

            Portfolio::findOrFail($portfolio_id)->update([
                'portfolio_name' => $request->portfolio_name,
                'portfolio_title' => $request->portfolio_title,
                'portfolio_description' => $request->portfolio_description,
                'portfolio_image' => $save_url,
            ]);

            $notification = array(
                'message' => 'Portfolio Updated with Image Successfully', 
                'alert-type' => 'success'
            );
    
            return redirect()->route('all.portfolio')->with($notification);
        } else{
            Portfolio::findOrFail($slide_id)->update([
                'portfolio_name' => $request->portfolio_name,
                'portfolio_title' => $request->portfolio_title,
                'portfolio_description' => $request->portfolio_description,
                
            ]);

            $notification = array(
                'message' => 'Portfolio Updated without Image Successfully', 
                'alert-type' => 'success'
            );
    
            return redirect()->route('all.portfolio')->with($notification);
        } //end else
    }

    
       public function DeletePortfolio($id){

        $portfolio = Portfolio::findOrfail($id);
        $img = $portfolio->portfolio_image;
        unlink($img);

        Portfolio::findOrfail($id)->delete();

         $notification = array(
                'message' => 'Portfolio Deleted Successfully', 
                'alert-type' => 'success'
            );
    
            return redirect()->back()->with($notification);

    } // end method


     public function PortfolioDetails($id){

        $portfolio = Portfolio::findOrFail($id);
        return view('frontend.portfolio_details',compact('portfolio'));
     }// End Method 

}
