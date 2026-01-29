<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use DB;

class ProductController extends Controller
{

    public function __construct()
    {
        dd("est");
    }

    public function index()
    {

        // $datas = Product::all();

        $datas = DB::table('products')->orderBy('price', 'asc')->get();

        // $datas = DB::table('products')->limit(3)->get();
        // $datas =  DB::table('products')->take(3)->get();

        // $datas = DB::table('products')->paginate(2);

        $datas =  DB::select("SELECT * FROM products WHERE price > ?", [20]);
        

        
        return view('product.list',compact('datas'));

    }

    public function indexpage()
    {
        $products = Product::all();
        return view('product.index', compact('products'));
    }


    public function create()
    {
        return view('product.store');
    }

    public function store(Request $request)
    {
      $request->validate([

        'name' => 'required|max:250',
        'price'=> 'required'

      ]);

      Product::create([
        'name' => $request->input('name'),
        'price' => $request->input('price'),
        'description' => $request->input('description')
      ]);

      DB::table('products')->insert([
          'name' => $request->input('name'),
        'price' => $request->input('price'),
        'description' => $request->input('description')
      ]);

      DB::insert("INSERT INTO products (name, price) VALUES (?, ?)", ['TV', 40000]);


      return redirect('list');

      
    }

    public function edit($id)
    {
        // $data = Product::where('id',$id)->first();

        $data = DB::table('products')->where('id',$id)->first();


        return view('product.edit',compact('data'));


    }

    public function update(Request $request)
    {
         $request->validate([

        'name' => 'required|max:250',
        'price'=> 'required'

      ]);

      // dd()


      Product::update([
        'name' => $request->input('name'),
        'price' => $request->input('price'),
        'description' => $request->input('description')
      ]);


      DB::table('products')
        ->where('id', $request->input('id'))
        ->update([
             'name' => $request->input('name'),
        'price' => $request->input('price'),
        'description' => $request->input('description')
        
        ]);

        DB::update("UPDATE products SET price = ? WHERE id = ?", [50000, 1]);



      return redirect('list');
    }

    public function delete($id)
    {

        // Product::where('id',$id)->delete();

        DB::table('products')->where('id',$id)->delete();


        return redirect('list');

    }

      // CSV IMPORT
    public function import(Request $request)
    {
        // Validation
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt'
        ]);

        $file = $request->file('csv_file');

        // Open CSV file
        $handle = fopen($file->getRealPath(), 'r');

        // Skip header row
        fgetcsv($handle);

        // Read CSV rows
        while (($row = fgetcsv($handle)) !== false) {
            // Skip empty rows
            if (!$row[0] || !$row[1]) {
                continue;
            }

            Product::create([
                'name'  => $row[0],
                'price' => $row[1],
            ]);
        }

        fclose($handle);

        return redirect()->back()->with('success', 'CSV Imported Successfully');
    }

    // CSV EXPORT
    public function export()
    {
        $products = Product::all();

        $fileName = 'products.csv';

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
        ];

        $callback = function () use ($products) {
            $file = fopen('php://output', 'w');

            // CSV header
            fputcsv($file, ['Name', 'Price']);

            foreach ($products as $product) {
                fputcsv($file, [
                    $product->name,
                    $product->price
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    } 

    public function indexi()
    {
        $feeds = RssFeed::latest()->take(10)->get();
        return view('rss.index', compact('feeds'));
    }

    // Fetch RSS from external source
    public function fetch()
    {
        // Example RSS Feed (you can change this)
        $rssUrl = 'https://feeds.bbci.co.uk/news/rss.xml';

        // Load RSS XML
        $rss = simplexml_load_file($rssUrl);

        // Loop through RSS items
        foreach ($rss->channel->item as $item) {

            // Prevent duplicate entries using link
            RssFeed::create(
                ['link' => (string) $item->link],
                [
                    'title'        => (string) $item->title,
                    'description'  => strip_tags((string) $item->description),
                    'published_at' => isset($item->pubDate)
                        ? Carbon::parse($item->pubDate)
                        : null
                ]
            );
        }

        return redirect('/rss')->with('success', 'RSS Feed Fetched Successfully');
    }
    
}
