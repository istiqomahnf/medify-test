@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('categories')}}" class="btn btn-secondary">Kembali ke Daftar Kategori</a>
            </div>
            <div class="card">
                <div class="card-header">Master Kategori</div>

                <div class="card-body">
                    <table width="100%">
                        <tr>
                            <th width="30%">Kode</th>
                            <td width="2%">:</td>
                            <td>{{$category->category_code}}</td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td>:</td>
                            <td>{{$category->name}}</td>
                        </tr>
                        <tr>
                            <td style="vertical-align: top; font-weight: bold;">Item with this Category</td>
                            <td  style="vertical-align: top;">:</td>
                            <td style="vertical-align: top;">
                                @if($items->count() > 0)
                                    <ul>
                                        @foreach($items as $item)
                                            <li>{{$item->nama}}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    There is no item with this category.    
                                @endif
                            </td>
                        </tr>
                        
                        
                    </table>
                    <a class="btn btn-dark" href="{{url('categories/print')}}/{{$category->id}}">Cetak</a>
                    <a class="btn btn-info" href="{{url('categories/form/edit')}}/{{$category->id}}">Edit</a>
                        <a class="btn btn-danger" href="{{url('categories/delete')}}/{{$category->id}}" onclick="return confirm('Are you sure you want to delete this category?');">Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection