<section class="pt-3 pb-5 text-center">
    <h3>Frequently Asked Questions</h3>

    <div class="col-md-8 mx-auto mt-4">
        <div class="accordion" id="accordionExample">
            @foreach ($faqs as $row)
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#{{ $row->id }}"
                            aria-expanded="true" aria-controls="collapseOne">
                            {{ $row->question }}
                        </button>
                    </h2>
                    <div id="{{ $row->id }}" class="accordion-collapse collapse" aria-labelledby="headingOne"
                        data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                            {{ $row->answer }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>