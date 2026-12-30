<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ItemCategory;
use App\Models\MasterItem;
use Barryvdh\DomPDF\Facade\Pdf;

class CategoryController extends Controller
{
    //

    public function index() {
        $categories = ItemCategory::all();
        return view('categories.index.index', compact('categories'));     
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;

        $data_search = ItemCategory::query();

        if (!empty($kode)) $data_search = $data_search->where('category_code', $kode);
        if (!empty($nama)) $data_search = $data_search->where('name', 'LIKE', '%' . $nama . '%');

        $data_search = $data_search->select('id','category_code as kode', 'name as nama')->orderBy('id')->get();


        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function viewDetail($id) {
        $category = ItemCategory::find($id);
        $items= MasterItem::where('category_id', $id)->get();
        return view('categories.single.index', compact('category','items'));
    }
    
    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = ItemCategory::find($id);
        }

        $category = ItemCategory::all();
        $data['item'] = $item;
        $data['method'] = $method;
        $data['category'] = $category;
        $data['items'] = ItemCategory::with('items')->where('id', $id)->first();
        dd($data['items']);
        return view('categories.form.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        if ($method == 'new') {
            $data_item = new ItemCategory();
            $kode = ItemCategory::count('id');
            $kode = $kode + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
            sleep(3);
        } else {
            $data_item = ItemCategory::find($id);
            $kode = $data_item->category_code;
        }

        $data_item->name = $request->name;
        $data_item->category_code = $kode;
        $data_item->save();

        return redirect('categories');
    }

    public function delete($id)
    {
        ItemCategory::find($id)->delete();
        return redirect('categories');
    }

    //print category    
    public function printCategory($id){
        $data['category'] = ItemCategory::find($id);
        $data['items']= MasterItem::where('category_id', $id)->get();
        // dd($data);
        $pdf = Pdf::loadView('categories.print.index', $data);


        return $pdf->stream('category-with-item-list.pdf');
    }
}
