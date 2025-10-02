<x-header />
 <!--section eskul-->
 <div class="row my-5 text-center">
    <div class="col-12">
        <div class="row">
            @foreach ($data as $item )
            <div class="col-3 text-center"> <br>
                <div class="card">
                    <div class="card-header">
                        <img src="{{ $item->foto }}" height="150" width="150" alt="">
                    </div>
                    <div class="card-body">
                        <h5>{{  $item->judul }}</h5>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
 </div>
<x-footer />