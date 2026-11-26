<section class="culture-section py-5">
  <div class="container">
    <h2 class="text-center culture-title mb-5">Our Culture</h2>
    <div class="row">
      @php 
        $chunks = $cultures->chunk(ceil($cultures->count() / 2)); 
      @endphp

      @foreach($chunks as $index => $group)
      <div class="col-lg-6">
          @foreach($group as $key => $item)
            <div class="culture-box {{ $index == 0 ? ($key % 2 == 0 ? 'left-top my-4' : 'left-bottom') : ($key % 2 == 0 ? 'right-top my-4' : 'right-bottom') }}">
              <img src="{{ asset($item->image) }}" alt="{{ $item->title }}">
            </div>
          @endforeach
      </div>
      @endforeach
    </div>
  </div>
</section>