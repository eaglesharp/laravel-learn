<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function jbenquiryform(Request $request)
    {

        // dd($request);
        
        // $request->validate([
        //     'firstname' => 'required',
        //     'lastname' => 'required',
        //     'photo' => 'required',

        // ]); 



        Enquiry::create([
          'firstname' => $request->input('firstname'),
          'lastname' => $request->input('lastname'),
          'photo' => $request->input('photo'),
          'editor' => $request->input('editor')
        ]);





       



        if ($request->website != null) {
            return "Spam detected!";
        }


        dd('no spam detected');


       


        //1st method
        // $path = $request->file('photo')->store('uploads');

        //custom name method

        // $file = $request->file('photo');
        // $filename = time().".".$file->extension();
        // $myfilename = "jbimage";
        // $filename = $myfilename.".".".".time().".".$file->extension();
        // $file->storeAs('uploads', $filename);

        //Mutiple file store
        foreach ($request->file('photo') as $photo) {
            $filename = time().".".$photo->extension();
            $myfilename = "jbimagemulti";
            $filename = $myfilename.".".".".time().".".$photo->extension();
            $photo->storeAs('uploads', $filename);
        }

        dd("all files are store go and check folder");

        
        $firstname = $request->input('firstname');
        $lastname = $request->input('lastname');
        
        
        return $firstname;

        //store db

    }


    public function search(Request $request)
    {

        // $q = $request->query('query');

          $q = strtolower($request->query('query'));

            // Static dataset
            $data = ["python","html","php"];

            // Filter array based on search text
            $result = array_filter($data, function($item) use ($q) {
                return strpos(strtolower($item), $q) !== false;
            });

            // Return values as array (reindex keys)
            return array_values($result);



        return Product::where('name', 'LIKE', "%$q%")
                    ->pluck('name');


    }

    public function crop(Request $request)
    {
         $path = $request->file('cropped');

         dd($path);

         
        //  ->store('cropped', 'public')

    return ['path' => "/storage/$path"];

    }


    // AJAX search handler
public function ajaxProducts(Request $request)
{
    $search = $request->search;

    // If search empty → return empty array
    if (!$search) {
        return response()->json([]);
    }

    // Search products
    $products = Product::where('name', 'like', "%{$search}%")
                        ->orderBy('price', 'asc')
                        ->get();

    return response()->json($products);
}

}
