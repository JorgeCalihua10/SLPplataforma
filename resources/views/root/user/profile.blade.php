<div class="row">
    @foreach($all as $info)
    <div class="card-deck">
      <div class="card col-sm">
        
      <img class="card-img-top" src="images/{{ $info->avatar }}" alt="">
            <div class="card-body section text-center">
            <h5>{{ $info->full_name }}</h5>
                  
              <p class="card-text">Modalidad Escolarizado y Mixto</p>
            </div>
           
      </div> 
     </div>
     @endforeach
</div>