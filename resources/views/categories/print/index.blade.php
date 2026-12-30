<!DOCTYPE html>
<html>
<head>
    <title>Detail Category</title>

    <style>
        @page {
            margin: 30px 30px 60px 30px;
        }

        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .footer {
            position: fixed;
            bottom: -40px;
            left: 0;
            right: 0;
            height: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ccc;
            padding-top: 8px;
        }
    </style>
</head>

<body>
    <center><h3>Detail Kategori</h3></center>
    <!-- Content -->
    <table width="100%" border="1" cellspacing="0" cellpadding="5">
        <tr>
            <th width="25%">Kode</th>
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
                <table id="table-category" class="table table-striped" style="width:100%">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Name</th>
                        <th>Harga Beli</th>
                        <th>Harga Jual</th>
                        <th>Supplier</th>
                    </tr>
                </thead>

        
                @if($items->count() > 0)
                    <tbody>
                        @foreach ($items as $key => $item)
                            <tr>
                                <td>{{ $item['kode'] }}</td>
                                <td>{{ $item['nama'] }}</td>
                                <td>{{ $item['harga_beli'] }}</td>
                                <td>{{ $item['harga_beli'] + ($item['harga_beli'] * $item['laba'] /100) }}</td>
                                <td>{{ $item['supplier'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                @else
                    There is no item with this category.    
                @endif
                </table>
            </td>
        </tr>
        
    </table>

    <!-- Footer -->
    <div class="footer">
        <span>{{ date('D M Y H:i:s') }} </span>
    </div>

</body>
</html>